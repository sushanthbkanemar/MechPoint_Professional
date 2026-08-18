<?php
require __DIR__ . '/../config/auth.php';
require_role('user');
require __DIR__ . '/../config/database.php';

$userId=(int)($_SESSION['user_id']??0);
$billId=(int)($_GET['bill_id']??$_POST['bill_id']??0);
$error='';

$stmt=$pdo->prepare("
    SELECT b.id,b.bill_no,b.amount,b.discount,b.total_amount,b.status,b.created_at,
           sr.status AS request_status,
           s.service_name,
           sh.shop_name, sh.address, sh.phone,
           v.vehicle_name,v.vehicle_type
    FROM bills b
    JOIN service_requests sr ON sr.id=b.request_id
    LEFT JOIN services s ON s.id=sr.service_id
    LEFT JOIN shops sh ON sh.id=sr.shop_id
    LEFT JOIN vehicles v ON v.id=sr.vehicle_id
    WHERE b.id=? AND sr.user_id=?
    LIMIT 1
");
$stmt->execute([$billId,$userId]);
$bill=$stmt->fetch();

if(!$bill){
    http_response_code(404);
    $error='Invoice not found or you do not have permission to access it.';
}

if($_SERVER['REQUEST_METHOD']==='POST' && $bill && !$error){
    if($bill['status']==='paid'){
        header('Location: bills.php?payment=already_paid');
        exit;
    }

    $method=$_POST['payment_method']??'online';
    if(!in_array($method,['online','cash'],true)){
        $error='Please select a valid payment method.';
    } elseif($method==='cash'){
        // Cash payments are recorded as completed only when confirmed by the customer
        // for this demo workflow.
        $paymentStatus='completed';
    } else {
        // This is a simulated online payment flow. No real card/bank details are collected.
        $paymentStatus='completed';
    }

    if(!$error){
        try{
            $pdo->beginTransaction();

            $check=$pdo->prepare("SELECT id,status FROM bills WHERE id=? FOR UPDATE");
            $check->execute([$billId]);
            $lockedBill=$check->fetch();

            if(!$lockedBill || $lockedBill['status']==='paid'){
                $pdo->rollBack();
                header('Location: bills.php?payment=already_paid');
                exit;
            }

            $reference='MPAY-'.date('YmdHis').'-'.strtoupper(bin2hex(random_bytes(3)));

            $pay=$pdo->prepare("
                INSERT INTO payments
                    (bill_id,payment_method,payment_status,transaction_ref,paid_at)
                VALUES (?,?,?,?,CURRENT_TIMESTAMP)
            ");
            $pay->execute([$billId,$method,$paymentStatus,$reference]);

            $update=$pdo->prepare("UPDATE bills SET status='paid' WHERE id=?");
            $update->execute([$billId]);

            $pdo->commit();

            header('Location: bills.php?payment=success&ref='.urlencode($reference));
            exit;
        }catch(Throwable $e){
            if($pdo->inTransaction()) $pdo->rollBack();
            $error='Payment could not be completed. Please try again.';
        }
    }
}

$pageTitle='Pay Invoice';
require __DIR__.'/../includes/header.php';
?>
<link rel="stylesheet" href="../assets/css/customer_pages.css">
<link rel="stylesheet" href="../assets/css/payment.css">

<section class="payment-page">
<div class="container">
    <div class="payment-head">
        <div>
            <div class="eyebrow">SECURE CHECKOUT</div>
            <h1>Complete Payment</h1>
            <p>Review your invoice and confirm the payment for your completed service.</p>
        </div>
        <a href="bills.php" class="btn btn-outline-light rounded-3">← My Bills</a>
    </div>

    <?php if($error): ?>
        <div class="customer-alert error"><?=htmlspecialchars($error)?></div>
    <?php elseif($bill): ?>
    <div class="payment-layout">
        <article class="payment-card invoice-summary">
            <div class="mini-label">INVOICE</div>
            <div class="invoice-number"><?=htmlspecialchars($bill['bill_no'])?></div>
            <div class="invoice-service"><?=htmlspecialchars($bill['service_name']?:'Automotive Service')?></div>

            <div class="summary-row"><span>Garage</span><strong><?=htmlspecialchars($bill['shop_name']?:'Garage')?></strong></div>
            <div class="summary-row"><span>Vehicle</span><strong><?=htmlspecialchars($bill['vehicle_name']?:'Vehicle')?><?= $bill['vehicle_type'] ? ' — '.htmlspecialchars($bill['vehicle_type']) : '' ?></strong></div>
            <div class="summary-row"><span>Service amount</span><strong>₹<?=number_format((float)$bill['amount'],2)?></strong></div>
            <div class="summary-row"><span>Discount</span><strong>₹<?=number_format((float)$bill['discount'],2)?></strong></div>
            <div class="summary-total"><span>Total payable</span><strong>₹<?=number_format((float)$bill['total_amount'],2)?></strong></div>
        </article>

        <article class="payment-card">
            <div class="mini-label">PAYMENT METHOD</div>
            <h2>Choose how you want to pay</h2>
            <p class="payment-muted">This project uses a secure demo payment flow. No real card or banking information is collected.</p>

            <form method="post" id="paymentForm">
                <input type="hidden" name="bill_id" value="<?= (int)$bill['id'] ?>">

                <label class="method-option">
                    <input type="radio" name="payment_method" value="online" checked>
                    <span class="method-icon"><i class="bi bi-credit-card"></i></span>
                    <span class="method-copy"><strong>Online Payment</strong><small>Simulated card / UPI checkout</small></span>
                    <span class="method-check">✓</span>
                </label>

                <label class="method-option">
                    <input type="radio" name="payment_method" value="cash">
                    <span class="method-icon"><i class="bi bi-cash-stack"></i></span>
                    <span class="method-copy"><strong>Cash at Garage</strong><small>Record the payment as completed</small></span>
                    <span class="method-check">✓</span>
                </label>

                <div class="payment-security">
                    <i class="bi bi-shield-check"></i>
                    <div><strong>Secure MechPoint checkout</strong><small>Your payment reference is stored with this invoice.</small></div>
                </div>

                <button class="btn btn-danger payment-confirm" type="submit">
                    <i class="bi bi-lock-fill"></i> Confirm Payment · ₹<?=number_format((float)$bill['total_amount'],2)?>
                </button>
            </form>
        </article>
    </div>
    <?php endif; ?>
</div>
</section>
<?php require __DIR__.'/../includes/footer.php'; ?>
