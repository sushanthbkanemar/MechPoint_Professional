<?php
$pageTitle = 'Choose MechPoint Portal';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-page">
  <div class="container">
    <div class="portal-picker">
      <div class="text-center mb-5">
        <div class="eyebrow">MECHPOINT ACCESS</div>
        <h1>Choose your <span>workspace.</span></h1>
        <p class="text-secondary mx-auto">MechPoint now uses separate portals for customers, garages and administrators.</p>
      </div>
      <div class="row g-4">
        <div class="col-lg-4"><a class="portal-card" href="customer/login.php"><div class="portal-icon"><i class="bi bi-person-circle"></i></div><h3>Customer</h3><p>Find nearby garages, book services, track requests, bills and payments.</p><span>Customer Login <i class="bi bi-arrow-right"></i></span></a></div>
        <div class="col-lg-4"><a class="portal-card" href="shop/login.php"><div class="portal-icon"><i class="bi bi-shop"></i></div><h3>Shop / Garage</h3><p>Receive bookings, manage service requests, services and customer billing.</p><span>Garage Login <i class="bi bi-arrow-right"></i></span></a></div>
        <div class="col-lg-4"><a class="portal-card" href="admin/login.php"><div class="portal-icon"><i class="bi bi-shield-lock"></i></div><h3>Administrator</h3><p>Manage users, garages, services, vehicles, feedback and platform operations.</p><span>Admin Login <i class="bi bi-arrow-right"></i></span></a></div>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
