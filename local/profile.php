<?php

function foiaProfileSpec(string $profile): array {
    $root = dirname(__DIR__) . '/.mysql-local';
    if ($profile === 'classic') return [$root, 3309, 6389, ''];
    if ($profile === 'chronicles') return [$root . '/chronicles', 3319, 6399, '/chronicles'];
    if (!preg_match('/^war-([1-9]|1[0-9]|20)$/D', $profile, $match)) {
        throw new InvalidArgumentException('Mundo inválido.');
    }
    $number = (int)$match[1];
    return [$root . '/worlds/' . $profile, 3319 + $number, 6399 + $number, '/' . $profile];
}

$foiaProfile = defined('FOIA_WORLD_PREFIX')
    ? (ltrim(FOIA_WORLD_PREFIX, '/') ?: 'classic')
    : (getenv('TRAVIAN_LOCAL_PROFILE') ?: 'classic');
[$foiaFolder, $foiaMysql, $foiaRedis, $foiaPath] = foiaProfileSpec($foiaProfile);
define('FOIA_PROFILE', $foiaProfile);
define('FOIA_DATA_DIR', $foiaFolder);
define('FOIA_MYSQL_PORT', $foiaMysql);
define('FOIA_REDIS_PORT', $foiaRedis);
if ($foiaPath !== '' && PHP_SAPI !== 'cli') {
    session_name($foiaProfile === 'chronicles' ? 'FOIAChronicles' : 'FOIA' . str_replace('-', '', $foiaProfile));
    session_set_cookie_params(['path' => $foiaPath . '/', 'httponly' => true, 'samesite' => 'Lax']);
}
