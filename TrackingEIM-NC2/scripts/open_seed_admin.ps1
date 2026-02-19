<#
Open the seed_admin.php page in Chrome (or default browser).
Usage:
  .\open_seed_admin.ps1 -Port 8000

If you used the built-in server on port 8000, this opens:
  http://localhost:8000/scripts/seed_admin.php
#>

param(
    [int]$Port = 8000
)

$url = "http://localhost:$Port/scripts/seed_admin.php"

function Test-Command { param([string]$cmd) Get-Command $cmd -ErrorAction SilentlyContinue }

if (Test-Command chrome) {
    Start-Process -FilePath chrome -ArgumentList $url
} else {
    Start-Process $url
}

Write-Host "Opened $url"
