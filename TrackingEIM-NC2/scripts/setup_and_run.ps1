<#
Automated setup script for the Student Progress Tracking System.

What it does:
- Creates the `eim_progress_db` database and imports `sql/eim_progress_db.sql` (requires MySQL CLI)
- Runs `scripts/seed_admin.php` to create a default admin (requires PHP CLI)
- Starts PHP built-in server and opens the app in Chrome (or default browser)

Usage (PowerShell):
  .\setup_and_run.ps1 -DbUser root -DbPass "" -Port 8000

Defaults assume XAMPP with root user and no password.
Remove or secure `scripts/seed_admin.php` after use.
#>

param(
    [string]$DbHost = '127.0.0.1',
    [string]$DbUser = 'root',
    [string]$DbPass = '',
    [int]$Port = 8000
)

$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Definition | Split-Path -Parent

function Find-Executable([string[]]$names, [string[]]$candidates) {
    foreach ($n in $names) { if (Get-Command $n -ErrorAction SilentlyContinue) { return (Get-Command $n).Source } }
    foreach ($c in $candidates) { if (Test-Path $c) { return $c } }
    return $null
}

$mysqlExe = Find-Executable @('mysql') @('C:\\xampp\\mysql\\bin\\mysql.exe','C:\\wamp64\\bin\\mysql\\mysql\\bin\\mysql.exe')
$phpExe = Find-Executable @('php') @('C:\\xampp\\php\\php.exe')
$chromeExe = Find-Executable @('chrome','chrome.exe') @('C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe','C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe')

Write-Host "Project root: $projectRoot"

if ($mysqlExe) {
    Write-Host "Found MySQL CLI: $mysqlExe"
    Write-Host "Creating database 'eim_progress_db'..."
    $createCmd = "`"$mysqlExe`" -h $DbHost -u $DbUser"
    if ($DbPass -ne '') { $createCmd += " -p$DbPass" }
    $createCmd += " -e \"CREATE DATABASE IF NOT EXISTS eim_progress_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\""
    iex $createCmd

    Write-Host "Importing schema from sql/eim_progress_db.sql..."
    $importCmd = "`"$mysqlExe`" -h $DbHost -u $DbUser"
    if ($DbPass -ne '') { $importCmd += " -p$DbPass" }
    $importCmd += " eim_progress_db < `"$projectRoot\sql\eim_progress_db.sql`""
    iex $importCmd
} else {
    Write-Warning "MySQL CLI not found. Skipping DB import. Install MySQL or ensure 'mysql' is in PATH."
}

if ($phpExe) {
    Write-Host "Found PHP CLI: $phpExe"
    Write-Host "Seeding admin via scripts/seed_admin.php..."
    & $phpExe "$projectRoot\scripts\seed_admin.php"
} else {
    Write-Warning "PHP CLI not found. Please install PHP or add to PATH. Skipping seed script execution." 
}

Write-Host "Starting PHP built-in server on http://localhost:$Port/"
if ($phpExe) {
    Start-Process -FilePath $phpExe -ArgumentList "-S localhost:$Port -t `"$projectRoot`"" -WindowStyle Hidden
} else {
    Write-Warning "Cannot start PHP server without PHP CLI." 
}

$url = "http://localhost:$Port/"
if ($chromeExe) {
    Start-Process -FilePath $chromeExe -ArgumentList $url
} else {
    Start-Process $url
}

Write-Host "Setup complete. Opened $url"
