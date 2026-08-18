<?php
require __DIR__ . '/includes/admin_header.php';
require __DIR__ . '/../config/database.php';
$action=$_GET['action']??''; $id=(int)($_GET['id']??0); $error=''; $edit=null;
if($action==='delete'&&$id){$stmt=$pdo->prepare("DELETE FROM services WHERE id=?");$stmt->execute([$id]);header('Location: services.php?deleted=1');exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['service_name']??'');$desc=trim($_POST['description']??'');$amount=(float)($_POST['base_amount']??0);$editId=(int)($_POST['id']??0);
 if($name==='')$error='Service name is required.';else{
  if($editId){$st=$pdo->prepare("UPDATE services SET service_name=?,description=?,base_amount=? WHERE id=?");$st->execute([$name,$desc,$amount,$editId]);}
  else{$st=$pdo->prepare("INSERT INTO services(service_name,description,base_amount) VALUES(?,?,?)");$st->execute([$name,$desc,$amount]);}
  header('Location: services.php?saved=1');exit;
 }
}
if($action==='edit'&&$id){$st=$pdo->prepare("SELECT * FROM services WHERE id=?");$st->execute([$id]);$edit=$st->fetch();}
$rows=$pdo->query("SELECT * FROM services ORDER BY id DESC")->fetchAll();
?>
<div class="page-heading"><div><div class="eyebrow">Catalog</div><h1>Services</h1><p>Manage service categories and base pricing.</p></div><a href="services.php?action=add" class="btn btn-red"><i class="bi bi-plus-lg me-2"></i>Add Service</a></div>
<?php if(isset($_GET['saved'])): ?><div class="alert alert-success alert-admin">Service saved successfully.</div><?php endif; ?>
<?php if(isset($_GET['deleted'])): ?><div class="alert alert-success alert-admin">Service deleted successfully.</div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger alert-admin"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if($action==='add'||$edit): ?><div class="admin-panel form-panel mb-4"><div class="panel-head"><div><h5><?= $edit?'Edit Service':'Add Service' ?></h5><span>Service information</span></div></div>
<form method="post" class="p-4"><input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>"><div class="row g-3">
<div class="col-md-7"><label class="form-label">Service Name</label><input class="form-control admin-input" name="service_name" value="<?= htmlspecialchars($edit['service_name']??'') ?>" placeholder="e.g. Engine Diagnostics"></div>
<div class="col-md-5"><label class="form-label">Base Amount</label><input class="form-control admin-input" type="number" min="0" step="0.01" name="base_amount" value="<?= htmlspecialchars($edit['base_amount']??'0') ?>"></div>
<div class="col-12"><label class="form-label">Description</label><textarea class="form-control admin-textarea" name="description" rows="4" placeholder="Short service description"><?= htmlspecialchars($edit['description']??'') ?></textarea></div>
</div><div class="mt-4 d-flex gap-2"><button class="btn btn-red">Save Service</button><a href="services.php" class="btn btn-soft">Cancel</a></div></form></div><?php endif; ?>
<div class="admin-panel"><div class="panel-head"><div><h5>Service catalog</h5><span><?= count($rows) ?> records</span></div></div><div class="table-wrap"><table class="admin-table"><thead><tr><th>#</th><th>Service</th><th>Description</th><th>Base Amount</th><th>Actions</th></tr></thead><tbody>
<?php if(!$rows): ?><tr><td colspan="5"><div class="empty-state"><i class="bi bi-tools"></i>No services added yet.</div></td></tr><?php else: foreach($rows as $r): ?><tr><td><?= $r['id'] ?></td><td><strong><?= htmlspecialchars($r['service_name']) ?></strong></td><td class="muted"><?= htmlspecialchars(mb_strimwidth($r['description']??'',0,60,'…')) ?></td><td>₹<?= number_format((float)$r['base_amount'],2) ?></td><td><div class="action-group"><a class="action-btn" href="services.php?action=edit&id=<?= $r['id'] ?>"><i class="bi bi-pencil"></i></a><a data-confirm="Delete this service?" class="action-btn danger" href="services.php?action=delete&id=<?= $r['id'] ?>"><i class="bi bi-trash3"></i></a></div></td></tr><?php endforeach; endif; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/includes/admin_footer.php'; ?>
