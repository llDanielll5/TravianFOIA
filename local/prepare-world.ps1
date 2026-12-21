param(
    [string]$World = 'Classic',
    [string]$PublicUrl = 'http://127.0.0.1:4444/',
    [switch]$StartWorker
)
$ErrorActionPreference = 'Stop'
$repo = Split-Path -Parent $PSScriptRoot
Set-Location $repo
. (Join-Path $PSScriptRoot 'world-profile.ps1')
$worldProfile = Get-FoiaWorldProfile $World
$folder = Join-Path $repo $worldProfile.Directory
New-Item -ItemType Directory -Path $folder -Force | Out-Null
$provisionLock = [IO.File]::Open((Join-Path $folder 'provision.lock'), 'OpenOrCreate', 'ReadWrite', 'None')
try {
    $base = Join-Path $env:LOCALAPPDATA 'TravianFOIA'
    $redis = Join-Path $base 'redis/redis-server.exe'
    $redisCli = Join-Path $base 'redis/redis-cli.exe'
    $php = Join-Path $base 'php-7.4.33/php.exe'
    $ext = Join-Path $base 'php-7.4.33/ext'
    & (Join-Path $repo 'setup-mysql-local.ps1') -World $World

    $env:TRAVIAN_LOCAL_PROFILE = $worldProfile.Name
    $env:TRAVIAN_REDIS_PORT = [string]$worldProfile.Redis
    if (!(Test-FoiaPort $worldProfile.Redis)) {
        Start-Process $redis -WindowStyle Hidden -WorkingDirectory $folder -ArgumentList "--bind 127.0.0.1 --port $($worldProfile.Redis) --dbfilename local-redis.rdb"
    }
    for ($i=0;$i -lt 20;$i++) {
        if ((Test-FoiaPort $worldProfile.Redis) -and (& $redisCli -p $worldProfile.Redis ping) -eq 'PONG') { break }
        Start-Sleep -Milliseconds 250
    }
    if ($i -eq 20) { throw "Redis nao respondeu na porta $($worldProfile.Redis)." }
    $env:TRAVIAN_MYSQL_PORT = [string]$worldProfile.Mysql
    $env:TRAVIAN_URL = $PublicUrl + $worldProfile.Path
    $keyFile = Join-Path $folder 'world.key'
    if (!(Test-Path $keyFile)) { [guid]::NewGuid().ToString('N') | Set-Content $keyFile }
    $env:TRAVIAN_WORLD_KEY=(Get-Content $keyFile -Raw).Trim()
    $previous=$env:MYSQL_PWD
    try {
        $env:MYSQL_PWD='admin123'
        mysql --no-defaults --host=127.0.0.1 "--port=$($worldProfile.Mysql)" --user=admin travian_local_world -e "INSERT INTO config(startTime,map_size,worldUniqueId,installed,loginInfoTitle,loginInfoHTML,message) SELECT UNIX_TIMESTAMP(),$($worldProfile.Radius),$($worldProfile.InitialId),0,'','','' WHERE NOT EXISTS (SELECT 1 FROM config)"
        if ($LASTEXITCODE) { throw 'Falha ao preparar o mundo.' }
    } finally { $env:MYSQL_PWD=$previous }
    & $php -n -d "extension_dir=$ext" -d extension=mysqli -d extension=pdo_mysql -d extension=pdo_sqlite -d extension=redis -d extension=mbstring -d extension=gd2 -d memory_limit=512M local/install.php
    if ($LASTEXITCODE) { throw "Falha na instalacao do mundo." }
    & $php -n -d "extension_dir=$ext" -d extension=pdo_mysql -d extension=mbstring local/support-password.php
    if ($LASTEXITCODE) { throw "Falha ao sincronizar a senha do Support." }
    try {
        $env:MYSQL_PWD="admin123"
        $installed = mysql --no-defaults --host=127.0.0.1 "--port=$($worldProfile.Mysql)" --user=admin -Ns -e "SELECT installed FROM travian_local_world.config"
        if ($installed -ne "1") { throw "Mundo incompleto. Verifique o log do jogo." }
    } finally { $env:MYSQL_PWD=$previous }
    if ($StartWorker) {
        Start-Process $php -WindowStyle Hidden -ArgumentList @('-n','-d',('extension_dir="' + $ext + '"'),'-d','extension=pdo_mysql','local/round-worker.php')
    }
    if ($worldProfile.Name -like 'war-*') {
        New-Item -ItemType File -Path (Join-Path $folder 'ready') -Force | Out-Null
        $failed = Join-Path $folder 'failed'
        if (Test-Path -LiteralPath $failed) { Remove-Item -LiteralPath $failed }
    }
} catch {
    if ($worldProfile.Name -like 'war-*') {
        New-Item -ItemType File -Path (Join-Path $folder 'failed') -Force | Out-Null
    }
    throw
} finally {
    $provisionLock.Dispose()
}
