param([ipaddress]$BindAddress = '127.0.0.1')

$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
. (Join-Path $PSScriptRoot 'local/world-profile.ps1')
if (Test-FoiaPort 4444) { throw 'Porta web 4444 ocupada.' }

$php = Join-Path $env:LOCALAPPDATA 'TravianFOIA/php-7.4.33/php.exe'
$ext = Join-Path (Split-Path -Parent $php) 'ext'
$publicUrl = "http://${BindAddress}:4444/"
$workers = @()
$worlds = @('Classic', 'Chronicles')
$catalog = Join-Path $PSScriptRoot '.mysql-local/worlds'
if (Test-Path -LiteralPath $catalog) {
    $worlds += @(Get-ChildItem -LiteralPath $catalog -Directory |
        Where-Object { $_.Name -cmatch '^war-([1-9]|1[0-9]|20)$' -and (Test-Path (Join-Path $_.FullName 'name.txt')) -and !(Test-Path (Join-Path $_.FullName 'failed')) } |
        Select-Object -ExpandProperty Name)
}
try {
    foreach ($world in $worlds) {
        $worldProfile = Get-FoiaWorldProfile $world
        if (Test-Path -LiteralPath (Join-Path (Join-Path $PSScriptRoot $worldProfile.Directory) 'archived')) { continue }
        try {
            & .\local\prepare-world.ps1 -World $world -PublicUrl $publicUrl
        } catch {
            if ($world -eq 'Classic') { throw }
            Write-Warning "Nao foi possivel preparar $world. Veja o painel de mundos."
            continue
        }
        $workers += Start-Process $php -WindowStyle Hidden -PassThru -ArgumentList @(
            "-n", "-d", ('extension_dir="' + $ext + '"'), "-d", "extension=pdo_mysql", "local/round-worker.php"
        )
    }
    $env:TRAVIAN_LOCAL_PROFILE = 'classic'
    $env:TRAVIAN_URL = $publicUrl
    Write-Host "Classico: ${publicUrl}home"
    Write-Host "Chronicles War: ${publicUrl}chronicles/home"
    Write-Host 'Ctrl+C para parar o servidor web e os workers.'
    & $php -n -d "extension_dir=$ext" -d extension=pdo_mysql -d extension=mysqli -d extension=redis -d extension=mbstring -d extension=gd2 -d extension=curl -d extension=openssl -S "${BindAddress}:4444" -t main_script/copyable/public local/router.php
} finally {
    foreach ($worker in $workers) {
        if (!$worker.HasExited) { $worker.Kill() }
    }
}
