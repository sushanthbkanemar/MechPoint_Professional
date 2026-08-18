<?php

require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/database.php';

if (empty($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$userId = (int)($_SESSION['user_id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT
        sr.id,
        sr.request_message,
        sr.status,
        sr.requested_at,
        sr.updated_at,

        s.service_name,
        s.base_amount,

        sh.shop_name,
        sh.address,
        sh.phone,

        v.vehicle_name,
        v.vehicle_type

    FROM service_requests sr

    LEFT JOIN services s
        ON s.id = sr.service_id

    LEFT JOIN shops sh
        ON sh.id = sr.shop_id

    LEFT JOIN vehicles v
        ON v.id = sr.vehicle_id

    WHERE sr.user_id = ?

    ORDER BY sr.id DESC
");

$stmt->execute([$userId]);
$bookings = $stmt->fetchAll();

$pageTitle = 'My Bookings';

require __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="../assets/css/customer_pages.css">

<section class="customer-page">

    <div class="container">

        <!-- HEADER -->
        <div class="customer-head"
             style="position:relative; width:100%; min-height:90px;">

            <div>

                <div class="eyebrow">
                    CUSTOMER WORKSPACE
                </div>

                <h1>
                    My Bookings
                </h1>

                <p>
                    Track your service requests and vehicle service history.
                </p>

            </div>

            <a href="index.php"
               class="btn btn-outline-light rounded-3"
               style="position:absolute; right:0; top:0; margin:0; z-index:10;">
                ← Dashboard
            </a>

        </div>


        <!-- BOOKINGS -->
        <?php if (!empty($bookings)): ?>

            <div class="bill-list">

                <?php foreach ($bookings as $booking): ?>

                    <article class="customer-bill">

                        <div class="bill-head">

                            <div>

                                <span class="mini-label">
                                    SERVICE REQUEST
                                </span>

                                <h2>
                                    <?= htmlspecialchars($booking['service_name'] ?? 'Service') ?>
                                </h2>

                                <p>
                                    <?= htmlspecialchars($booking['shop_name'] ?? 'Garage') ?>
                                </p>

                            </div>


                            <span class="payment-pill
                                <?= strtolower($booking['status']) === 'completed'
                                    ? 'paid'
                                    : 'unpaid' ?>">

                                <?= htmlspecialchars(ucfirst($booking['status'])) ?>

                            </span>

                        </div>


                        <div class="bill-grid">

                            <div>
                                <span>Vehicle</span>

                                <strong>
                                    <?= htmlspecialchars($booking['vehicle_name'] ?? 'N/A') ?>
                                </strong>

                                <small>
                                    <?= htmlspecialchars($booking['vehicle_type'] ?? '') ?>
                                </small>
                            </div>


                            <div>
                                <span>Garage</span>

                                <strong>
                                    <?= htmlspecialchars($booking['shop_name'] ?? 'N/A') ?>
                                </strong>

                                <small>
                                    <?= htmlspecialchars($booking['phone'] ?? '') ?>
                                </small>
                            </div>


                            <div>
                                <span>Service Amount</span>

                                <strong>
                                    ₹<?= number_format((float)($booking['base_amount'] ?? 0), 2) ?>
                                </strong>

                                <small>
                                    <?= htmlspecialchars($booking['service_name'] ?? '') ?>
                                </small>
                            </div>


                            <div class="total">
                                <span>Status</span>

                                <strong>
                                    <?= htmlspecialchars(ucfirst($booking['status'])) ?>
                                </strong>

                                <small>
                                    <?= date(
                                        'd M Y',
                                        strtotime($booking['requested_at'])
                                    ) ?>
                                </small>
                            </div>

                        </div>


                        <?php if (!empty($booking['request_message'])): ?>

                            <div class="bill-foot">

                                <span>
                                    <strong>Request:</strong>
                                    <?= htmlspecialchars($booking['request_message']) ?>
                                </span>

                            </div>

                        <?php endif; ?>


                        <div class="bill-foot">

                            <span>
                                📍 <?= htmlspecialchars($booking['address'] ?? 'Address not available') ?>
                            </span>

                            <span>
                                Requested:
                                <?= date(
                                    'd M Y, h:i A',
                                    strtotime($booking['requested_at'])
                                ) ?>
                            </span>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>


        <?php else: ?>

            <div class="customer-empty">

                <i class="bi bi-calendar-x"></i>

                <h3>
                    No bookings yet
                </h3>

                <p>
                    You have not submitted any service requests yet.
                </p>

                <a href="book_service.php"
                   class="btn btn-danger mt-3">
                    Book a Service →
                </a>

            </div>

        <?php endif; ?>

    </div>

</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>