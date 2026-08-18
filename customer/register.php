<?php
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/auth.php';

if (!empty($_SESSION['user_id'])) {
    redirect_by_role($_SESSION['role']);
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || $password === '') {
        $error = 'Please complete all required fields correctly.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must contain at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, address, password_hash, role) VALUES (?, ?, ?, ?, ?, 'user')");
            $stmt->execute([$name, $email, $phone, $address, $hash]);
            $success = 'Account created successfully. You can now sign in.';
        }
    }
}

$pageTitle = 'Create Account';
require __DIR__ . '/../includes/header.php';
?>
<section class="auth-page">
    <div class="container">
        <div class="auth-shell register-shell">
            <div class="auth-visual">
                <div class="eyebrow">JOIN MECHPOINT</div>
                <h1>Start your<br><span>journey.</span></h1>
                <p>Create a customer account and manage service requests, bills, payments and feedback from one place.</p>
                <div class="auth-points">
                    <div><i class="bi bi-check2-circle"></i> Quick service requests</div>
                    <div><i class="bi bi-receipt"></i> Digital bills</div>
                    <div><i class="bi bi-chat-dots"></i> Garage communication</div>
                </div>
            </div>
            <div class="auth-form">
                <div class="mb-4">
                    <div class="eyebrow">Customer Registration</div>
                    <h2>Create account</h2>
                    <p class="text-secondary">Your account is securely stored in MySQL.</p>
                </div>

                <?php if ($error): ?><div class="alert alert-danger border-0"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                <?php if ($success): ?><div class="alert alert-success border-0"><?= htmlspecialchars($success) ?></div><?php endif; ?>

                <form method="post">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full name *</label>
                            <input class="form-control mp-input" name="full_name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone *</label>
                            <input class="form-control mp-input" name="phone" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email *</label>
                            <input class="form-control mp-input" type="email" name="email" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <input class="form-control mp-input" name="address">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password *</label>
                            <input class="form-control mp-input" type="password" name="password" minlength="8" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm password *</label>
                            <input class="form-control mp-input" type="password" name="confirm_password" minlength="8" required>
                        </div>
                    </div>
                    <button class="btn btn-danger mp-btn w-100 py-3 mt-4" type="submit">Create Account <i class="bi bi-arrow-right ms-1"></i></button>
                </form>

                <div class="text-center mt-4 text-secondary">
                    Already registered? <a class="text-white fw-semibold" href="login.php">Sign in</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>