<?php
require __DIR__ . '/../config/auth.php';
require_role('user');
require __DIR__ . '/../config/database.php';

$userId=(int)($_SESSION['user_id']??0);$error='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $shopId=(int)($_POST['shop_id']??0);$rating=(int)($_POST['rating']??0);$message=trim($_POST['message']??'');
    if(!$shopId || $rating<1 || $rating>5 || $message==='') $error='Please select a garage, rating and feedback message.';
    else {
        $check=$pdo->prepare("SELECT id FROM feedback WHERE user_id=? AND shop_id=? ORDER BY id DESC LIMIT 1");$check->execute([$userId,$shopId]);
        if($check->fetch()) $error='You have already submitted feedback for this garage.';
        else {$st=$pdo->prepare("INSERT INTO feedback(user_id,shop_id,rating,message,status) VALUES(?,?,?,?, 'visible')");$st->execute([$userId,$shopId,$rating,$message]);$success='Thank you. Your feedback was submitted successfully.';}
    }
}
$shops=$pdo->query("SELECT id,shop_name FROM shops ORDER BY shop_name")->fetchAll();
$mine=$pdo->prepare("SELECT f.*,s.shop_name FROM feedback f JOIN shops s ON s.id=f.shop_id WHERE f.user_id=? ORDER BY f.id DESC");$mine->execute([$userId]);$mine=$mine->fetchAll();
$pageTitle='Feedback'; require __DIR__.'/../includes/header.php';
?>
<link rel="stylesheet" href="../assets/css/customer_pages.css">
<section class="customer-page"><div class="container">
<div class="customer-head"><div><div class="eyebrow">CUSTOMER VOICE</div><h1>Feedback</h1><p>Tell us about your service experience.</p></div><a href="index.php" class="btn btn-outline-light rounded-3">← Dashboard</a></div>
<?php if($success): ?><div class="customer-alert success"><?=htmlspecialchars($success)?></div><?php endif; ?><?php if($error): ?><div class="customer-alert error"><?=htmlspecialchars($error)?></div><?php endif; ?>
<div class="feedback-layout"><div class="customer-card">
<div class="mini-label">SHARE YOUR EXPERIENCE</div><h2>How was your service?</h2>
<form method="post"><label>Garage</label><select name="shop_id" class="form-select customer-input" required><option value="">Choose garage</option><?php foreach($shops as $s): ?><option value="<?=$s['id']?>"><?=htmlspecialchars($s['shop_name'])?></option><?php endforeach; ?></select>
<label>Rating</label><div class="rating-row"><?php for($i=1;$i<=5;$i++): ?><label><input type="radio" name="rating" value="<?=$i?>" required><span><?=$i?> ★</span></label><?php endfor; ?></div>
<label>Feedback</label><textarea name="message" class="form-control customer-input" rows="5" placeholder="Tell us what went well or what could be improved." required></textarea>
<button class="btn btn-danger mt-3">Submit Feedback →</button></form></div>
<div class="customer-card"><div class="mini-label">YOUR FEEDBACK</div><h2>Previous reviews</h2><?php if(!$mine): ?><p class="muted">You have not submitted feedback yet.</p><?php else: foreach($mine as $f): ?><div class="review"><strong><?=htmlspecialchars($f['shop_name'])?></strong><div class="stars"><?=str_repeat('★',(int)$f['rating'])?></div><p><?=nl2br(htmlspecialchars($f['message']))?></p><small><?=htmlspecialchars($f['status'])?></small></div><?php endforeach; endif; ?></div></div>
</div></section>
<?php require __DIR__.'/../includes/footer.php'; ?>
