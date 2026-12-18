param([ipaddress]$BindAddress = '127.0.0.1')
$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
& .\setup-mysql-local.ps1
$base = Join-Path $env:LOCALAPPDATA 'TravianFOIA'
$redis = Join-Path $base 'redis/redis-server.exe'
$redisCli = Join-Path $base 'redis/redis-cli.exe'
$php = Join-Path $base 'php-7.4.33/php.exe'
$ext = Join-Path $base 'php-7.4.33/ext'
$env:TRAVIAN_REDIS_PORT = '6389'
if (!(Get-NetTCPConnection -State Listen -LocalPort 6389 -ErrorAction SilentlyContinue)) {
    Start-Process $redis -WindowStyle Hidden -WorkingDirectory (Join-Path $PSScriptRoot '.mysql-local') -ArgumentList '--bind 127.0.0.1 --port 6389 --dbfilename local-redis.rdb'
}
for ($i=0;$i -lt 20;$i++) {
    if ((& $redisCli -p 6389 ping) -eq 'PONG') { break }
    Start-Sleep -Milliseconds 250
}
if ($i -eq 20) { throw 'Redis nao respondeu na 6389.' }
$env:TRAVIAN_MYSQL_PORT='3309'
$env:TRAVIAN_URL="http://${BindAddress}:4444/"
$keyFile = Join-Path $PSScriptRoot '.mysql-local/world.key'
if (!(Test-Path $keyFile)) { [guid]::NewGuid().ToString('N') | Set-Content $keyFile }
$env:TRAVIAN_WORLD_KEY=(Get-Content $keyFile -Raw).Trim()
$previous=$env:MYSQL_PWD
try {
    $env:MYSQL_PWD='admin123'
    mysql --no-defaults --host=127.0.0.1 --port=3309 --user=admin travian_local_world -e "INSERT INTO config(startTime,map_size,worldUniqueId,installed,loginInfoTitle,loginInfoHTML,message) SELECT UNIX_TIMESTAMP(),50,10001,0,'','','' WHERE NOT EXISTS (SELECT 1 FROM config)"
    if ($LASTEXITCODE) { throw 'Falha ao preparar o mundo.' }
} finally { $env:MYSQL_PWD=$previous }
& $php -n -d "extension_dir=$ext" -d extension=mysqli -d extension=pdo_mysql -d extension=pdo_sqlite -d extension=redis -d extension=mbstring -d extension=gd2 -d memory_limit=512M local/install.php
if ($LASTEXITCODE) { throw "Falha na instalacao do mundo." }
try {
    $env:MYSQL_PWD="admin123"
    $installed = mysql --no-defaults --host=127.0.0.1 --port=3309 --user=admin -Ns -e "SELECT installed FROM travian_local_world.config"
    if ($installed -ne "1") { throw "Mundo incompleto. Verifique o log do jogo." }
} finally { $env:MYSQL_PWD=$previous }
Write-Host "Jogo: $env:TRAVIAN_URL - Ctrl+C para parar o servidor web."
$worker = Start-Process $php -WindowStyle Hidden -PassThru -ArgumentList @("-n","-d",('extension_dir="' + $ext + '"'),"-d","extension=pdo_mysql","local/round-worker.php")
try {
& $php -n -d "extension_dir=$ext" -d extension=pdo_mysql -d extension=mysqli -d extension=redis -d extension=mbstring -d extension=gd2 -d extension=curl -d extension=openssl -S "${BindAddress}:4444" -t main_script/copyable/public local/router.php
} finally { if (!$worker.HasExited) { $worker.Kill() } }
