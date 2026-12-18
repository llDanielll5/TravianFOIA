<?php
require __DIR__ . '/env.php';
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if (strpos($path, "/gpack/") === 0) {
    $root = realpath(dirname(__DIR__) . "/sections/gpack");
    $asset = realpath($root . "/" . str_replace("/lang/pt-BR/", "/lang/en-US/", substr($path, 7)));
    $types = ["css"=>"text/css","js"=>"application/javascript","png"=>"image/png","gif"=>"image/gif","jpg"=>"image/jpeg","svg"=>"image/svg+xml","woff"=>"font/woff","woff2"=>"font/woff2","ttf"=>"font/ttf"];
    $extension = strtolower(pathinfo($asset ?: "", PATHINFO_EXTENSION));
    if (!$asset || strpos($asset, $root . DIRECTORY_SEPARATOR) !== 0 || !is_file($asset) || !isset($types[$extension])) { http_response_code(404); return; }
    header("Content-Type: " . $types[$extension]);
    readfile($asset);
    return;
}
$file = realpath(PUBLIC_PATH . ltrim($path, '/'));
if ($file && strpos($file, realpath(PUBLIC_PATH) . DIRECTORY_SEPARATOR) === 0 && is_file($file)
    && preg_match('/\.(css|js|gif|png|jpg|jpeg|svg|ico|woff2?|ttf|webp)$/i', $file)) {
    return false;
}
$roundLock = fopen(dirname(__DIR__) . "/.mysql-local/round.lock", "c");
if (!flock($roundLock, LOCK_SH | LOCK_NB)) { http_response_code(503); header("Retry-After: 5"); exit("Gerando a nova rodada. Aguarde."); }
if ($path === "/home" || $path === "/home/") { require __DIR__ . "/home.php"; return; }
if (in_array($path, ["/register","/anmelden.php"], true)) { header("Location: /home#register"); return; }
if ($path === "/" && !$_GET && $_SERVER["REQUEST_METHOD"] === "GET") { header("Location: /home"); return; }
$_SERVER['QUERY_STRING'] = $_SERVER['QUERY_STRING'] ?? '';
require dirname(__DIR__) . '/main_script/include/mainInclude.php';
