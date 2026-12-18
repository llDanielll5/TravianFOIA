<?php
function foiaDb() {
    static $db;
    if (!$db) {
        $db = new PDO('mysql:host=127.0.0.1;port=3309;dbname=travian_local_main;charset=utf8mb4', 'admin', 'admin123', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        $db->exec("CREATE TABLE IF NOT EXISTS foia_world (
            id TINYINT PRIMARY KEY, name VARCHAR(80) NOT NULL, speed INT NOT NULL,
            due BIGINT NULL, next_name VARCHAR(80), next_speed INT, status VARCHAR(32) NOT NULL)");
        $db->exec("INSERT IGNORE INTO foia_world (id,name,speed,status) VALUES (1,'Mundo local',1,'ativo')");
    }
    return $db;
}
function foiaWorld() {
    return foiaDb()->query("SELECT * FROM foia_world WHERE id=1")->fetch();
}
