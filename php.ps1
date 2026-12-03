param([Parameter(ValueFromRemainingArguments=$true)][string[]]$PhpArguments)
. "$PSScriptRoot/scripts/runtime.ps1"
& $phpExecutable @PhpArguments
exit $LASTEXITCODE
