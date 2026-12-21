param([string]$World)
$ErrorActionPreference = 'Stop'
. (Join-Path $PSScriptRoot 'world-profile.ps1')
$profile = Get-FoiaWorldProfile $World
if ($profile.Name -cnotmatch '^war-([1-9]|1[0-9]|20)$') { throw 'Mundo invalido.' }
$repo = Split-Path -Parent $PSScriptRoot
$folder = Join-Path $repo $profile.Directory
$prepare = Join-Path $PSScriptRoot 'prepare-world.ps1'
Start-Process powershell.exe -WindowStyle Hidden -WorkingDirectory $repo -ArgumentList @(
    '-NoProfile', '-ExecutionPolicy', 'Bypass', '-File', ('"' + $prepare + '"'),
    '-World', $World, '-StartWorker'
) -RedirectStandardOutput (Join-Path $folder 'provision-output.log') -RedirectStandardError (Join-Path $folder 'provision-error.log')
