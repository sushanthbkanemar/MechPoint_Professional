<?php
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/auth.php';

if (!empty($_SESSION['user_id'])) {
    redirect_by_role($_SESSION['role']);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Please enter a valid email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT id, full_name, email, password_hash, role, status FROM users WHERE email = ? AND role = 'user' LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $error = 'Incorrect customer email or password.';
        } elseif ($user['status'] !== 'active') {
            $error = 'Your customer account is currently blocked. Please contact support.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = 'user';
            header('Location: ../user/index.php');
            exit;
        }
    }
}

$pageTitle = 'Customer Login';
require __DIR__ . '/../includes/header.php';
?>
<section class="auth-page">
  <div class="container">
    <div class="auth-shell">
      <div class="auth-visual">
        <div class="eyebrow">MECHPOINT CUSTOMER</div>
        <h1>Get back<br><span>on the road.</span></h1>
        <p>Find nearby garages, book vehicle services, track requests, view bills and manage your roadside service journey.</p>
        <div class="auth-points">
          <div><i class="bi bi-geo-alt"></i> Find garages by PIN or area</div>
          <div><i class="bi bi-calendar2-check"></i> Book vehicle service</div>
          <div><i class="bi bi-receipt"></i> Track bills and payments</div>
        </div>
      </div>
      <div class="auth-form">
        <div class="mb-4">
          <div class="eyebrow">Customer Portal</div>
          <h2>Customer Login</h2>
          <p class="text-secondary">Sign in to find a nearby garage and manage your vehicle service.</p>
        </div>
        <?php if ($error): ?><div class="alert alert-danger border-0"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" novalidate>
          <div class="mb-3"><label class="form-label">Email address</label><input class="form-control mp-input" type="email" name="email" placeholder="you@example.com" required></div>
          <div class="mb-4"><label class="form-label">Password</label><input class="form-control mp-input" type="password" name="password" placeholder="Enter password" required></div>
          <button class="btn btn-danger mp-btn w-100 py-3" type="submit">Login as Customer <i class="bi bi-arrow-right ms-1"></i></button>
        </form>
        <div class="text-center mt-4 text-secondary">New customer? <a class="text-white fw-semibold" href="register.php">Create an account</a></div>
        <div class="role-switch mt-4">
          <div class="small text-secondary mb-2">Looking for another portal?</div>
          <a href="../shop/login.php">Shop / Garage Login</a>
          <a href="../admin/login.php">Admin Login</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
