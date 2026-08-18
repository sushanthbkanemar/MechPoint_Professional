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
        $stmt = $pdo->prepare("SELECT id, full_name, email, password_hash, role, status FROM users WHERE email = ? AND role = 'shop' LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $error = 'Incorrect garage email or password.';
        } elseif ($user['status'] !== 'active') {
            $error = 'This garage account is inactive or blocked.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = 'shop';
            header('Location: index.php');
            exit;
        }
    }
}

$pageTitle = 'Shop Login';
require __DIR__ . '/../includes/header.php';
?>
<section class="auth-page">
  <div class="container">
    <div class="auth-shell">
      <div class="auth-visual">
        <div class="eyebrow">MECHPOINT GARAGE</div>
        <h1>Run your<br><span>workshop.</span></h1>
        <p>Receive customer requests, manage services, move jobs through their workflow and generate professional bills.</p>
        <div class="auth-points">
          <div><i class="bi bi-inbox"></i> Receive service requests</div>
          <div><i class="bi bi-wrench-adjustable"></i> Manage service workflow</div>
          <div><i class="bi bi-receipt"></i> Generate customer bills</div>
        </div>
      </div>
      <div class="auth-form">
        <div class="mb-4">
          <div class="eyebrow">Garage Portal</div>
          <h2>Shop Login</h2>
          <p class="text-secondary">Sign in to manage your garage's customer service requests.</p>
        </div>
        <?php if ($error): ?><div class="alert alert-danger border-0"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" novalidate>
          <div class="mb-3"><label class="form-label">Garage email</label><input class="form-control mp-input" type="email" name="email" placeholder="garage@example.com" required></div>
          <div class="mb-4"><label class="form-label">Password</label><input class="form-control mp-input" type="password" name="password" placeholder="Enter password" required></div>
          <button class="btn btn-danger mp-btn w-100 py-3" type="submit">Login to Garage <i class="bi bi-arrow-right ms-1"></i></button>
        </form>
        <div class="role-switch mt-4">
          <div class="small text-secondary mb-2">Other MechPoint portals</div>
          <a href="../customer/login.php">Customer Login</a>
          <a href="../admin/login.php">Admin Login</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
