<?php
require __DIR__ . '/includes/admin_header.php';
require __DIR__ . '/../config/database.php';
$error='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $receiver=(int)($_POST['receiver_id']??0);$subject=trim($_POST['subject']??'');$message=trim($_POST['message']??'');
 if(!$receiver||$message==='')$error='Choose a recipient and enter a message.';
 else{$st=$pdo->prepare("INSERT INTO messages(sender_id,receiver_id,subject,message) VALUES(?,?,?,?)");$st->execute([$_SESSION['user_id'],$receiver,$subject,$message]);$success='Message sent successfully.';}
}
$recipients=$pdo->query("SELECT id,full_name,email,role FROM users WHERE id<>".$_SESSION['user_id']." AND status='active' ORDER BY full_name")->fetchAll();
$sent=$pdo->prepare("SELECT m.*,u.full_name AS receiver_name,u.email AS receiver_email FROM messages m JOIN users u ON u.id=m.receiver_id WHERE m.sender_id=? ORDER BY m.id DESC");
$sent->execute([$_SESSION['user_id']]);$sent=$sent->fetchAll();
?>
<div class="page-heading"><div><div class="eyebrow">Communication</div><h1>Messages</h1><p>Send messages to customers and garages.</p></div></div>
<?php if($success): ?><div class="alert alert-success alert-admin"><?= htmlspecialchars($success) ?></div><?php endif; ?><?php if($error): ?><div class="alert alert-danger alert-admin"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="row g-4">
<div class="col-xl-5"><div class="admin-panel"><div class="panel-head"><div><h5>New message</h5><span>Send from Administrator</span></div></div>
<form method="post" class="p-4">
<label class="form-label">Recipient</label><select class="form-select admin-select mb-3" name="receiver_id" required><option value="">Choose recipient</option><?php foreach($recipients as $r): ?><option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['full_name']) ?> — <?= htmlspecialchars($r['role']) ?></option><?php endforeach; ?></select>
<label class="form-label">Subject</label><input class="form-control admin-input mb-3" name="subject" placeholder="Message subject">
<label class="form-label">Message</label><textarea class="form-control admin-textarea" name="message" rows="6" required></textarea>
<button class="btn btn-red mt-3">Send Message <i class="bi bi-send ms-1"></i></button>
</form></div></div>
<div class="col-xl-7"><div class="admin-panel"><div class="panel-head"><div><h5>Sent messages</h5><span><?= count($sent) ?> messages</span></div></div>
<div class="table-wrap"><table class="admin-table"><thead><tr><th>To</th><th>Subject</th><th>Message</th><th>Date</th></tr></thead><tbody><?php if(!$sent): ?><tr><td colspan="4"><div class="empty-state"><i class="bi bi-send"></i>No messages sent yet.</div></td></tr><?php else: foreach($sent as $m): ?><tr><td><strong><?= htmlspecialchars($m['receiver_name']) ?></strong><br><span class="muted"><?= htmlspecialchars($m['receiver_email']) ?></span></td><td><?= htmlspecialchars($m['subject']??'—') ?></td><td class="muted"><?= htmlspecialchars(mb_strimwidth($m['message'],0,70,'…')) ?></td><td class="muted"><?= date('d M Y H:i',strtotime($m['created_at'])) ?></td></tr><?php endforeach; endif; ?></tbody></table></div>
</div></div></div>
<?php require __DIR__ . '/includes/admin_footer.php'; ?>
