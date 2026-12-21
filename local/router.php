<?php
$requestUri = $_SERVER['REQUEST_URI'];
$requestPath = parse_url($requestUri, PHP_URL_PATH);
$prefix = preg_match('~^/(chronicles|war-(?:[1-9]|1[0-9]|20))(?=/|$)~D', $requestPath, $match) ? $match[0] : '';
if ($prefix !== '' && $requestPath === $prefix) {
    header('Location: ' . $prefix . '/' . (isset($_SERVER['QUERY_STRING']) && $_SERVER['QUERY_STRING'] !== '' ? '?' . $_SERVER['QUERY_STRING'] : ''), true, 308);
    return;
}
define('FOIA_WORLD_PREFIX', $prefix);
if (FOIA_WORLD_PREFIX !== '') {
    $_SERVER['REQUEST_URI'] = substr($requestUri, strlen(FOIA_WORLD_PREFIX));
}
require __DIR__ . '/env.php';
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$types = ['css'=>'text/css', 'js'=>'application/javascript', 'png'=>'image/png', 'gif'=>'image/gif',
    'jpg'=>'image/jpeg', 'jpeg'=>'image/jpeg', 'svg'=>'image/svg+xml', 'ico'=>'image/x-icon',
    'woff'=>'font/woff', 'woff2'=>'font/woff2', 'ttf'=>'font/ttf', 'webp'=>'image/webp'];
if (strpos($path, "/gpack/") === 0) {
    $root = realpath(dirname(__DIR__) . "/sections/gpack");
    $asset = realpath($root . "/" . str_replace("/lang/pt-BR/", "/lang/en-US/", substr($path, 7)));
    $extension = strtolower(pathinfo($asset ?: "", PATHINFO_EXTENSION));
    if (!$asset || strpos($asset, $root . DIRECTORY_SEPARATOR) !== 0 || !is_file($asset) || !isset($types[$extension])) { http_response_code(404); return; }
    header("Content-Type: " . $types[$extension]);
    readfile($asset);
    return;
}
$file = realpath(PUBLIC_PATH . ltrim($path, '/'));
if ($file && strpos($file, realpath(PUBLIC_PATH) . DIRECTORY_SEPARATOR) === 0 && is_file($file)) {
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (isset($types[$extension])) {
        if (FOIA_WORLD_PREFIX === '') return false;
        header('Content-Type: ' . $types[$extension]);
        if ($_SERVER['REQUEST_METHOD'] !== 'HEAD') readfile($file);
        return;
    }
}
$host = $_SERVER['HTTP_HOST'] ?? '';
if (preg_match('/^(?:[a-z0-9.-]+|\[[a-f0-9:]+\])(?::[0-9]{1,5})?$/iD', $host)) {
    $viaLocalProxy = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $https = $https || ($viaLocalProxy && ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    putenv('TRAVIAN_URL=' . ($https ? 'https' : 'http') . '://' . $host . FOIA_WORLD_PREFIX . '/');
}
$keyFile = FOIA_DATA_DIR . '/world.key';
if (is_file($keyFile)) putenv('TRAVIAN_WORLD_KEY=' . trim(file_get_contents($keyFile)));
if (!is_dir(FOIA_DATA_DIR) || !is_file($keyFile)
    || (strpos(FOIA_PROFILE, 'war-') === 0 && !is_file(FOIA_DATA_DIR . '/ready'))) {
    http_response_code(503);
    exit('Este mundo ainda não foi preparado.');
}
if (FOIA_WORLD_PREFIX !== '') {
    require __DIR__ . '/world-path.php';
}
$roundLock = fopen(FOIA_DATA_DIR . '/round.lock', 'c');
if (!flock($roundLock, LOCK_SH | LOCK_NB)) { http_response_code(503); header("Retry-After: 5"); exit("Gerando a nova rodada. Aguarde."); }
if (is_file(FOIA_DATA_DIR . '/archived')) {
    http_response_code(410);
    exit('Este mundo foi excluído do portal.');
}
if ($path === "/home" || $path === "/home/") { require __DIR__ . "/home.php"; return; }
if (in_array($path, ["/register","/anmelden.php"], true)) { header("Location: /home#register"); return; }
if ($path === "/" && !$_GET && $_SERVER["REQUEST_METHOD"] === "GET") { header("Location: /home"); return; }
$_SERVER['QUERY_STRING'] = $_SERVER['QUERY_STRING'] ?? '';
require dirname(__DIR__) . '/main_script/include/mainInclude.php';
