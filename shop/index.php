<?php
require __DIR__ . '/../config/auth.php';
require_role('shop');
$pageTitle = 'Shop Dashboard';
require __DIR__ . '/../includes/header.php';
?>
<section class="dashboard-page">
<div class="container py-5">
    <div class="dashboard-head">
        <div>
            <div class="eyebrow">Garage Workspace</div>
            <h1>Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?>.</h1>
            <p class="text-secondary">Manage customer requests, services, bills and payments.</p>
        </div>
        <a href="../logout.php" class="btn btn-outline-light rounded-3">Logout</a>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-md-6 col-lg-3">
            <a href="requests.php" class="dashboard-card d-block text-decoration-none">
                <div class="service-icon mb-4"><i class="bi bi-inbox"></i></div>
                <h5 class="text-white">Requests</h5>
                <p class="text-secondary mb-0">Customer service requests</p>
                <span class="card-arrow"><i class="bi bi-arrow-up-right"></i></span>
            </a>
        </div>
        <div class="col-md-6 col-lg-3">
            <a href="services.php" class="dashboard-card d-block text-decoration-none">
                <div class="service-icon mb-4"><i class="bi bi-tools"></i></div>
                <h5 class="text-white">Services</h5>
                <p class="text-secondary mb-0">Vehicle service details</p>
                <span class="card-arrow"><i class="bi bi-arrow-up-right"></i></span>
            </a>
        </div>
        <div class="col-md-6 col-lg-3">
            <a href="billing.php" class="dashboard-card d-block text-decoration-none">
                <div class="service-icon mb-4"><i class="bi bi-receipt"></i></div>
                <h5 class="text-white">Billing</h5>
                <p class="text-secondary mb-0">Generate and view bills</p>
                <span class="card-arrow"><i class="bi bi-arrow-up-right"></i></span>
            </a>
        </div>
        <div class="col-md-6 col-lg-3">
            <a href="payments.php" class="dashboard-card d-block text-decoration-none">
                <div class="service-icon mb-4"><i class="bi bi-credit-card"></i></div>
                <h5 class="text-white">Payments</h5>
                <p class="text-secondary mb-0">Track payment status</p>
                <span class="card-arrow"><i class="bi bi-arrow-up-right"></i></span>
            </a>
        </div>
    </div>
</div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
