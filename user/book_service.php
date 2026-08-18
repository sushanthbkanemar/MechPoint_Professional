<?php
require __DIR__ . '/../config/auth.php';
require_role('user');
require __DIR__ . '/../config/database.php';
$error=''; $success=''; $requestId=null;
$shops=$pdo->query("SELECT id,shop_name FROM shops WHERE status='active' ORDER BY shop_name")->fetchAll();
$vehicles=$pdo->query("SELECT id,vehicle_name,vehicle_type FROM vehicles ORDER BY vehicle_name")->fetchAll();
$services=$pdo->query("SELECT id,service_name,base_amount FROM services ORDER BY service_name")->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $shop=(int)($_POST['shop_id']??0); $vehicle=(int)($_POST['vehicle_id']??0); $service=(int)($_POST['service_id']??0); $message=trim($_POST['request_message']??'');
 if(!$shop||!$vehicle||!$service)$error='Please select a garage, vehicle and service.';
 else{
  $st=$pdo->prepare("SELECT id FROM shops WHERE id=? AND status='active'");$st->execute([$shop]);$a=$st->fetch();
  $st=$pdo->prepare("SELECT id FROM vehicles WHERE id=?");$st->execute([$vehicle]);$b=$st->fetch();
  $st=$pdo->prepare("SELECT id FROM services WHERE id=?");$st->execute([$service]);$c=$st->fetch();
  if(!$a||!$b||!$c)$error='One of the selected options is no longer available.';
  else{$st=$pdo->prepare("INSERT INTO service_requests(user_id,shop_id,vehicle_id,service_id,request_message) VALUES(?,?,?,?,?)");$st->execute([$_SESSION['user_id'],$shop,$vehicle,$service,$message]);$requestId=$pdo->lastInsertId();$success='Service request submitted successfully.';}
 }
}
$pageTitle='Book a Service'; require __DIR__.'/../includes/header.php';
?>
<link rel="stylesheet" href="../assets/css/booking.css">
<section class="booking-page"><div class="container">
<div class="booking-heading"><div><div class="eyebrow">MECHPOINT SERVICE</div><h1>Book a service.</h1><p>Choose your garage, vehicle and service to send a request directly to the service center.</p></div><a href="index.php" class="btn btn-outline-light rounded-3">Back to Dashboard</a></div>
<?php if($success): ?><div class="booking-success mb-4"><div class="success-icon"><i class="bi bi-check2"></i></div><div><div class="eyebrow">REQUEST CONFIRMED</div><h4 class="mb-1"><?=htmlspecialchars($success)?></h4><p class="text-secondary mb-0">Request number <strong>#<?=$requestId?></strong> has been sent to the selected garage.</p></div></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger border-0 mb-4"><?=htmlspecialchars($error)?></div><?php endif; ?>
<?php if(!$shops||!$vehicles||!$services): ?><div class="booking-card"><div class="empty-booking"><i class="bi bi-exclamation-circle"></i><h4>Booking is not available yet</h4><p class="text-secondary">A garage, vehicle and service are required.</p></div></div>
<?php else: ?><form method="post" class="booking-card">
<div class="booking-grid">
<div class="booking-field"><label class="booking-label"><span>01</span> Garage</label><select class="form-select booking-input" name="shop_id" required><option value="">Select a garage</option><?php foreach($shops as $x): ?><option value="<?=$x['id']?>"><?=htmlspecialchars($x['shop_name'])?></option><?php endforeach; ?></select><small><i class="bi bi-geo-alt"></i> Choose your preferred service center</small></div>
<div class="booking-field"><label class="booking-label"><span>02</span> Vehicle</label><select class="form-select booking-input" name="vehicle_id" required><option value="">Select your vehicle</option><?php foreach($vehicles as $x): ?><option value="<?=$x['id']?>"><?=htmlspecialchars($x['vehicle_name'])?> — <?=htmlspecialchars($x['vehicle_type'])?></option><?php endforeach; ?></select><small><i class="bi bi-car-front"></i> Select the vehicle for this request</small></div>
<div class="booking-field"><label class="booking-label"><span>03</span> Service</label><select class="form-select booking-input" name="service_id" id="serviceSelect" required><option value="">Select a service</option><?php foreach($services as $x): ?><option value="<?=$x['id']?>" data-price="<?=htmlspecialchars($x['base_amount'])?>"><?=htmlspecialchars($x['service_name'])?></option><?php endforeach; ?></select><small><i class="bi bi-wrench-adjustable"></i> Select the service you need</small></div>
</div>
<div class="service-preview"><div><small>SELECTED SERVICE</small><strong id="selectedService">Choose a service</strong></div><div class="preview-price"><small>BASE AMOUNT</small><strong id="selectedPrice">₹0.00</strong></div></div>
<div class="booking-message"><label class="booking-label">Additional details <em>Optional</em></label><textarea class="form-control booking-input" name="request_message" rows="4" placeholder="Describe the issue or any details the garage should know."></textarea></div>
<div class="booking-footer"><div><i class="bi bi-shield-check"></i> Your request will be securely stored in MechPoint.</div><button type="submit" class="btn btn-danger mp-btn btn-lg">Submit Request <i class="bi bi-arrow-right ms-1"></i></button></div>
</form><?php endif; ?></div></section>
<script>
const s=document.getElementById('serviceSelect');if(s)s.addEventListener('change',function(){const o=this.options[this.selectedIndex],p=parseFloat(o.dataset.price||0);document.getElementById('selectedService').textContent=this.value?o.textContent.trim():'Choose a service';document.getElementById('selectedPrice').textContent=new Intl.NumberFormat('en-IN',{style:'currency',currency:'INR'}).format(p);});
</script>
<?php require __DIR__.'/../includes/footer.php'; ?>