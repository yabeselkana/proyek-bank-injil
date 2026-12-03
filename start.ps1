param([int]$Port = 8000)
. "$PSScriptRoot/scripts/runtime.ps1"
& $phpExecutable artisan serve --host=127.0.0.1 --port=$Port
