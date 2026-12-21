<?php
if (PHP_SAPI !== 'cli') exit(1);
if (($argv[1] ?? null) === '--game-events') {
    require __DIR__ . '/env.php';
    if (is_file(FOIA_DATA_DIR . '/archived')) exit;
    require dirname(__DIR__) . '/main_script/include/bootstrap.php';
    if ($config->dynamic->installed && $config->dynamic->automationState
        && !$config->dynamic->finishStatusSet && $config->game->start_time <= time()) {
        $automation = Core\Automation::getInstance();
        $automation->buildComplete();
        if (CHRONICLES_WAR) {
            $automation->researchComplete();
            $automation->trainingComplete();
        }
        $automation->attackMovementComplete();
        $automation->otherMovementComplete();
    }
    exit;
}
require __DIR__ . '/world.php';
$folder = FOIA_DATA_DIR;
$db = foiaDb();
if ($db->query("SELECT GET_LOCK('foia-world-worker',0)")->fetchColumn() != 1) exit;
while (true) {
    if (is_file($folder . '/archived')) exit;
    $world = foiaWorld();
    if ($world['status'] === 'agendado' && (int)$world['due'] <= time()) {
        $lock = fopen($folder . '/round.lock','c');
        flock($lock, LOCK_EX);
        try {
            if (is_file($folder . '/archived')) exit;
            $claim = $db->prepare("UPDATE foia_world SET status='gerando' WHERE id=1 AND status='agendado' AND due=? AND due<=UNIX_TIMESTAMP()");
            $claim->execute([$world['due']]);
            if ($claim->rowCount()) generateRound($db, foiaWorld(), $folder);
        } catch (Throwable $e) {
            $db->exec("UPDATE foia_world SET status='falha' WHERE id=1");
            file_put_contents($folder.'/round-error.log',date('c').' '.$e->getMessage().PHP_EOL,FILE_APPEND);
        } finally { flock($lock,LOCK_UN); fclose($lock); }
    } elseif (in_array($world['status'], ['ativo', 'agendado', 'falha'], true)) {
        $chroniclesEvents = $world['mode'] === 'CHRONICLES_WAR'
            ? ' OR EXISTS(SELECT 1 FROM travian_local_world.research WHERE end_time <= UNIX_TIMESTAMP())
                OR EXISTS(SELECT 1 FROM travian_local_world.training WHERE commence < UNIX_TIMESTAMP())'
            : '';
        $due = $db->query("SELECT EXISTS(SELECT 1 FROM travian_local_world.building_upgrade WHERE commence <= UNIX_TIMESTAMP())
            OR EXISTS(SELECT 1 FROM travian_local_world.demolition WHERE end_time <= UNIX_TIMESTAMP())
            OR EXISTS(SELECT 1 FROM travian_local_world.movement WHERE end_time <= UNIX_TIMESTAMP(CURRENT_TIMESTAMP(3)) * 1000)
            $chroniclesEvents")->fetchColumn();
        if ($due) {
            $lock = fopen($folder . '/round.lock', 'c');
            if (!$lock || !flock($lock, LOCK_SH | LOCK_NB)) {
                if ($lock) fclose($lock);
                sleep(2);
                continue;
            }
            if (is_file($folder . '/archived')) exit;
            // Load the current world's configuration anew after each round change.
            $command = [PHP_BINARY, '-n', '-d', 'extension_dir=' . dirname(PHP_BINARY) . '/ext',
                '-d', 'extension=pdo_mysql', '-d', 'extension=mysqli', '-d', 'extension=redis',
                '-d', 'extension=mbstring', __FILE__, '--game-events'];
            $log = $folder . '/game-event-worker.log';
            $process = proc_open($command, [0 => ['file', 'NUL', 'r'], 1 => ['file', $log, 'a'], 2 => ['file', $log, 'a']], $pipes);
            if (!$process || proc_close($process) !== 0) {
                file_put_contents($log, date('c') . ' Falha ao processar eventos do jogo.' . PHP_EOL, FILE_APPEND);
            }
            fclose($lock);
        }
    }
    sleep(2);
}
function generateRound($control,$world,$folder) {
    $mode = $world['next_mode'] ?? foiaProfileMode();
    $preset = foiaRoundPreset($mode);
    $db = new PDO('mysql:host=127.0.0.1;port=' . FOIA_MYSQL_PORT . ';dbname=travian_local_world','admin','admin123',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $schema = file_get_contents(dirname(__DIR__).'/main_script/include/schema/T4.4.sql');
    preg_match_all('/CREATE TABLE\s+(?:IF NOT EXISTS\s+)?`([a-z0-9_]+)`/i',$schema,$matches);
    $tables = $matches[1];
    if (!$tables || count($tables)!==count(array_unique($tables))) throw new RuntimeException('Schema inesperado.');
    $prefix = 'old_'.bin2hex(random_bytes(4)).'_';
    $rename = [];
    foreach ($tables as $table) $rename[] = "`$table` TO `$prefix$table`";
    // One atomic rename preserves the previous round, including balances.
    $db->exec('RENAME TABLE '.implode(',',$rename));
    try {
        foreach (preg_split("/;[ \t]*(?:\r?\n|$)/", trim($schema)) as $statement) {
            if (trim($statement) !== "") $db->exec($statement);
        }
        $db->prepare("INSERT INTO config(startTime,map_size,worldUniqueId,installed,loginInfoTitle,loginInfoHTML,message) VALUES (?,?,?,0,'','','')")->execute([time(),$preset['map_radius'],random_int(10002,2000000000)]);
        $control->prepare('UPDATE foia_world SET name=?,speed=?,mode=? WHERE id=1')->execute([$world['next_name'],$preset['speed'] ?? $world['next_speed'],$mode]);
        $ext = dirname(PHP_BINARY).'/ext';
        $cmd = [PHP_BINARY,'-n','-d','extension_dir='.$ext,'-d','extension=mysqli','-d','extension=pdo_mysql','-d','extension=pdo_sqlite','-d','extension=redis','-d','extension=mbstring','-d','extension=gd2','-d','memory_limit=512M',__DIR__.'/install.php'];
        $log = $folder.'/round-error.log';
        $process = proc_open($cmd,[0=>['file','NUL','r'],1=>['file',$log,'a'],2=>['file',$log,'a']],$pipes);
        if (!$process || proc_close($process)!==0 || (int)$db->query('SELECT installed FROM config')->fetchColumn()!==1) throw new RuntimeException('Instalador não concluiu.');
        $control->exec("UPDATE foia_world SET status='ativo',due=NULL,next_speed=NULL,next_name=NULL,next_mode=NULL WHERE id=1");
    } catch (Throwable $error) {
        $existing = $db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        $restore = [];
        foreach ($tables as $table) {
            if (in_array(strtolower($table),array_map("strtolower",$existing),true)) $restore[]="`$table` TO `failed_$prefix$table`";
            $restore[]="`$prefix$table` TO `$table`";
        }
        $db->exec('RENAME TABLE '.implode(',',$restore));
        $control->prepare('UPDATE foia_world SET name=?,speed=?,mode=? WHERE id=1')->execute([$world['name'],$world['speed'],$world['mode']]);
        throw $error;
    }
}
