<?php
require __DIR__ . '/includes/admin_header.php';
require __DIR__ . '/../config/database.php';

$action = $_GET['action'] ?? '';
$id = (int)($_GET['id'] ?? 0);
$error = '';
$edit = null;

if ($action === 'delete' && $id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM vehicles WHERE id=?");
        $stmt->execute([$id]);
        header('Location: vehicles.php?deleted=1'); exit;
    } catch (PDOException $e) {
        $error = 'This vehicle cannot be deleted because it is already used by a service request.';
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['vehicle_name'] ?? '');
    $type = trim($_POST['vehicle_type'] ?? '');
    $editId = (int)($_POST['id'] ?? 0);
    if ($name === '' || $type === '') $error = 'Vehicle name and type are required.';
    else {
        if ($editId) {
            $stmt=$pdo->prepare("UPDATE vehicles SET vehicle_name=?,vehicle_type=? WHERE id=?");
            $stmt->execute([$name,$type,$editId]);
        } else {
            $stmt=$pdo->prepare("INSERT INTO vehicles(vehicle_name,vehicle_type) VALUES(?,?)");
            $stmt->execute([$name,$type]);
        }
        header('Location: vehicles.php?saved=1'); exit;
    }
}
if ($action === 'edit' && $id) {
    $stmt=$pdo->prepare("SELECT * FROM vehicles WHERE id=?"); $stmt->execute([$id]); $edit=$stmt->fetch();
}
$rows=$pdo->query("SELECT * FROM vehicles ORDER BY id DESC")->fetchAll();
?>
<div class="page-heading">
<div><div class="eyebrow">Catalog</div><h1>Vehicles</h1><p>Manage vehicle types available in the service workflow.</p></div>
<a href="vehicles.php?action=add" class="btn btn-red"><i class="bi bi-plus-lg me-2"></i>Add Vehicle</a>
</div>
<?php if(isset($_GET['saved'])): ?><div class="alert alert-success alert-admin">Vehicle saved successfully.</div><?php endif; ?>
<?php if(isset($_GET['deleted'])): ?><div class="alert alert-success alert-admin">Vehicle deleted successfully.</div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger alert-admin"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if($action==='add' || $edit): ?>
<div class="admin-panel form-panel mb-4">
<div class="panel-head"><div><h5><?= $edit ? 'Edit Vehicle' : 'Add Vehicle' ?></h5><span>Enter the vehicle details</span></div></div>
<form method="post" class="p-4"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Vehicle Name</label><input class="form-control admin-input" name="vehicle_name" value="<?= htmlspecialchars($edit['vehicle_name'] ?? '') ?>" placeholder="e.g. BMW"></div>
<div class="col-md-6"><label class="form-label">Vehicle Type</label><input class="form-control admin-input" name="vehicle_type" value="<?= htmlspecialchars($edit['vehicle_type'] ?? '') ?>" placeholder="e.g. Sedan"></div>
</div>
<div class="mt-4 d-flex gap-2"><button class="btn btn-red" type="submit">Save Vehicle</button><a href="vehicles.php" class="btn btn-soft">Cancel</a></div>
</form></div>
<?php endif; ?>

<div class="admin-panel"><div class="panel-head"><div><h5>Vehicle catalog</h5><span><?= count($rows) ?> records</span></div></div>
<div class="table-wrap"><table class="admin-table"><thead><tr><th>#</th><th>Vehicle</th><th>Type</th><th>Created</th><th>Actions</th></tr></thead><tbody>
<?php if(!$rows): ?><tr><td colspan="5"><div class="empty-state"><i class="bi bi-car-front"></i>No vehicles added yet.</div></td></tr>
<?php else: foreach($rows as $r): ?><tr><td><?= $r['id'] ?></td><td><strong><?= htmlspecialchars($r['vehicle_name']) ?></strong></td><td class="muted"><?= htmlspecialchars($r['vehicle_type']) ?></td><td class="muted"><?= date('d M Y',strtotime($r['created_at'])) ?></td><td><div class="action-group"><a class="action-btn" href="vehicles.php?action=edit&id=<?= $r['id'] ?>"><i class="bi bi-pencil"></i></a><a data-confirm="Delete this vehicle?" class="action-btn danger" href="vehicles.php?action=delete&id=<?= $r['id'] ?>"><i class="bi bi-trash3"></i></a></div></td></tr><?php endforeach; endif; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/includes/admin_footer.php'; ?>
