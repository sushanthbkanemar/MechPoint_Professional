<?php
require __DIR__ . '/../config/auth.php';
require_role('user');
require __DIR__ . '/../config/database.php';

$userId = (int)($_SESSION['user_id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT
        b.id,
        b.request_id,
        b.bill_no,
        b.amount,
        b.discount,
        b.total_amount,
        b.status,
        b.created_at,
        sr.status AS request_status,
        s.service_name,
        sh.shop_name,
        v.vehicle_name,
        v.vehicle_type
    FROM bills b
    JOIN service_requests sr ON sr.id = b.request_id
    LEFT JOIN services s ON s.id = sr.service_id
    LEFT JOIN shops sh ON sh.id = sr.shop_id
    LEFT JOIN vehicles v ON v.id = sr.vehicle_id
    WHERE sr.user_id = ?
    ORDER BY b.id DESC
");

$stmt->execute([$userId]);
$bills = $stmt->fetchAll();

$pageTitle = 'My Bills';
require __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="../assets/css/customer_pages.css">

<section class="customer-page">
    <div class="container">

        <div class="customer-head">
            <div>
                <div class="eyebrow">CUSTOMER WORKSPACE</div>
                <h1>My Bills</h1>
                <p>View invoices generated for your completed services.</p>
            </div>

            <a href="index.php" class="btn btn-outline-light rounded-3">
                ← Dashboard
            </a>
        </div>

        <?php if (!$bills): ?>

            <div class="customer-empty">
                <i class="bi bi-receipt"></i>
                <h3>No bills yet</h3>
                <p>
                    Your garage invoice will appear here after a service is
                    completed and billed.
                </p>
            </div>

        <?php else: ?>

            <div class="bill-list">

                <?php foreach ($bills as $b): ?>

                    <article class="customer-bill">

                        <div class="bill-head">

                            <div>
                                <span class="mini-label">INVOICE</span>

                                <h2>
                                    <?= htmlspecialchars($b['bill_no']) ?>
                                </h2>

                                <p>
                                    <?= htmlspecialchars($b['service_name'] ?: 'Service') ?>
                                    ·
                                    <?= htmlspecialchars($b['shop_name'] ?: 'Garage') ?>
                                </p>
                            </div>

                            <span class="payment-pill <?= $b['status'] === 'paid' ? 'paid' : 'unpaid' ?>">
                                <?= htmlspecialchars(ucfirst($b['status'])) ?>
                            </span>

                        </div>

                        <div class="bill-grid">

                            <div>
                                <span>Vehicle</span>

                                <strong>
                                    <?= htmlspecialchars($b['vehicle_name'] ?: 'Vehicle') ?>
                                </strong>

                                <small>
                                    <?= htmlspecialchars($b['vehicle_type'] ?: '') ?>
                                </small>
                            </div>

                            <div>
                                <span>Service Amount</span>

                                <strong>
                                    ₹<?= number_format((float)$b['amount'], 2) ?>
                                </strong>
                            </div>

                            <div>
                                <span>Discount</span>

                                <strong>
                                    ₹<?= number_format((float)$b['discount'], 2) ?>
                                </strong>
                            </div>

                            <div class="total">
                                <span>Total Payable</span>

                                <strong>
                                    ₹<?= number_format((float)$b['total_amount'], 2) ?>
                                </strong>
                            </div>

                        </div>

                        <div class="bill-foot">

                            <span>
                                Invoice date:
                                <?= htmlspecialchars(
                                    date('d M Y', strtotime($b['created_at']))
                                ) ?>
                            </span>

                            <?php if ($b['status'] === 'unpaid'): ?>

                                <a
                                    href="payment.php?bill_id=<?= (int)$b['id'] ?>"
                                    class="btn btn-danger"
                                >
                                    Pay ₹<?= number_format((float)$b['total_amount'], 2) ?>
                                </a>

                            <?php else: ?>

                                <span class="paid-note">
                                    ✓ Payment completed
                                </span>

                            <?php endif; ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>