<?php
// scripts/web_install.php
// Web installer to create/import the eim_progress_db using the included SQL file.
// WARNING: Delete this file after use for security.

// Safety: require .enable_install marker file in project root
$enableFile = __DIR__ . '/../.enable_install';
if (!file_exists($enableFile)) {
  exit('Web installer disabled. To enable, create an empty file named .enable_install in the project root.');
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = trim($_POST['host'] ?? '127.0.0.1');
    $user = trim($_POST['user'] ?? 'root');
    $pass = $_POST['pass'] ?? '';

    try {
        $dsn = "mysql:host={$host};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        $pdo = new PDO($dsn, $user, $pass, $options);

        $sqlFile = __DIR__ . '/../sql/eim_progress_db.sql';
        if (!file_exists($sqlFile)) {
            throw new Exception('SQL file not found: ' . $sqlFile);
        }

        $sql = file_get_contents($sqlFile);
        // Split statements by semicolon followed by newline to avoid splitting inside lines.
        $statements = preg_split('/;\s*\n/', $sql);

        $executed = 0;
        foreach ($statements as $stmt) {
            $stmt = trim($stmt);
            if ($stmt === '') continue;
            // PDO->exec returns number of affected rows or 0 for statements that do not affect rows
            $pdo->exec($stmt);
            $executed++;
        }

        $message = "Success: executed {$executed} statements. Database created/imported.";
    } catch (PDOException $e) {
        $message = 'Database error: ' . htmlspecialchars($e->getMessage());
    } catch (Exception $e) {
        $message = 'Error: ' . htmlspecialchars($e->getMessage());
    }
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Web Installer - EIM NC II</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>body{padding:20px}</style>
</head>
<body>
  <div class="container">
    <h3>Web Installer — Create / Import Database</h3>
    <p class="text-muted">This will create the <strong>eim_progress_db</strong> database and import the schema. Remove this file after use.</p>

    <?php if ($message): ?>
      <div class="alert alert-info"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3">
        <label class="form-label">MySQL Host</label>
        <input class="form-control" name="host" value="127.0.0.1">
      </div>
      <div class="mb-3">
        <label class="form-label">MySQL User</label>
        <input class="form-control" name="user" value="root">
      </div>
      <div class="mb-3">
        <label class="form-label">MySQL Password</label>
        <input class="form-control" name="pass" type="password">
      </div>
        <div class="d-flex gap-2">
        <button class="btn btn-primary">Run Import</button>
        <a class="btn btn-secondary" href="../index.php">Back</a>
      </div>
    </form>
  </div>
</body>
</html>
