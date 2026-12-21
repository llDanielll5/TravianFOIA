param([string]$World = 'Classic')

$ErrorActionPreference = 'Stop'
. (Join-Path $PSScriptRoot 'local/world-profile.ps1')
$worldProfile = Get-FoiaWorldProfile $World
$server = (Get-Command mysqld.exe).Source
$client = (Get-Command mysql.exe).Source
$folder = [IO.Path]::GetFullPath((Join-Path $PSScriptRoot $worldProfile.Directory))
$data = Join-Path $folder 'data'
$port = $worldProfile.Mysql
function Invoke-LocalSql([string]$Sql) {
    $previous = $env:MYSQL_PWD
    try {
        $env:MYSQL_PWD = 'admin123'
        $OutputEncoding = New-Object System.Text.UTF8Encoding($false)
        $Sql | & $client --no-defaults --protocol=tcp --host=127.0.0.1 --port=$port --user=admin --default-character-set=utf8mb4 --batch --skip-column-names
        if ($LASTEXITCODE) { throw 'Falha SQL na instancia de teste.' }
    } finally { $env:MYSQL_PWD = $previous }
}
if (!(Test-Path $folder)) { New-Item -Type Directory $folder | Out-Null }
$init = Join-Path $folder 'first-start.sql'
if (!(Test-Path $data)) {
    if (Test-FoiaPort $port) { throw "Porta MySQL $port ocupada." }
    & $server --no-defaults --initialize-insecure "--datadir=$data" --console
    if ($LASTEXITCODE) { throw 'Falha inicializando MySQL.' }
    $rootPassword = [guid]::NewGuid().ToString('N')
    @("ALTER USER 'root'@'localhost' IDENTIFIED BY '$rootPassword';", "CREATE USER IF NOT EXISTS 'admin'@'%' IDENTIFIED BY 'admin123';", "GRANT ALL ON travian_local_main.* TO 'admin'@'%';", "GRANT ALL ON travian_local_world.* TO 'admin'@'%';") | Set-Content -Encoding ASCII $init
}
if (!(Test-FoiaPort $port)) {
    $options = @('--no-defaults', "--datadir=`"$data`"", "--port=$port", '--mysqlx=OFF', '--bind-address=127.0.0.1', '--sql-mode=NO_ENGINE_SUBSTITUTION', '--lower-case-table-names=1')
    if (Test-Path $init) { $options += "--init-file=`"$init`"" }
    $process = Start-Process -FilePath $server -ArgumentList $options -WindowStyle Hidden -PassThru
    for ($i=0; $i -lt 60; $i++) {
        if ($process.HasExited) { throw "MySQL encerrou. Consulte o .err em $data" }
        if (Test-FoiaPort $port) { break }
        Start-Sleep -Milliseconds 500
    }
}
$actual = Invoke-LocalSql 'SELECT @@datadir'
if ([IO.Path]::GetFullPath($actual.TrimEnd('/','\')) -ne $data) { throw 'A porta pertence a outra instancia.' }
if (Test-Path $init) { Remove-Item -LiteralPath $init }
foreach ($entry in @(@('travian_local_main','main.sql'), @('travian_local_world','main_script/include/schema/T4.4.sql'))) {
    $db = $entry[0]
    $marker = Join-Path $folder "$db.ready"
    if (Test-Path $marker) { continue }
    $schema = [IO.File]::ReadAllText((Join-Path $PSScriptRoot $entry[1]))
    Invoke-LocalSql "CREATE DATABASE $db CHARACTER SET utf8mb4;`nUSE $db;`n$schema"
    New-Item -Type File $marker | Out-Null
}
Invoke-LocalSql "SELECT @@port, table_schema, COUNT(*) FROM information_schema.tables WHERE table_schema IN ('travian_local_main','travian_local_world') GROUP BY table_schema"
