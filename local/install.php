<?php
if (PHP_SAPI !== 'cli') exit(1);
require __DIR__ . '/env.php';
require __DIR__ . '/support-password.php';
define('IS_INSTALLER', true);
require dirname(__DIR__) . '/main_script/include/bootstrap.php';
$db = Core\Database\DB::getInstance();
if ($db->fetchScalar('SELECT installed FROM config')) exit(0);
$handler = set_error_handler(function ($level, $message, $file, $line) use (&$handler) {
    if (strpos($message, "libpng warning: iCCP") !== false || ($message === "Trying to access array offset on value of type null" && basename($file) === "Session.php")) return true;
    return $handler($level, $message, $file, $line);
});
$installer = new Model\InstallerModel();

$count = (int)$db->fetchScalar("SELECT COUNT(*) FROM wdata");
if (!$count) {
    if (CHRONICLES_WAR) {
        mt_srand((int)$db->fetchScalar('SELECT worldUniqueId FROM config'));
        $db->begin_transaction();
    }
    $installer->mapToArray();
    $installer->createRestOfTheMap();
    $installer->pushMapToDB();
    if (CHRONICLES_WAR) $db->commit();
} elseif ($count !== (2 * MAP_SIZE + 1) ** 2) {
    throw new RuntimeException("Mapa incompleto.");
}
$key = dirname(ERROR_LOG_FILE) . "/support-password.txt";
if (!is_file($key)) file_put_contents($key, bin2hex(random_bytes(10)), LOCK_EX);
$users = (int)$db->fetchScalar("SELECT COUNT(*) FROM users");
$support = $users === 1 && $db->fetchScalar("SELECT name FROM users WHERE id=1") === "Support";
if ($users && !$support) throw new RuntimeException("Contas parcialmente instaladas.");
$installer->finalize(foiaReadSupportPassword(), $support);
$db->query('UPDATE odata SET lasttrain=' . (int)Core\Config::getProperty('game','start_time'));
