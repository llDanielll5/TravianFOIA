<?php
require_once __DIR__ . '/profile.php';
function foiaDb(string $profile = FOIA_PROFILE) {
    static $connections = [];
    if (!isset($connections[$profile])) {
        [$folder, $port] = foiaProfileSpec($profile);
        $db = new PDO('mysql:host=127.0.0.1;port=' . $port . ';dbname=travian_local_main;charset=utf8mb4', 'admin', 'admin123', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        $db->exec("CREATE TABLE IF NOT EXISTS foia_world (
            id TINYINT PRIMARY KEY, name VARCHAR(80) NOT NULL, speed INT NOT NULL,
            due BIGINT NULL, next_name VARCHAR(80), next_speed INT, status VARCHAR(32) NOT NULL)");
        $columns = $db->query('SHOW COLUMNS FROM foia_world')->fetchAll(PDO::FETCH_COLUMN);
        $missingColumns = [
            'mode' => "VARCHAR(24) NOT NULL DEFAULT 'CLASSIC'",
            'next_mode' => 'VARCHAR(24) NULL',
            'registration_open' => 'TINYINT NOT NULL DEFAULT 1',
            'alliances_open' => 'TINYINT NOT NULL DEFAULT 1',
        ];
        foreach ($missingColumns as $column => $definition) {
            if (in_array($column, $columns, true)) continue;
            try {
                $db->exec("ALTER TABLE foia_world ADD COLUMN $column $definition");
            } catch (PDOException $error) {
                if (($error->errorInfo[1] ?? null) !== 1060) throw $error;
            }
        }
        if ($profile !== 'classic') {
            $name = is_file($folder . '/name.txt') ? trim(file_get_contents($folder . '/name.txt')) : 'Chronicles War';
            $db->prepare("INSERT IGNORE INTO foia_world (id,name,speed,status,mode)
                VALUES (1,?,10,'ativo','CHRONICLES_WAR')")->execute([$name]);
        } else {
            $db->exec("INSERT IGNORE INTO foia_world (id,name,speed,status) VALUES (1,'Mundo local',1,'ativo')");
        }
        $connections[$profile] = $db;
    }
    return $connections[$profile];
}
function foiaWorld(string $profile = FOIA_PROFILE) {
    return foiaDb($profile)->query("SELECT * FROM foia_world WHERE id=1")->fetch();
}

function foiaRoundPreset(string $mode): array {
    switch ($mode) {
        case 'CLASSIC':
            return ['map_radius' => 50, 'speed' => null];
        case 'CHRONICLES_WAR':
            return ['map_radius' => 35, 'speed' => 10, 'movement_speed' => 3];
        default:
            throw new InvalidArgumentException('Modo de rodada inválido.');
    }
}

function foiaProfileMode(string $profile = FOIA_PROFILE): string {
    return $profile === 'classic' ? 'CLASSIC' : 'CHRONICLES_WAR';
}

function foiaOtherWorldUrl(string $path = '/home'): string {
    if (FOIA_PROFILE === 'classic') return '/chronicles' . $path;
    $url = parse_url(getenv('TRAVIAN_URL') ?: 'http://127.0.0.1:4444/');
    $port = isset($url['port']) ? ':' . $url['port'] : '';
    return $url['scheme'] . '://' . $url['host'] . $port . $path;
}

function foiaWorldCatalog(): array {
    $catalog = ['classic' => 'FOIA TRAINING', 'chronicles' => 'Chronicles War'];
    for ($i = 1; $i <= 20; ++$i) {
        $profile = "war-$i";
        [$folder] = foiaProfileSpec($profile);
        if (is_file($folder . '/name.txt')) $catalog[$profile] = trim(file_get_contents($folder . '/name.txt'));
    }
    return array_filter($catalog, static function ($profile) {
        [$folder] = foiaProfileSpec($profile);
        return !is_file($folder . '/archived');
    }, ARRAY_FILTER_USE_KEY);
}

function foiaWorldReady(string $profile): bool {
    [$folder] = foiaProfileSpec($profile);
    if (is_file($folder . '/archived')) return false;
    return strpos($profile, 'war-') === 0
        ? is_file($folder . '/ready')
        : is_file($folder . '/world.key');
}

function foiaCreateChroniclesWorld(string $name): string {
    $root = dirname(__DIR__) . '/.mysql-local/worlds';
    if (!is_dir($root) && !@mkdir($root) && !is_dir($root)) {
        throw new RuntimeException('Não foi possível abrir o catálogo local.');
    }
    for ($i = 1; $i <= 20; ++$i) {
        $profile = "war-$i";
        [$folder] = foiaProfileSpec($profile);
        if (!@mkdir($folder)) continue;
        if (file_put_contents($folder . '/name.txt', $name, LOCK_EX) === false) {
            throw new RuntimeException('Não foi possível registrar o novo mundo.');
        }
        foiaLaunchWorld($profile);
        return $profile;
    }
    throw new InvalidArgumentException('O catálogo atingiu o limite de 20 mundos adicionais.');
}

function foiaLaunchWorld(string $profile): void {
    [$folder] = foiaProfileSpec($profile);
    if (strpos($profile, 'war-') !== 0 || !is_file($folder . '/name.txt') || foiaWorldReady($profile)) {
        throw new InvalidArgumentException('Este mundo não precisa ser provisionado.');
    }
    $failed = $folder . '/failed';
    if (is_file($failed)) unlink($failed);
    $command = ['powershell.exe', '-NoProfile', '-ExecutionPolicy', 'Bypass', '-File',
        __DIR__ . '/launch-world.ps1', '-World', $profile];
    $log = $folder . '/launch.log';
    $process = proc_open($command, [
        0 => ['file', 'NUL', 'r'], 1 => ['file', $log, 'a'], 2 => ['file', $log, 'a'],
    ], $pipes);
    if (!$process || proc_close($process) !== 0) {
        touch($failed);
        throw new RuntimeException('Falha ao iniciar o gerador deste mundo.');
    }
}
