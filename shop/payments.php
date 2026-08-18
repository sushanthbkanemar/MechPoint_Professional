<?php
require __DIR__ . '/../config/auth.php';
require_role('shop');
require __DIR__ . '/../config/database.php';

$pageTitle = 'Payments';

/*
 * Find the garage owned by the logged-in shop account.
 */
$shopUserId = (int)($_SESSION['user_id'] ?? 0);

$shopStmt = $pdo->prepare("
    SELECT id, shop_name
    FROM shops
    WHERE owner_user_id = ?
    LIMIT 1
");
$shopStmt->execute([$shopUserId]);
$shop = $shopStmt->fetch();

if (!$shop) {
    $shopStmt = $pdo->prepare("
        SELECT id, shop_name
        FROM shops
        WHERE email = ?
        LIMIT 1
    ");
    $shopStmt->execute([$_SESSION['email'] ?? '']);
    $shop = $shopStmt->fetch();
}

$shopId = (int)($shop['id'] ?? 0);

$payments = [];

if ($shopId) {
    $stmt = $pdo->prepare("
        SELECT
            p.id,
            p.bill_id,
            p.payment_method,
            p.payment_status,
            p.transaction_ref,
            p.paid_at,

            b.bill_no,
            b.amount,
            b.discount,
            b.total_amount,
            b.status AS bill_status,

            sr.id AS request_id,
            sr.status AS request_status,

            u.full_name AS customer_name,
            u.email AS customer_email,

            v.vehicle_name,
            v.vehicle_type,

            s.service_name

        FROM payments p

        INNER JOIN bills b
            ON b.id = p.bill_id

        INNER JOIN service_requests sr
            ON sr.id = b.request_id

        LEFT JOIN users u
            ON u.id = sr.user_id

        LEFT JOIN vehicles v
            ON v.id = sr.vehicle_id

        LEFT JOIN services s
            ON s.id = sr.service_id

        WHERE sr.shop_id = ?

        ORDER BY p.id DESC
    ");

    $stmt->execute([$shopId]);
    $payments = $stmt->fetchAll();
}

/*
 * Payment statistics.
 */
$totalPayments = count($payments);

$completedPayments = count(array_filter(
    $payments,
    fn($p) => ($p['payment_status'] ?? '') === 'completed'
));

$onlinePayments = count(array_filter(
    $payments,
    fn($p) => ($p['payment_method'] ?? '') === 'online'
));

$cashPayments = count(array_filter(
    $payments,
    fn($p) => ($p['payment_method'] ?? '') === 'cash'
));

$totalCollected = 0;

foreach ($payments as $payment) {
    if (($payment['payment_status'] ?? '') === 'completed') {
        $totalCollected += (float)($payment['total_amount'] ?? 0);
    }
}

function payment_method_label($method)
{
    return match ($method) {
        'online' => 'Online Payment',
        'cash' => 'Cash at Garage',
        default => ucwords(str_replace('_', ' ', $method ?: 'Unknown'))
    };
}

function payment_status_class($status)
{
    return match ($status) {
        'completed' => 'status-completed',
        'failed' => 'status-rejected',
        'pending' => 'status-pending',
        default => 'status-pending'
    };
}

require __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="../assets/css/customer_pages.css">

<style>
.payment-page {
    padding: 60px 0;
}

.payment-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 30px;
    margin-bottom: 35px;
}

.payment-head h1 {
    margin: 5px 0 10px;
    font-family: inherit;
    font-size: clamp(3.5rem, 7vw, 6rem);
    font-weight: 800;
    line-height: .95;
    letter-spacing: -0.05em;
}
.payment-head p {
    margin: 0;
}

.payment-summary {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 30px;
}

.payment-stat {
    padding: 24px;
    border-radius: 18px;
    border: 1px solid rgba(255,255,255,.08);
    background: #11161e;
}

.payment-stat span {
    display: block;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
    opacity: .6;
    margin-bottom: 10px;
}

.payment-stat strong {
    display: block;
    font-size: 25px;
}

.payment-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.payment-card {
    background: #11161e;
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 22px;
    padding: 28px;
}

.payment-card-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    margin-bottom: 25px;
}

.payment-card-head h2 {
    margin: 5px 0;
}

.payment-card-head p {
    margin: 0;
    opacity: .65;
}

.payment-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
}

.payment-info {
    padding: 18px;
    border-radius: 14px;
    background: #090d13;
    border: 1px solid rgba(255,255,255,.05);
}

.payment-info span {
    display: block;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
    opacity: .55;
    margin-bottom: 8px;
}

.payment-info strong {
    display: block;
}

.payment-info small {
    display: block;
    margin-top: 5px;
    opacity: .55;
}

.payment-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-top: 22px;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,.08);
}

.payment-reference {
    font-size: 13px;
    opacity: .65;
}

.payment-status {
    display: inline-flex;
    padding: 8px 14px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
}

.status-completed {
    color: #70e6a5;
    background: rgba(25,140,80,.15);
    border: 1px solid rgba(25,140,80,.35);
}

.status-rejected {
    color: #ff7180;
    background: rgba(220,50,70,.12);
    border: 1px solid rgba(220,50,70,.3);
}

.status-pending {
    color: #f5c45d;
    background: rgba(200,140,20,.12);
    border: 1px solid rgba(200,140,20,.3);
}

.empty-payment {
    text-align: center;
    padding: 70px 30px;
    border-radius: 22px;
    background: #11161e;
    border: 1px solid rgba(255,255,255,.08);
}

.empty-payment i {
    font-size: 42px;
    opacity: .6;
}

.empty-payment h3 {
    margin: 18px 0 8px;
}

.empty-payment p {
    opacity: .6;
}

@media (max-width: 900px) {
    .payment-summary {
        grid-template-columns: repeat(2, 1fr);
    }

    .payment-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .payment-head {
        flex-direction: column;
        align-items: flex-start;
    }

    .payment-summary,
    .payment-grid {
        grid-template-columns: 1fr;
    }

    .payment-footer {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>

<section class="payment-page">
<div class="container">

    <div class="payment-head">
        <div>
            <div class="eyebrow">GARAGE WORKSPACE</div>
            <h1>Payments</h1>
            <p>
                Track payments received for completed customer services.
            </p>
        </div>

        <a href="index.php" class="btn btn-outline-light rounded-3">
            ← Dashboard
        </a>
    </div>

    <div class="payment-summary">

        <div class="payment-stat">
            <span>Total Payments</span>
            <strong><?= $totalPayments ?></strong>
        </div>

        <div class="payment-stat">
            <span>Completed</span>
            <strong><?= $completedPayments ?></strong>
        </div>

        <div class="payment-stat">
            <span>Online Payments</span>
            <strong><?= $onlinePayments ?></strong>
        </div>

        <div class="payment-stat">
            <span>Total Collected</span>
            <strong>
                ₹<?= number_format($totalCollected, 2) ?>
            </strong>
        </div>

    </div>

    <?php if (!$shopId): ?>

        <div class="empty-payment">
            <i class="bi bi-shop"></i>

            <h3>Garage account not linked</h3>

            <p>
                The current shop account could not be matched
                to a registered garage.
            </p>
        </div>

    <?php elseif (!$payments): ?>

        <div class="empty-payment">
            <i class="bi bi-credit-card"></i>

            <h3>No payments yet</h3>

            <p>
                Customer payments will appear here after an invoice
                has been paid.
            </p>
        </div>

    <?php else: ?>

        <div class="payment-list">

            <?php foreach ($payments as $payment): ?>

                <?php
                $status = $payment['payment_status'] ?: 'pending';
                ?>

                <article class="payment-card">

                    <div class="payment-card-head">

                        <div>
                            <span class="mini-label">
                                PAYMENT #<?= (int)$payment['id'] ?>
                            </span>

                            <h2>
                                <?= htmlspecialchars(
                                    $payment['service_name'] ?: 'Service'
                                ) ?>
                            </h2>

                            <p>
                                Invoice
                                <?= htmlspecialchars(
                                    $payment['bill_no'] ?: 'N/A'
                                ) ?>
                            </p>
                        </div>

                        <span class="payment-status <?= payment_status_class($status) ?>">
                            <?= htmlspecialchars(
                                ucwords(str_replace('_', ' ', $status))
                            ) ?>
                        </span>

                    </div>

                    <div class="payment-grid">

                        <div class="payment-info">
                            <span>Customer</span>

                            <strong>
                                <?= htmlspecialchars(
                                    $payment['customer_name'] ?: 'Customer'
                                ) ?>
                            </strong>

                            <small>
                                <?= htmlspecialchars(
                                    $payment['customer_email'] ?: ''
                                ) ?>
                            </small>
                        </div>

                        <div class="payment-info">
                            <span>Vehicle</span>

                            <strong>
                                <?= htmlspecialchars(
                                    $payment['vehicle_name'] ?: 'Vehicle'
                                ) ?>
                            </strong>

                            <small>
                                <?= htmlspecialchars(
                                    $payment['vehicle_type'] ?: ''
                                ) ?>
                            </small>
                        </div>

                        <div class="payment-info">
                            <span>Payment Method</span>

                            <strong>
                                <?= htmlspecialchars(
                                    payment_method_label(
                                        $payment['payment_method']
                                    )
                                ) ?>
                            </strong>

                            <small>
                                ₹<?= number_format(
                                    (float)$payment['total_amount'],
                                    2
                                ) ?>
                            </small>
                        </div>

                        <div class="payment-info">
                            <span>Total Paid</span>

                            <strong>
                                ₹<?= number_format(
                                    (float)$payment['total_amount'],
                                    2
                                ) ?>
                            </strong>

                            <small>
                                <?= htmlspecialchars(
                                    $payment['paid_at'] ?: 'Not paid'
                                ) ?>
                            </small>
                        </div>

                    </div>

                    <div class="payment-footer">

                        <div class="payment-reference">
                            Transaction Reference:
                            <strong>
                                <?= htmlspecialchars(
                                    $payment['transaction_ref'] ?: 'N/A'
                                ) ?>
                            </strong>
                        </div>

                        <div>
                            <?php if ($status === 'completed'): ?>

                                <span class="payment-status status-completed">
                                    ✓ Payment Received
                                </span>

                            <?php elseif ($status === 'failed'): ?>

                                <span class="payment-status status-rejected">
                                    ✕ Payment Failed
                                </span>

                            <?php else: ?>

                                <span class="payment-status status-pending">
                                    Payment Pending
                                </span>

                            <?php endif; ?>
                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>