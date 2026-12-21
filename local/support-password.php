<?php

if (PHP_SAPI !== 'cli') exit(1);
require_once __DIR__ . '/profile.php';

function foiaReadSupportPassword(): string
{
    $path = FOIA_DATA_DIR . '/support-password.txt';
    $password = file_get_contents($path);
    if ($password === false) throw new RuntimeException('Arquivo de senha do Support indisponível.');
    $bom = substr($password, 0, 2);
    if ($bom === "\xFF\xFE" || $bom === "\xFE\xFF") {
        $password = mb_convert_encoding(substr($password, 2), 'UTF-8', $bom === "\xFF\xFE" ? 'UTF-16LE' : 'UTF-16BE');
    } elseif (substr($password, 0, 3) === "\xEF\xBB\xBF") {
        $password = substr($password, 3);
    }
    $password = trim($password, "\r\n");
    if ($password === '' || strpbrk($password, "\r\n") !== false || strpos($password, "\0") !== false) {
        throw new RuntimeException('Use uma única linha com a senha do Support.');
    }
    return $password;
}

if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    require __DIR__ . '/world.php';
    $lock = fopen(FOIA_DATA_DIR . '/round.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX)) throw new RuntimeException('Rodada local indisponível.');
    try {
        $db = foiaDb();
        $current = $db->query("SELECT password FROM travian_local_world.users WHERE id=0 AND name='Support'")->fetchColumn();
        if ($current === false) throw new RuntimeException('Conta Support não encontrada na rodada local.');
        $password = sha1(foiaReadSupportPassword());
        if (!hash_equals($current, $password)) {
            $db->prepare("UPDATE travian_local_world.users SET password=? WHERE id=0 AND name='Support'")->execute([$password]);
        }
        echo "Senha do Support sincronizada.\n";
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}
