$ErrorActionPreference = 'Stop'
$projectDirectory = Split-Path $PSScriptRoot -Parent
$phpDirectory = 'C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64'
if (!(Test-Path -LiteralPath (Join-Path $phpDirectory 'php.exe'))) {
    throw 'PHP 8.3 tidak ditemukan. Sesuaikan $phpDirectory di scripts/runtime.ps1.'
}
$runtimeDirectory = Join-Path $projectDirectory '.runtime'
New-Item -ItemType Directory -Force -Path $runtimeDirectory | Out-Null
$runtimePath = $runtimeDirectory.Replace('\','/')
@"
extension=zip
sys_temp_dir="$runtimePath"
upload_tmp_dir="$runtimePath"
"@ | Set-Content -LiteralPath (Join-Path $runtimeDirectory 'runtime.ini') -Encoding ascii
$env:PHP_INI_SCAN_DIR = $runtimeDirectory
$env:Path = $phpDirectory + ';' + $env:Path
$phpExecutable = Join-Path $phpDirectory 'php.exe'
Set-Location -LiteralPath $projectDirectory
