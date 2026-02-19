<#
Start PHP built-in server and open the app in Chrome.
Usage:
  .\start_php_server_and_open.ps1 -Port 8000

Requirements:
 - PHP must be in PATH (php.exe)
 - Chrome must be installed and in PATH (chrome.exe)
#>

param(
    [int]$Port = 8000
)

$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Definition

function Test-Command {
    param([string]$cmd)
    $which = Get-Command $cmd -ErrorAction SilentlyContinue
    return $which -ne $null
}

if (-not (Test-Command php)) {
    Write-Error "PHP executable not found in PATH. Install PHP or add it to PATH."
    exit 1
}

if (-not (Test-Command chrome)) {
    Write-Warning "Chrome not found in PATH as 'chrome'. Will try default browser instead."
    $openWithChrome = $false
} else {
    $openWithChrome = $true
}

Write-Host "Starting PHP server on http://localhost:$Port/ (root: $projectRoot)"

# Start PHP server
Start-Process -FilePath php -ArgumentList "-S localhost:$Port -t `"$projectRoot`"" -WindowStyle Hidden

Start-Sleep -Seconds 1

$url = "http://localhost:$Port/"
if ($openWithChrome) {
    Start-Process -FilePath chrome -ArgumentList $url
} else {
    Start-Process $url
}

Write-Host "Opened $url"
