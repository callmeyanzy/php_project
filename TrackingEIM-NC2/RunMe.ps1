# RunMe.ps1
# All-in-one setup script for Student Progress Tracking System
# Run this ONCE after importing the SQL schema via phpMyAdmin or MySQL CLI
# Usage: .\RunMe.ps1

Write-Host "=== Student Progress Tracking System - Complete Setup ===" -ForegroundColor Cyan

# Step 1: Copy project to Apache web root if not already there
Write-Host "`n[Step 1] Checking project location..." -ForegroundColor Yellow
$projectSource = 'C:\Users\Administrator\Desktop\TrackingEIM-NC2'
$projectDest = 'C:\xampp\htdocs\TrackingEIM-NC2'

if (Test-Path $projectDest) {
    Write-Host "✓ Project already in web root: $projectDest" -ForegroundColor Green
} else {
    Write-Host "Copying project to Apache web root..." -ForegroundColor Yellow
    Copy-Item -Path $projectSource -Destination 'C:\xampp\htdocs' -Recurse -Force
    Write-Host "✓ Project copied to: $projectDest" -ForegroundColor Green
}

# Step 2: Verify files exist
Write-Host "`n[Step 2] Verifying project files..." -ForegroundColor Yellow
$indexFile = "$projectDest\index.php"
if (Test-Path $indexFile) {
    Write-Host "✓ Project files verified" -ForegroundColor Green
} else {
    Write-Host "✗ ERROR: Project files not found at $projectDest" -ForegroundColor Red
    exit 1
}

# Step 3: Stop and restart Apache (so config changes take effect)
Write-Host "`n[Step 3] Restarting Apache..." -ForegroundColor Yellow
$apacheExe = 'C:\xampp\apache\bin\apache.exe'
if (Test-Path $apacheExe) {
    Stop-Process -Name httpd -ErrorAction SilentlyContinue -Force
    Start-Sleep -Seconds 1
    Start-Process -FilePath $apacheExe -WindowStyle Hidden
    Start-Sleep -Seconds 2
    Write-Host "✓ Apache restarted" -ForegroundColor Green
} else {
    Write-Host "! Apache not found at expected path, skipping restart" -ForegroundColor Yellow
}

# Step 4: Test Apache is serving the project
Write-Host "`n[Step 4] Testing Apache..." -ForegroundColor Yellow
$testUrl = "http://localhost/TrackingEIM-NC2/"
try {
    $response = Invoke-WebRequest -Uri $testUrl -UseBasicParsing -TimeoutSec 5
    if ($response.StatusCode -eq 200) {
        Write-Host "✓ Apache is serving the project" -ForegroundColor Green
    } else {
        Write-Host "! Apache returned status: $($response.StatusCode)" -ForegroundColor Yellow
    }
} catch {
    Write-Host "! Could not reach Apache. Ensure Apache and MySQL are running in XAMPP Control Panel." -ForegroundColor Yellow
}

# Step 5: Verify MySQL/Database
Write-Host "`n[Step 5] Verifying database..." -ForegroundColor Yellow
$mysqlExe = 'C:\xampp\mysql\bin\mysql.exe'
if (Test-Path $mysqlExe) {
    try {
        & $mysqlExe -u root -p -e "SELECT 1 FROM information_schema.databases WHERE schema_name = 'eim_progress_db';" 2>$null | Out-Null
        Write-Host "✓ Database 'eim_progress_db' exists" -ForegroundColor Green
    } catch {
        Write-Host "✗ Database not found. Import sql/eim_progress_db_full.sql first via phpMyAdmin or MySQL CLI" -ForegroundColor Red
    }
} else {
    Write-Host "! MySQL CLI not found, skipping DB verification" -ForegroundColor Yellow
}

# Step 6: Open final setup page
Write-Host "`n[Step 6] Opening final setup page in Chrome..." -ForegroundColor Yellow
$finalSetupUrl = "http://localhost/TrackingEIM-NC2/scripts/final_setup.php"

$chromeExe = 'C:\Program Files\Google\Chrome\Application\chrome.exe'
if (Test-Path $chromeExe) {
    Start-Process -FilePath $chromeExe -ArgumentList $finalSetupUrl
    Write-Host "✓ Opened: $finalSetupUrl" -ForegroundColor Green
} else {
    Write-Host "! Chrome not found. Open manually: $finalSetupUrl" -ForegroundColor Yellow
    Start-Process $finalSetupUrl
}

Write-Host "`n=== Setup Instructions ===" -ForegroundColor Cyan
Write-Host "1. Wait for Chrome to open with the final setup page" -ForegroundColor White
Write-Host "2. The page will:" -ForegroundColor White
Write-Host "   - Create the admin user (admin@example.com / admin123)" -ForegroundColor White
Write-Host "   - Delete temporary seeder files (security)" -ForegroundColor White
Write-Host "3. After setup completes, open: http://localhost/TrackingEIM-NC2/" -ForegroundColor White
Write-Host "4. Login and change the admin password immediately" -ForegroundColor White
Write-Host "5. Navigate to Admin menu to test Users/Competencies/Batches" -ForegroundColor White

Write-Host "`n✓ Setup script complete!" -ForegroundColor Green
