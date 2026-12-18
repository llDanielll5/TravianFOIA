<?php

namespace Model;

use Core\Database\DB;
use Core\Database\GlobalDB;
use Game\Formulas;
use Game\Helpers\LoyaltyHelper;

class ProgressTasks
{
    private const TABLE = 'travian_local_main.foia_task_progress';
    private const VILLAGE_POP = [50, 100, 150, 250, 350, 500, 750, 1000];
    private const VILLAGE_CP = [50, 100, 150, 250, 350, 500];
    private const STANDARD = [1, 3, 7, 12, 20];
    private const FOUNDED = [1, 10, 20];
    private const FIELD = [2, 4, 7, 10];
    private const ALL_FIELDS = [2, 4, 7, 8, 9, 10];
    private $db;
    private $world;
    private $milestones = [];
    private static $initialized = false;

    public function __construct()
    {
        $this->db = DB::getInstance();
        $this->world = (int)getWorldUniqueId();
        if (!self::$initialized) {
            self::$initialized = GlobalDB::getInstance()->query('CREATE TABLE IF NOT EXISTS ' . self::TABLE . ' (
                world INT UNSIGNED NOT NULL, scope VARCHAR(64) NOT NULL, task VARCHAR(32) NOT NULL,
                milestone INT UNSIGNED NOT NULL, state INT UNSIGNED NOT NULL,
                PRIMARY KEY (world, scope, task, milestone)
            ) ENGINE=InnoDB');
        }
    }

    private function state($scope, $task, $milestone = 0)
    {
        return (int)$this->db->fetchScalar('SELECT state FROM ' . self::TABLE .
            " WHERE world={$this->world} AND scope='$scope' AND task='$task' AND milestone=$milestone");
    }

    private function save($scope, $task, $milestone, $state)
    {
        return $this->db->query('INSERT INTO ' . self::TABLE .
            " VALUES ({$this->world}, '$scope', '$task', $milestone, $state)
              ON DUPLICATE KEY UPDATE state=GREATEST(state, VALUES(state))");
    }

    public function markStarter($kid, $uid)
    {
        $village = $this->village($kid);
        if ($village) {
            $this->save($village['scope'], 'starter', 0, 1);
            $this->save("user:$uid", 'starter', 0, 1);
        }
    }

    private function village($kid, $lock = false)
    {
        $row = $this->db->query("SELECT kid, owner, name, created, pop, cp, loyalty, celebration
            FROM vdata WHERE kid=" . (int)$kid . ($lock ? ' FOR UPDATE' : ''))->fetch_assoc();
        if ($row) {
            $row['scope'] = 'village:' . $row['kid'] . ':' . $row['created'];
        }
        return $row;
    }

    private function isStarter($village)
    {
        if ($this->state($village['scope'], 'starter')) return true;
        $uid = (int)$village['owner'];
        if ($uid <= 2 || $this->state("user:$uid", 'starter')) return false;
        $first = (int)$this->db->fetchScalar("SELECT kid FROM vdata WHERE owner=$uid ORDER BY created, kid LIMIT 1");
        if (!$first) return false;
        $this->markStarter($first, $uid);
        return $first === (int)$village['kid'];
    }

    public function beforeCapture($kid)
    {
        $village = $this->village($kid);
        if (!$village) return;
        if ($village['owner'] > 2) {
            foreach ($this->villageGroups($village) as $tasks) {
                foreach ($tasks as $task) {
                    if ($task['ready'] && $task['scope'] === $village['scope']) {
                        $this->save($task['scope'], $task['key'], $task['target'], 2);
                    }
                }
            }
        }
        $capture = $this->state($village['scope'], 'capture') + 1;
        $this->save($village['scope'], 'capture', 0, $capture);
    }

    private function taskGroup(&$groups, $scope, $key, $title, $targets, $measure, $baseXp)
    {
        if (!isset($this->milestones[$scope])) {
            $rows = $this->db->query('SELECT task, milestone, state FROM ' . self::TABLE .
                " WHERE world={$this->world} AND scope='$scope'");
            $this->milestones[$scope] = [];
            while ($row = $rows->fetch_assoc()) {
                $this->milestones[$scope][$row['task']][$row['milestone']] = (int)$row['state'];
            }
        }
        foreach ($targets as $index => $target) {
            [$current, $required, $description] = $measure($target);
            $state = $this->milestones[$scope][$key][$target] ?? 0;
            $ready = $current >= $required || $state > 0;
            $xp = $baseXp * ($index + 1);
            $groups[$key][] = compact('scope', 'key', 'title', 'target', 'current', 'required', 'description', 'ready', 'state', 'xp');
        }
    }

    private function villageGroups($village)
    {
        $starter = $this->isStarter($village);
        $scope = $village['scope'];
        $capture = $this->state($scope, 'capture');
        $captureScope = "$scope:capture:$capture";
        $fields = (new VillageModel())->getBuildingsAssoc((int)$village['kid']);
        $groups = $levels = [];
        foreach ($fields as $index => $field) {
            if ($index <= 18 || $field['item_id'] > 4) {
                $levels[$field['item_id']][] = $field['level'];
            }
        }
        $measureBuilding = static function ($gids) use ($levels) {
            $highest = 0;
            foreach ($gids as $gid) $highest = max($highest, max($levels[$gid] ?? [0]));
            return static function ($level) use ($highest) {
                return [$highest, $level, "Alcance o nível $level."];
            };
        };
        $buildings = [
            10 => [self::STANDARD, self::FOUNDED, 5],
            11 => [self::STANDARD, self::FOUNDED, 5],
            15 => [self::STANDARD, self::FOUNDED, 10],
            16 => [self::FOUNDED, self::FOUNDED, 10],
            17 => [self::STANDARD, self::FOUNDED, 10],
            18 => [[1], [], 20],
            19 => [self::STANDARD, [1], 10],
            20 => [self::STANDARD, [], 10],
            21 => [[1], [], 10],
            22 => [self::FOUNDED, [1], 10],
            13 => [self::FOUNDED, [], 10],
            23 => [[1, 3, 6, 10], [1, 10], 5],
            24 => [self::FOUNDED, self::FOUNDED, 10],
        ];
        for ($gid = 5; $gid <= 9; ++$gid) $buildings[$gid] = [[1, 5], [], 10];
        if ($starter && !$capture) {
            $buildings[25] = [[1, 3, 7, 10, 20], [], 10];
        }
        foreach ($buildings as $gid => [$initial, $founded, $xp]) {
            $targets = $starter ? $initial : $founded;
            if ($targets) {
                $this->taskGroup($groups, $scope, "building_$gid", $gid, $targets, $measureBuilding([$gid]), $xp);
            }
        }
        $this->taskGroup($groups, $capture ? $captureScope : $scope, 'administration', 'Edifício administrativo',
            $starter && !$capture ? self::STANDARD : self::FOUNDED,
            $measureBuilding($starter && !$capture ? [26, 44] : [25, 26, 44]), 10);
        $this->taskGroup($groups, $capture ? $captureScope : $scope, 'wall', 'Defesas da aldeia',
            $starter && !$capture ? self::STANDARD : self::FOUNDED, $measureBuilding([31, 32, 33, 42, 43]), 10);
        if ($capture) {
            $this->taskGroup($groups, $captureScope, 'loyalty', 'Lealdade', [100], static function ($target) use ($village) {
                return [(int)$village['loyalty'], $target, 'Restabeleça a lealdade da aldeia a 100%.'];
            }, 10);
        }
        foreach (['pop' => ['Habitantes', self::VILLAGE_POP], 'cp' => ['Produção diária de pontos de cultura', self::VILLAGE_CP]] as $key => [$title, $targets]) {
            $this->taskGroup($groups, $scope, $key, $title, $targets, static function ($target) use ($village, $key) {
                return [(int)$village[$key], $target, "Alcance $target nesta aldeia."];
            }, 25);
        }
        $resourceNames = [1 => 'Bosque', 2 => 'Poço de barro', 3 => 'Mina de ferro', 4 => 'Campo de cereal'];
        $countAtLevel = static function ($fields, $target) {
            return count(array_filter($fields, static function ($level) use ($target) { return $level >= $target; }));
        };
        if ($starter) {
            foreach ($resourceNames as $gid => $title) {
                $resourceFields = $levels[$gid] ?? [];
                $this->taskGroup($groups, $scope, "field_$gid", $title, self::FIELD, static function ($target) use ($resourceFields, $countAtLevel) {
                    return [$countAtLevel($resourceFields, $target), 1, "Melhore um campo ao nível $target."];
                }, 10);
                $this->taskGroup($groups, $scope, "all_$gid", "$title em toda a aldeia", [2, 3, 5, 8, 10], static function ($target) use ($resourceFields, $countAtLevel) {
                    return [$countAtLevel($resourceFields, $target), max(1, count($resourceFields)), "Melhore todos os campos deste recurso ao nível $target."];
                }, 15);
            }
        }
        $this->taskGroup($groups, $scope, 'balanced', 'Crescimento equilibrado', self::FIELD, static function ($target) use ($levels, $countAtLevel) {
            $types = 0;
            for ($gid = 1; $gid <= 4; ++$gid) $types += (int)($countAtLevel($levels[$gid] ?? [], $target) > 0);
            return [$types, 4, "Melhore pelo menos um campo de cada recurso ao nível $target."];
        }, 5);
        $resources = array_merge($levels[1] ?? [], $levels[2] ?? [], $levels[3] ?? [], $levels[4] ?? []);
        $this->taskGroup($groups, $scope, 'economy', 'Economia completa', self::ALL_FIELDS, static function ($target) use ($resources, $countAtLevel) {
            return [$countAtLevel($resources, $target), 18, "Melhore os 18 campos ao nível $target."];
        }, 40);
        $this->taskGroup($groups, $scope, 'celebration', 'Celebração', [1], function () use ($village, $scope) {
            return [(int)($village['celebration'] > 0 || $this->state($scope, 'celebrated')), 1, 'Organize uma celebração na Prefeitura.'];
        }, 20);
        return $groups;
    }

    public function markCelebration($kid)
    {
        $village = $this->village($kid);
        if ($village) $this->save($village['scope'], 'celebrated', 0, 1);
    }

    private function accountGroups($uid)
    {
        $row = $this->db->query("SELECT total_pop, cp_prod FROM users WHERE id=$uid")->fetch_assoc();
        $groups = [];
        foreach (['total_pop' => 'Habitantes do avatar', 'cp_prod' => 'Produção diária de pontos de cultura do avatar'] as $key => $title) {
            $current = (int)$row[$key];
            $previous = (int)$this->db->fetchScalar('SELECT MAX(milestone) FROM ' . self::TABLE .
                " WHERE world={$this->world} AND scope='user:$uid' AND task='$key'");
            $targets = [500, 1000, 1500, 2500, 5000];
            $next = 5000;
            while ($next <= max($previous, $current) && $next <= 2147483647) {
                $next *= 2;
                $targets[] = $next;
            }
            $this->taskGroup($groups, "user:$uid", $key, $title, $targets, static function ($target) use ($current) {
                return [$current, $target, "Alcance $target somando todas as aldeias."];
            }, 10);
        }
        return $groups;
    }

    public function load($uid, $kid, $general)
    {
        $village = $this->village($kid);
        if (!$village || (int)$village['owner'] !== $uid) return [];
        if (!$general && $this->state($village['scope'], 'capture')) {
            LoyaltyHelper::updateVillageLoyalty($kid);
            $village = $this->village($kid);
        }
        $groups = $general ? $this->accountGroups($uid) : $this->villageGroups($village);
        foreach ($groups as $tasks) {
            foreach ($tasks as $task) {
                if ($task['ready'] && $task['state'] === 0) {
                    $this->save($task['scope'], $task['key'], $task['target'], 1);
                }
            }
        }
        return $groups;
    }

    public function recordBuildingProgress($uid, $kid)
    {
        $this->load($uid, $kid, false);
        foreach ($this->accountGroups($uid) as $tasks) {
            foreach ($tasks as $task) {
                if ($task['ready'] && $task['state'] === 0) {
                    $this->save($task['scope'], $task['key'], $task['target'], 1);
                }
            }
        }
    }

    public static function heroBonus($level)
    {
        return intdiv($level, 5) * 5;
    }

    public static function reward($task, $level)
    {
        $percent = 100 + self::heroBonus($level);
        return [intdiv($task['xp'] * 15 * $percent, 100), intdiv($task['xp'] * $percent, 100)];
    }

    public function claim($uid, $kid, $general, $key, $target)
    {
        $this->db->begin_transaction();
        try {
            $village = $this->village($kid, true);
            if (!$village || (int)$village['owner'] !== $uid) return 'Essa aldeia não está disponível.';
            // Serialize claims on the same avatar across villages.
            $hero = $this->db->query("SELECT exp FROM hero WHERE uid=$uid FOR UPDATE")->fetch_assoc();
            if (!$hero) return 'O herói não está disponível.';
            $groups = $general ? $this->accountGroups($uid) : $this->villageGroups($village);
            foreach ($groups[$key] ?? [] as $task) {
                if ($task['target'] !== $target || !$task['ready'] || $task['state'] === 2) continue;
                [$resources, $xp] = self::reward($task, Formulas::heroLevel($hero['exp']));
                $scope = $task['scope'];
                if (!$this->save($scope, $key, $target, 1) || !$this->db->query('UPDATE ' . self::TABLE .
                    " SET state=2 WHERE world={$this->world} AND scope='$scope' AND task='$key' AND milestone=$target AND state=1")) {
                    throw new \RuntimeException('Falha ao reservar a recompensa.');
                }
                if (!$this->db->affectedRows()) return 'Essa recompensa já foi recolhida.';
                if (!$this->db->query("UPDATE vdata SET wood=wood+$resources, clay=clay+$resources, iron=iron+$resources, crop=crop+$resources WHERE kid=$kid")
                    || !$this->db->query("UPDATE hero SET exp=exp+$xp WHERE uid=$uid")
                    || !$this->db->commit()) {
                    throw new \RuntimeException('Falha ao creditar a recompensa.');
                }
                return 'Recompensa recolhida.';
            }
            return 'Essa recompensa ainda não está disponível ou já foi recolhida.';
        } finally {
            $this->db->rollback();
        }
    }
}
