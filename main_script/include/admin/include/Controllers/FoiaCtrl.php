<?php

use Core\Session;

class FoiaCtrl
{
    public function __construct()
    {
        $session = Session::getInstance();
        if (!defined('LOCAL_GAME') || !$session->isValid() || $session->getPlayerId() !== 0) {
            http_response_code(403);
            return;
        }
        if (FOIA_PROFILE !== 'classic') {
            header('Location: ' . foiaOtherWorldUrl('/admin.php?action=foia&world=' . FOIA_PROFILE), true, 303);
            exit;
        }

        $catalog = foiaWorldCatalog();
        $selectedWorld = $_GET['world'] ?? 'classic';
        if (!is_string($selectedWorld) || !isset($catalog[$selectedWorld])) $selectedWorld = 'classic';
        $baseUrl = '/admin.php?action=foia&world=' . $selectedWorld;
        $token = $_SESSION['foia_token'] ?? ($_SESSION['foia_token'] = bin2hex(random_bytes(24)));
        $message = $_SESSION['foia_message'] ?? '';
        unset($_SESSION['foia_message']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $submittedToken = $_POST['token'] ?? '';
            if (!is_string($submittedToken) || !hash_equals($token, $submittedToken)) {
                http_response_code(403);
                return;
            }
            try {
                $operation = $_POST['operation'] ?? '';
                if ($operation === 'create') {
                    $name = is_string($_POST['new_name'] ?? null) ? trim($_POST['new_name']) : '';
                    if (!$name || mb_strlen($name) > 80 || preg_match('/[<>&"\x27\x00-\x1f]/', $name)) {
                        throw new InvalidArgumentException('Informe um nome válido com até 80 caracteres.');
                    }
                    $created = foiaCreateChroniclesWorld($name);
                    $baseUrl = '/admin.php?action=foia&world=' . $created;
                    $message = 'Criação solicitada. Atualize o estado para acompanhar.';
                } elseif ($operation === 'gold_all') {
                    if (($_POST['confirm_gold_all'] ?? '') !== '1') {
                        throw new InvalidArgumentException('Confirme o envio de Gold para todos os mundos.');
                    }
                    $message = $this->distributeGoldAcrossWorlds($catalog, $this->goldAmount());
                } elseif (($_POST['target_world'] ?? '') !== $selectedWorld) {
                    throw new InvalidArgumentException('O mundo selecionado mudou. Confira antes de salvar.');
                } elseif ($operation === 'retry') {
                    [$folder] = foiaProfileSpec($selectedWorld);
                    if (!is_file($folder . '/failed')) throw new InvalidArgumentException('A geração ainda está em andamento.');
                    foiaLaunchWorld($selectedWorld);
                    $message = 'Nova tentativa de geração solicitada.';
                } else {
                    $message = $this->updateWorld($selectedWorld);
                    if ($operation === 'archive') $baseUrl = '/admin.php?action=foia';
                }
                $_SESSION['foia_message'] = $message;
                unset($_SESSION['foia_token']);
                header('Location: ' . $baseUrl, true, 303);
                exit;
            } catch (InvalidArgumentException $error) {
                $message = $error->getMessage();
            } catch (Throwable $error) {
                error_log($error->getMessage());
                $message = 'A operação falhou. Confira se o mundo está disponível.';
            }
        }

        $worlds = [];
        foreach ($catalog as $id => $defaultName) {
            [$folder, , , $path] = foiaProfileSpec($id);
            $worlds[$id] = ['name' => $defaultName, 'path' => $path, 'ready' => false,
                'status' => is_file($folder . '/failed') ? 'falha' : (strpos($id, 'war-') === 0 ? 'gerando' : 'indisponível')];
            if (!foiaWorldReady($id)) continue;
            try {
                $worlds[$id] = foiaWorld($id) + ['path' => $path, 'ready' => true];
            } catch (PDOException $error) {
                $worlds[$id]['status'] = 'indisponível';
            }
        }
        $world = $worlds[$selectedWorld];
        $round = null;
        $players = [];
        if ($world['ready']) {
            [$folder] = foiaProfileSpec($selectedWorld);
            $lock = $selectedWorld === 'classic' ? null : fopen($folder . '/round.lock', 'c');
            try {
                if ($selectedWorld === 'classic' || ($lock && flock($lock, LOCK_SH | LOCK_NB))) {
                    $db = foiaDb($selectedWorld);
                    $round = $db->query('SELECT worldUniqueId,map_size,startTime,installed,maintenance FROM travian_local_world.config LIMIT 1')->fetch();
                    $players = $db->query('SELECT id,name FROM travian_local_world.users WHERE id>2 ORDER BY name')->fetchAll();
                } else {
                    $world['status'] = 'gerando';
                }
            } catch (PDOException $error) {
                $world['status'] = 'indisponível';
                $round = null;
            } finally {
                if ($lock) fclose($lock);
            }
        }
        ob_start();
        require dirname(__DIR__, 5) . '/local/panel.php';
        Dispatcher::getInstance()->appendContent(ob_get_clean());
    }

    private function updateWorld(string $profile): string
    {
        $archive = ($_POST['operation'] ?? '') === 'archive';
        if ($archive && $profile === 'classic') {
            throw new InvalidArgumentException('O mundo principal mantém o login do painel Support.');
        }
        return $this->withWorld($profile, $archive ? LOCK_EX : LOCK_SH, function (PDO $db) use ($profile, $archive) {
            $round = $db->query('SELECT worldUniqueId FROM travian_local_world.config LIMIT 1')->fetchColumn();
            if (($_POST['round_id'] ?? '') !== (string)$round) {
                throw new InvalidArgumentException('A rodada mudou. Confira os dados antes de salvar.');
            }
            return $archive ? $this->archiveWorld($db, $profile) : $this->save($db, $profile);
        });
    }

    private function withWorld(string $profile, int $mode, callable $callback)
    {
        if (!foiaWorldReady($profile)) throw new InvalidArgumentException('O mundo ainda não está disponível.');
        [$folder] = foiaProfileSpec($profile);
        $lock = $profile === 'classic' ? null : fopen($folder . '/round.lock', 'c');
        if ($profile !== 'classic' && (!$lock || !flock($lock, $mode | LOCK_NB))) {
            if ($lock) fclose($lock);
            throw new InvalidArgumentException('O mundo está ocupado. Tente novamente em instantes.');
        }
        try {
            if (!foiaWorldReady($profile)) throw new InvalidArgumentException('O mundo ainda não está disponível.');
            return $callback(foiaDb($profile));
        } finally {
            if ($lock) fclose($lock);
        }
    }

    private function archiveWorld(PDO $db, string $profile): string
    {
        $name = foiaWorld($profile)['name'];
        if (($_POST['confirm_archive'] ?? '') !== $name) {
            throw new InvalidArgumentException('Digite o nome exato do mundo para confirmar a exclusão.');
        }
        [$folder] = foiaProfileSpec($profile);
        $marker = $folder . '/archived';
        $db->beginTransaction();
        try {
            $db->exec("UPDATE foia_world SET status='arquivado',due=NULL,next_name=NULL,next_speed=NULL,next_mode=NULL WHERE id=1");
            if (!touch($marker)) throw new RuntimeException('Falha ao arquivar o mundo.');
            $db->commit();
        } catch (Throwable $error) {
            if ($db->inTransaction()) $db->rollBack();
            if (is_file($marker)) unlink($marker);
            throw $error;
        }
        return "Mundo $name excluído do portal. Os dados da rodada foram preservados.";
    }

    private function goldAmount(): int
    {
        $amount = filter_var($_POST['amount'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 1000000],
        ]);
        if ($amount === false) throw new InvalidArgumentException('Informe de 1 a 1.000.000 de Gold por jogador.');
        return $amount;
    }

    private function creditGold(PDO $db, int $amount, array $ids = []): int
    {
        $where = 'id>2';
        if ($ids) $where .= ' AND id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')';
        $statement = $db->prepare("UPDATE travian_local_world.users SET gift_gold=gift_gold+? WHERE $where");
        $statement->execute(array_merge([$amount], $ids));
        return $statement->rowCount();
    }

    private function distributeGoldAcrossWorlds(array $catalog, int $amount): string
    {
        $results = [];
        $skipped = [];
        foreach ($catalog as $profile => $label) {
            try {
                $this->withWorld($profile, LOCK_SH, function (PDO $db) use ($profile, $amount, &$results, &$label) {
                    $world = foiaWorld($profile);
                    $label = $world['name'];
                    if (!in_array($world['status'], ['ativo', 'agendado'], true)) {
                        throw new InvalidArgumentException('Rodada sem operação normal.');
                    }
                    $results[] = $label . ' (' . $this->creditGold($db, $amount) . ' contas)';
                });
            } catch (InvalidArgumentException $error) {
                $skipped[] = $label;
            } catch (PDOException $error) {
                error_log($error->getMessage());
                $skipped[] = $label;
            }
        }
        $message = $results ? "Gold por jogador: $amount. Resultado por mundo: " . implode(', ', $results) . '.'
            : 'Nenhum mundo recebeu Gold.';
        if ($skipped) $message .= ' Envios não concluídos: ' . implode(', ', $skipped) . '.';
        return $message;
    }

    private function save($db, string $selectedWorld) {
        $action = $_POST['operation'] ?? '';
        if ($action === 'cancel') {
            $db->exec("UPDATE foia_world SET due=NULL,next_name=NULL,next_speed=NULL,next_mode=NULL,status='ativo' WHERE id=1 AND status='agendado'");
            return 'Agendamento cancelado.';
        }
        if ($action === 'registration') {
            $open = ($_POST['registration_open'] ?? '') === '1';
            $db->prepare('UPDATE foia_world SET registration_open=? WHERE id=1')->execute([(int)$open]);
            return $open ? 'Novos cadastros abertos.' : 'Novos cadastros fechados.';
        }
        if ($action === 'alliances' && foiaWorld($selectedWorld)['mode'] === 'CHRONICLES_WAR') {
            $open = ($_POST['alliances_open'] ?? '') === '1';
            $db->prepare('UPDATE foia_world SET alliances_open=? WHERE id=1')->execute([(int)$open]);
            return $open ? 'Criação e entrada em alianças abertas.' : 'Criação e entrada em alianças fechadas.';
        }
        if ($action === 'gold') {
            $amount = $this->goldAmount();
            $ids = [];
            if (($_POST['target'] ?? '') !== 'all') {
                $ids = array_unique(array_filter(array_map('intval',(array)($_POST['players'] ?? [])), function($id){return $id>2;}));
                if (!$ids) throw new InvalidArgumentException('Selecione os jogadores.');
            }
            return "Gold enviado: $amount por jogador. Contas creditadas: " . $this->creditGold($db, $amount, $ids);
        }
        $name = trim($_POST['name'] ?? '');
        $mode = $action === 'edit' ? foiaWorld($selectedWorld)['mode'] : foiaProfileMode($selectedWorld);
        $speed = foiaRoundPreset($mode)['speed'] ?? filter_var($_POST['speed'] ?? null,FILTER_VALIDATE_INT);
        if (!$name || mb_strlen($name)>80 || !$speed || $speed<1 || $speed>10000 || preg_match('/[<>&"\x27]/',$name)) throw new InvalidArgumentException('Verifique o nome e a velocidade (1 a 10000).');
        if ($action === 'edit') {
            $db->prepare('UPDATE foia_world SET name=?,speed=? WHERE id=1')->execute([$name,$speed]);
            return 'Mundo atualizado.';
        }
        if (($_POST['confirm_reset'] ?? '') !== '1') {
            throw new InvalidArgumentException('Confirme a substituição da rodada deste mundo.');
        }
        if ($action === 'now') {
            $db->prepare("UPDATE foia_world SET next_name=?,next_speed=?,next_mode=?,due=UNIX_TIMESTAMP(),status='agendado' WHERE id=1")->execute([$name,$speed,$mode]);
            return 'Geração solicitada.';
        }
        $when = $_POST['when'] ?? '';
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$when,new DateTimeZone('America/Sao_Paulo'));
        if ($action !== 'schedule' || !$date || $date->format('Y-m-d\TH:i') !== $when || $date->getTimestamp() <= time()) throw new InvalidArgumentException('Escolha uma data e hora futuras.');
        $db->prepare("UPDATE foia_world SET next_name=?,next_speed=?,next_mode=?,due=?,status='agendado' WHERE id=1")->execute([$name,$speed,$mode,$date->getTimestamp()]);
        return 'Nova rodada agendada.';
    }
}
