<?php
require __DIR__ . '/includes/admin_header.php';
require __DIR__ . '/../config/database.php';
$action=$_GET['action']??'';$id=(int)($_GET['id']??0);
if($action==='toggle'&&$id){$st=$pdo->prepare("UPDATE feedback SET status=IF(status='visible','hidden','visible') WHERE id=?");$st->execute([$id]);header('Location: feedback.php');exit;}
$rows=$pdo->query("SELECT f.*,u.full_name,u.email,s.shop_name FROM feedback f JOIN users u ON u.id=f.user_id LEFT JOIN shops s ON s.id=f.shop_id ORDER BY f.id DESC")->fetchAll();
?>
<div class="page-heading"><div><div class="eyebrow">Customer Voice</div><h1>Feedback</h1><p>Review feedback and complaints submitted through the platform.</p></div></div>
<div class="admin-panel"><div class="panel-head"><div><h5>Customer feedback</h5><span><?= count($rows) ?> records</span></div></div><div class="table-wrap"><table class="admin-table"><thead><tr><th>#</th><th>Customer</th><th>Garage</th><th>Rating</th><th>Message</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php if(!$rows): ?><tr><td colspan="7"><div class="empty-state"><i class="bi bi-chat-square-heart"></i>No feedback submitted yet.</div></td></tr><?php else: foreach($rows as $r): ?><tr><td><?= $r['id'] ?></td><td><strong><?= htmlspecialchars($r['full_name']) ?></strong><br><span class="muted"><?= htmlspecialchars($r['email']) ?></span></td><td><?= htmlspecialchars($r['shop_name']??'—') ?></td><td><?= $r['rating'] ? str_repeat('★',(int)$r['rating']) : '—' ?></td><td class="muted"><?= htmlspecialchars(mb_strimwidth($r['message'],0,80,'…')) ?></td><td><span class="badge-status" style="<?= $r['status']==='hidden'?'background:rgba(225,29,46,.1);color:#ff6973':'' ?>"><?= htmlspecialchars($r['status']) ?></span></td><td><a class="btn btn-soft btn-sm" href="feedback.php?action=toggle&id=<?= $r['id'] ?>"><?= $r['status']==='visible'?'Hide':'Show' ?></a></td></tr><?php endforeach; endif; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/includes/admin_footer.php'; ?>
