<?php
// scripts/final_setup.php
// Run this ONCE after importing the DB schema via phpMyAdmin/MySQL CLI.
// This script:
// - creates .enable_install marker
// - runs seed_admin.php
// - removes marker and seeder files
// - outputs next steps

echo "=== Final Setup Script ===\n\n";

// Check if we can proceed
$projectRoot = __DIR__ . '/..';
$enableFile = $projectRoot . '/.enable_install';
$seederFile = __DIR__ . '/seed_admin.php';

if (!file_exists($seederFile)) {
    echo "ERROR: seed_admin.php not found. Ensure you're running this from the project root.\n";
    exit(1);
}

// Create marker
if (!file_exists($enableFile)) {
    touch($enableFile);
    echo "[1/4] Created .enable_install marker.\n";
} else {
    echo "[1/4] Marker already exists.\n";
}

// Run seeder
echo "[2/4] Running seed_admin.php...\n";
ob_start();
include $seederFile;
$output = ob_get_clean();
echo $output;

// Remove marker
if (file_exists($enableFile)) {
    unlink($enableFile);
    echo "[3/4] Removed .enable_install marker.\n";
}

// Remove seeder and installer for security
$toDelete = [
    $seederFile,
    $projectRoot . '/scripts/web_install.php',
    __FILE__ // this file itself
];

echo "[4/4] Removing setup files...\n";
foreach ($toDelete as $file) {
    if (file_exists($file)) {
        unlink($file);
        echo "  - Deleted: " . basename($file) . "\n";
    }
}

echo "\n✓ Setup complete!\n";
echo "Next steps:\n";
echo "1. Open: http://localhost/TrackingEIM-NC2/\n";
echo "2. Login: admin@example.com / admin123\n";
echo "3. Change admin password (Dashboard → Profile or Admin menu)\n";
echo "4. Test Admin pages: Admin → Users / Competencies / Batches\n";
?>
