<?php
require __DIR__ . '/../config/auth.php';
require_role('shop');
require __DIR__ . '/../config/database.php';

$shopUserId=(int)($_SESSION['user_id']??0);
$shopStmt=$pdo->prepare("SELECT id,shop_name FROM shops WHERE owner_user_id=? LIMIT 1");
$shopStmt->execute([$shopUserId]);
$shop=$shopStmt->fetch();
if(!$shop){
    $shopStmt=$pdo->prepare("SELECT id,shop_name FROM shops WHERE email=? LIMIT 1");
    $shopStmt->execute([$_SESSION['email']??'']);
    $shop=$shopStmt->fetch();
}
$shopId=(int)($shop['id']??0);

$message=''; $error='';

if($_SERVER['REQUEST_METHOD']==='POST' && $shopId){
    $requestId=(int)($_POST['request_id']??0);
    $discount=max(0,(float)($_POST['discount']??0));

    $stmt=$pdo->prepare("
        SELECT sr.id,sr.shop_id,sr.status,s.base_amount,s.service_name
        FROM service_requests sr
        LEFT JOIN services s ON s.id=sr.service_id
        WHERE sr.id=? AND sr.shop_id=? AND sr.status='completed'
        LIMIT 1
    ");
    $stmt->execute([$requestId,$shopId]);
    $request=$stmt->fetch();

    if(!$request){
        $error='Only completed requests belonging to this garage can be billed.';
    }else{
        $check=$pdo->prepare("SELECT id FROM bills WHERE request_id=? LIMIT 1");
        $check->execute([$requestId]);
        $existing=$check->fetch();

        if($existing){
            $error='A bill already exists for this service request.';
        }else{
            $amount=(float)$request['base_amount'];
            if($discount>$amount)$discount=$amount;
            $total=$amount-$discount;
            $billNo='MP-'.date('Ymd').'-'.str_pad((string)$requestId,4,'0',STR_PAD_LEFT);

            $stmt=$pdo->prepare("
                INSERT INTO bills(request_id,bill_no,amount,discount,total_amount,status)
                VALUES(?,?,?,?,?,'unpaid')
            ");
            $stmt->execute([$requestId,$billNo,$amount,$discount,$total]);
            $message='Bill generated successfully.';
        }
    }
}

/* Completed requests available for billing */
$completed=[];
if($shopId){
    $stmt=$pdo->prepare("
        SELECT sr.id,sr.status,u.full_name AS customer_name,
               v.vehicle_name,v.vehicle_type,
               s.service_name,s.base_amount,
               b.id AS bill_id,b.bill_no,b.amount,b.discount,b.total_amount,b.status AS bill_status,b.created_at AS bill_created_at
        FROM service_requests sr
        LEFT JOIN users u ON u.id=sr.user_id
        LEFT JOIN vehicles v ON v.id=sr.vehicle_id
        LEFT JOIN services s ON s.id=sr.service_id
        LEFT JOIN bills b ON b.request_id=sr.id
        WHERE sr.shop_id=? AND sr.status='completed'
        ORDER BY sr.id DESC
    ");
    $stmt->execute([$shopId]);
    $completed=$stmt->fetchAll();
}

$pageTitle='Billing';
require __DIR__.'/../includes/header.php';
?>
<link rel="stylesheet" href="../assets/css/shop_billing.css">

<section class="billing-page">
<div class="container">
    <div class="billing-head">
        <div>
            <div class="eyebrow">GARAGE WORKSPACE</div>
            <h1>Billing</h1>
            <p>Generate professional bills for completed customer services.</p>
        </div>
        <a href="index.php" class="btn btn-outline-light rounded-3"><i class="bi bi-arrow-left me-1"></i> Dashboard</a>
    </div>

    <?php if($message): ?><div class="billing-alert success"><i class="bi bi-check-circle"></i><?=htmlspecialchars($message)?></div><?php endif; ?>
    <?php if($error): ?><div class="billing-alert error"><i class="bi bi-exclamation-circle"></i><?=htmlspecialchars($error)?></div><?php endif; ?>

    <?php if(!$completed): ?>
        <div class="empty-billing">
            <i class="bi bi-receipt"></i>
            <h3>No completed services</h3>
            <p>Completed customer requests will appear here for billing.</p>
        </div>
    <?php else: ?>
        <div class="bill-list">
        <?php foreach($completed as $r): ?>
            <article class="bill-card">
                <div class="request-header">
                    <div class="request-title">
                        <div class="request-kicker">SERVICE REQUEST #<?= (int)$r['id'] ?></div>
                        <h2><?=htmlspecialchars($r['service_name']??'Automotive Service')?></h2>
                        <p>Completed service · Ready for billing</p>
                    </div>
                    <?php if($r['bill_id']): ?>
                        <span class="bill-status <?= $r['bill_status']==='paid'?'paid':'unpaid' ?>">
                            <i class="bi bi-circle-fill"></i><?=htmlspecialchars(ucfirst($r['bill_status']))?>
                        </span>
                    <?php else: ?>
                        <span class="bill-status ready"><i class="bi bi-receipt"></i> Ready to Bill</span>
                    <?php endif; ?>
                </div>

                <div class="request-grid">
                    <section class="detail-panel">
                        <div class="panel-label"><i class="bi bi-person"></i> Customer</div>
                        <div class="detail-main"><?=htmlspecialchars($r['customer_name']??'Customer')?></div>
                        <div class="detail-sub">Service customer</div>
                    </section>

                    <section class="detail-panel">
                        <div class="panel-label"><i class="bi bi-car-front"></i> Vehicle</div>
                        <div class="detail-main"><?=htmlspecialchars($r['vehicle_name']??'Vehicle')?></div>
                        <div class="detail-sub"><?=htmlspecialchars($r['vehicle_type']??'Vehicle details')?></div>
                    </section>

                    <section class="detail-panel">
                        <div class="panel-label"><i class="bi bi-wrench-adjustable"></i> Service</div>
                        <div class="detail-main"><?=htmlspecialchars($r['service_name']??'Service')?></div>
                        <div class="detail-sub">Service completed successfully</div>
                    </section>
                </div>

                <div class="billing-divider"></div>

                <?php if(!$r['bill_id']): ?>
                    <div class="pricing-header">
                        <div>
                            <div class="section-kicker">BILLING SUMMARY</div>
                            <h3>Create customer invoice</h3>
                            <p>Review the service amount and apply a discount if required.</p>
                        </div>
                        <div class="service-price">
                            <span>Service amount</span>
                            <strong>₹<?=number_format((float)$r['base_amount'],2)?></strong>
                        </div>
                    </div>

                    <form method="post" class="generate-form">
                        <input type="hidden" name="request_id" value="<?= (int)$r['id'] ?>">
                        <div class="discount-field">
                            <label for="discount<?= (int)$r['id'] ?>">Discount amount</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">₹</span>
                                <input id="discount<?= (int)$r['id'] ?>" name="discount" type="number" min="0" max="<?=htmlspecialchars($r['base_amount'])?>" step="0.01" value="0.00" class="form-control" required>
                            </div>
                        </div>
                        <div class="total-preview">
                            <span>Invoice total</span>
                            <strong>₹<?=number_format((float)$r['base_amount'],2)?></strong>
                        </div>
                        <button class="btn btn-danger generate-btn" type="submit">
                            <i class="bi bi-file-earmark-text"></i> Generate Bill
                        </button>
                    </form>
                <?php else: ?>
                    <div class="pricing-header">
                        <div>
                            <div class="section-kicker">INVOICE GENERATED</div>
                            <h3>Bill <?=htmlspecialchars($r['bill_no'])?></h3>
                            <p>Invoice is available for the customer.</p>
                        </div>
                        <div class="service-price">
                            <span>Total payable</span>
                            <strong>₹<?=number_format((float)$r['total_amount'],2)?></strong>
                        </div>
                    </div>

                    <div class="bill-details">
                        <div><span>Bill number</span><strong><?=htmlspecialchars($r['bill_no'])?></strong></div>
                        <div><span>Service amount</span><strong>₹<?=number_format((float)$r['amount'],2)?></strong></div>
                        <div><span>Discount</span><strong>₹<?=number_format((float)$r['discount'],2)?></strong></div>
                        <div class="total"><span>Total payable</span><strong>₹<?=number_format((float)$r['total_amount'],2)?></strong></div>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</section>
<?php require __DIR__.'/../includes/footer.php'; ?>
