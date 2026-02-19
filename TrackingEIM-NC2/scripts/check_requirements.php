<?php
// scripts/check_requirements.php
// Run in browser to see whether required PHP extensions are enabled.

$required = [
    'pdo',
    'pdo_mysql',
    'mbstring',
    'openssl',
    'json',
    'fileinfo',
    'gd',
    'zip'
];

$results = [];
foreach ($required as $ext) {
    $results[$ext] = extension_loaded($ext);
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Requirements Checker</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h3>PHP Extension Requirements</h3>
    <p>Required extensions for this app:</p>
    <table class="table">
      <thead><tr><th>Extension</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($results as $ext => $ok): ?>
          <tr>
            <td><?php echo htmlspecialchars($ext); ?></td>
            <td><?php echo $ok ? '<span class="text-success">Enabled</span>' : '<span class="text-danger">Missing</span>'; ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <p>If any required extension is missing, open your <code>php.ini</code> (in XAMPP: <code>xampp\php\php.ini</code>), uncomment the corresponding <code>extension=...</code> lines, save, and restart Apache.</p>
  </div>
</body>
</html>