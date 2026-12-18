<?php
define('LOCAL_GAME', true);
define('IS_DEV', false);
define('PUBLIC_PATH', dirname(__DIR__) . '/main_script/copyable/public/');
define('CONNECTION_FILE', __DIR__ . '/connection.php');
define('GLOBAL_CONFIG_FILE', __DIR__ . '/global.php');
define('ERROR_LOG_FILE', dirname(__DIR__) . '/.mysql-local/game-errors.log');
define('BACKUP_PATH', dirname(__DIR__) . '/.mysql-local/backups/');
define('FILTERING_PATH', dirname(__DIR__) . '/filtering/');
if (!function_exists('geoip_country_code_by_name')) {
    function geoip_country_code_by_name($ip) { return 'BR'; }
}
