<?php
require __DIR__ . '/../config/auth.php';
require_role('user');
$pageTitle='Customer Dashboard';
require __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="../assets/css/customer_dashboard.css">

<section class="cp-dashboard">
  <div class="cp-container">
    <div class="cp-top">
      <div>
        <div class="cp-eyebrow">CUSTOMER WORKSPACE</div>
        <h1>Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?>.</h1>
        <p>Book a service and keep track of your vehicle care journey.</p>
      </div>
      <a href="../logout.php" class="cp-logout">Logout <span>→</span></a>
    </div>

    <div class="cp-grid">
      <a class="cp-card" href="find_garage.php">
        <div class="cp-icon"><i class="bi bi-search"></i></div>
        <span class="cp-arrow">↗</span>
        <div class="cp-title">Find a Garage</div>
        <div class="cp-desc">Browse registered service providers</div>
      </a>

      <a class="cp-card" href="book_service.php">
        <div class="cp-icon"><i class="bi bi-calendar2-check"></i></div>
        <span class="cp-arrow">↗</span>
        <div class="cp-title">Book Service</div>
        <div class="cp-desc">Send a service request</div>
      </a>

      <a class="cp-card" href="bills.php">
        <div class="cp-icon"><i class="bi bi-receipt"></i></div>
        <span class="cp-arrow">↗</span>
        <div class="cp-title">My Bills</div>
        <div class="cp-desc">View generated invoices</div>
      </a>

      <a class="cp-card" href="bookings.php">
    <div class="cp-icon"><i class="bi bi-calendar-check"></i></div>
    <span class="cp-arrow">↗</span>
    <div class="cp-title">My Bookings</div>
    <div class="cp-desc">Track your service requests</div>
     </a>

      <a class="cp-card" href="feedback.php">
        <div class="cp-icon"><i class="bi bi-chat-dots"></i></div>
        <span class="cp-arrow">↗</span>
        <div class="cp-title">Feedback</div>
        <div class="cp-desc">Share your experience</div>
      </a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
