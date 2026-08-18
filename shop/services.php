<?php
require __DIR__ . '/../config/auth.php';
require_role('shop');
require __DIR__ . '/../config/database.php';

$pageTitle = 'Services';

/*
 * Load all available services from the service catalog.
 */
$stmt = $pdo->query("
    SELECT
        id,
        service_name,
        description,
        base_amount
    FROM services
    ORDER BY id DESC
");

$services = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="../assets/css/customer_pages.css">

<section class="customer-page">
    <div class="container">

        <div class="customer-head">
            <div>
                <div class="eyebrow">GARAGE WORKSPACE</div>
                <h1>Services</h1>
                <p>View the vehicle services available on the MechPoint platform.</p>
            </div>

            <a href="index.php" class="btn btn-outline-light rounded-3">
                ← Dashboard
            </a>
        </div>

        <?php if (!$services): ?>

            <div class="customer-empty">
                <i class="bi bi-tools"></i>
                <h3>No services available</h3>
                <p>
                    Services added by the administrator will appear here.
                </p>
            </div>

        <?php else: ?>

            <div class="bill-list">

                <?php foreach ($services as $service): ?>

                    <article class="customer-bill">

                        <div class="bill-head">
                            <div>
                                <span class="mini-label">SERVICE</span>

                                <h2>
                                    <?= htmlspecialchars($service['service_name']) ?>
                                </h2>

                                <p>
                                    <?= htmlspecialchars(
                                        $service['description'] ?: 'Vehicle service'
                                    ) ?>
                                </p>
                            </div>

                            <span class="payment-pill paid">
                                Available
                            </span>
                        </div>

                        <div class="bill-grid">

                            <div>
                                <span>Service</span>

                                <strong>
                                    <?= htmlspecialchars($service['service_name']) ?>
                                </strong>
                            </div>

                            <div>
                                <span>Description</span>

                                <strong>
                                    <?= htmlspecialchars(
                                        $service['description'] ?: 'No description'
                                    ) ?>
                                </strong>
                            </div>

                            <div class="total">
                                <span>Base Amount</span>

                                <strong>
                                    ₹<?= number_format(
                                        (float)$service['base_amount'],
                                        2
                                    ) ?>
                                </strong>
                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>