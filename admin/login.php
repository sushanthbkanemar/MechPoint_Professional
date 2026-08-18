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
        $stmt = $pdo->prepare("SELECT id, full_name, email, password_hash, role, status FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $error = 'Incorrect administrator email or password.';
        } elseif ($user['status'] !== 'active') {
            $error = 'This administrator account is inactive or blocked.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = 'admin';
            header('Location: index.php');
            exit;
        }
    }
}

$pageTitle = 'Admin Login';
require __DIR__ . '/../includes/header.php';
?>
<section class="auth-page">
  <div class="container">
    <div class="auth-shell">
      <div class="auth-visual">
        <div class="eyebrow">MECHPOINT CONTROL CENTER</div>
        <h1>Manage the<br><span>platform.</span></h1>
        <p>Control customers, garages, services, vehicles, feedback and platform communication from the administrative workspace.</p>
        <div class="auth-points">
          <div><i class="bi bi-people"></i> Manage platform users</div>
          <div><i class="bi bi-shop"></i> Manage registered garages</div>
          <div><i class="bi bi-bar-chart"></i> Monitor operations</div>
        </div>
      </div>
      <div class="auth-form">
        <div class="mb-4">
          <div class="eyebrow">Administration Portal</div>
          <h2>Admin Login</h2>
          <p class="text-secondary">Authorized administrators only.</p>
        </div>
        <?php if ($error): ?><div class="alert alert-danger border-0"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" novalidate>
          <div class="mb-3"><label class="form-label">Administrator email</label><input class="form-control mp-input" type="email" name="email" placeholder="admin@example.com" required></div>
          <div class="mb-4"><label class="form-label">Password</label><input class="form-control mp-input" type="password" name="password" placeholder="Enter password" required></div>
          <button class="btn btn-danger mp-btn w-100 py-3" type="submit">Login as Admin <i class="bi bi-arrow-right ms-1"></i></button>
        </form>
        <div class="role-switch mt-4">
          <div class="small text-secondary mb-2">Other MechPoint portals</div>
          <a href="../customer/login.php">Customer Login</a>
          <a href="../shop/login.php">Shop / Garage Login</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
