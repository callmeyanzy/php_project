<?php
require_once __DIR__ . '/../bootstrap.php';
if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { header('Location: /login.php'); exit; }
require_once __DIR__ . '/../models/Batch.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!csrf_check($token)) { $msg = 'Invalid token.'; }
    else {
        $action = $_POST['action'] ?? '';
        if ($action === 'create') { Batch::create($_POST['name']); $msg = 'Batch created.'; }
        elseif ($action === 'update') { Batch::update((int)$_POST['id'], $_POST['name']); $msg = 'Batch updated.'; }
        elseif ($action === 'delete') { Batch::delete((int)$_POST['id']); $msg = 'Batch deleted.'; }
    }
}
$items = Batch::all();
require __DIR__ . '/../views/layouts/header.php';
?>
<div class="row">
  <div class="col-md-8">
    <h4>Batches</h4>
    <?php if ($msg): ?><div class="alert alert-info"><?php echo e($msg); ?></div><?php endif; ?>
    <table class="table">
      <thead><tr><th>Name</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($items as $it): ?>
        <tr>
          <td><?php echo e($it['name']); ?></td>
          <td>
            <a class="btn btn-sm btn-primary" href="?edit=<?php echo $it['id']; ?>">Edit</a>
            <form style="display:inline" method="post"><input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo $it['id']; ?>"><button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button></form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="col-md-4">
    <?php $editing = !empty($_GET['edit']) ? Batch::find((int)$_GET['edit']) : null; ?>
    <h4><?php echo $editing ? 'Edit' : 'Create'; ?> Batch</h4>
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
      <?php if ($editing): ?><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?php echo $editing['id']; ?>"><?php else: ?><input type="hidden" name="action" value="create"><?php endif; ?>
      <div class="mb-2"><label class="form-label">Name</label><input class="form-control" name="name" value="<?php echo $editing ? e($editing['name']) : ''; ?>" required></div>
      <div><button class="btn btn-success"><?php echo $editing ? 'Update' : 'Create'; ?></button></div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../views/layouts/footer.php';
