<?php
global $connection;
require_once __DIR__ . "/world.php";
$world = foiaWorld();
define('CHRONICLES_WAR', $world['mode'] === 'CHRONICLES_WAR');
define('CHRONICLES_ALLIANCES_OPEN', (bool)$world['alliances_open']);
$connection = [
    'worldId'=>'local', 'title'=>$world['name'], 'serverName'=>$world['name'],
    'speed'=>(int)$world['speed'], 'round_length'=>'auto', 'gameWorldUrl'=>getenv('TRAVIAN_URL'),
    'secure_hash_code'=>getenv('TRAVIAN_WORLD_KEY'), 'engine_filename'=>'local',
    'auto_reinstall'=>0, 'auto_reinstall_start_after'=>86400,
    'database'=>['hostname'=>'127.0.0.1','username'=>'admin','password'=>'admin123','database'=>'travian_local_world','charset'=>'utf8mb4']
];
