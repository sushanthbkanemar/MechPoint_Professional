<?php
require __DIR__ . '/includes/admin_header.php';
require __DIR__ . '/../config/database.php';
$action=$_GET['action']??'';$id=(int)($_GET['id']??0);
if($action==='toggle'&&$id){
 $st=$pdo->prepare("UPDATE users SET status=IF(status='active','blocked','active') WHERE id=? AND role<>'admin'");
 $st->execute([$id]);header('Location: users.php');exit;
}
$rows=$pdo->query("SELECT id,full_name,email,phone,role,status,created_at FROM users ORDER BY id DESC")->fetchAll();
?>
<div class="page-heading"><div><div class="eyebrow">Accounts</div><h1>Users</h1><p>Review customer and service-provider accounts.</p></div></div>
<div class="admin-panel"><div class="panel-head"><div><h5>All accounts</h5><span><?= count($rows) ?> accounts</span></div></div><div class="table-wrap"><table class="admin-table"><thead><tr><th>#</th><th>User</th><th>Phone</th><th>Role</th><th>Status</th><th>Joined</th><th>Action</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= $r['id'] ?></td><td><strong><?= htmlspecialchars($r['full_name']) ?></strong><br><span class="muted"><?= htmlspecialchars($r['email']) ?></span></td><td><?= htmlspecialchars($r['phone']) ?></td><td><span class="badge-role"><?= htmlspecialchars($r['role']) ?></span></td><td><span class="badge-status" style="<?= $r['status']==='blocked'?'background:rgba(225,29,46,.1);color:#ff6973':'' ?>"><?= htmlspecialchars($r['status']) ?></span></td><td class="muted"><?= date('d M Y',strtotime($r['created_at'])) ?></td><td><?php if($r['role']!=='admin'): ?><a class="btn btn-soft btn-sm" href="users.php?action=toggle&id=<?= $r['id'] ?>"><?= $r['status']==='active'?'Block':'Activate' ?></a><?php else: ?><span class="muted">Protected</span><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/includes/admin_footer.php'; ?>
