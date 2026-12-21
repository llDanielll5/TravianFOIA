<?php
require_once __DIR__ . '/profile.php';
putenv('TRAVIAN_MYSQL_PORT=' . FOIA_MYSQL_PORT);
putenv('TRAVIAN_REDIS_PORT=' . FOIA_REDIS_PORT);
define('LOCAL_GAME', true);
define('IS_DEV', false);
define('PUBLIC_PATH', dirname(__DIR__) . '/main_script/copyable/public/');
define('CONNECTION_FILE', __DIR__ . '/connection.php');
define('GLOBAL_CONFIG_FILE', __DIR__ . '/global.php');
define('ERROR_LOG_FILE', FOIA_DATA_DIR . '/game-errors.log');
define('BACKUP_PATH', FOIA_DATA_DIR . '/backups/');
define('FILTERING_PATH', dirname(__DIR__) . '/filtering/');
if (!function_exists('geoip_country_code_by_name')) {
    function geoip_country_code_by_name($ip) { return 'BR'; }
}
