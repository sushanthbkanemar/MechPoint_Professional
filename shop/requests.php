<?php
require __DIR__ . '/../config/auth.php';
require_role('shop');
require __DIR__ . '/../config/database.php';

$message = '';
$error = '';

$shopUserId = (int)($_SESSION['user_id'] ?? 0);

/* Find the garage owned by the logged-in shop account. */
$shopStmt = $pdo->prepare("SELECT id, shop_name FROM shops WHERE owner_user_id = ? LIMIT 1");
$shopStmt->execute([$shopUserId]);
$shop = $shopStmt->fetch();

if (!$shop) {
    $shopStmt = $pdo->prepare("SELECT id, shop_name FROM shops WHERE email = ? LIMIT 1");
    $shopStmt->execute([$_SESSION['email'] ?? '']);
    $shop = $shopStmt->fetch();
}

$shopId = (int)($shop['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $shopId) {
    $requestId = (int)($_POST['request_id'] ?? 0);
    $newStatus = $_POST['status'] ?? '';

    $allowed = ['pending', 'accepted', 'rejected', 'in_progress', 'completed'];

    if (!$requestId || !in_array($newStatus, $allowed, true)) {
        $error = 'Invalid request action.';
    } else {
        $stmt = $pdo->prepare("
            UPDATE service_requests
            SET status = ?
            WHERE id = ? AND shop_id = ?
        ");
        $stmt->execute([$newStatus, $requestId, $shopId]);

        if ($stmt->rowCount() > 0) {
            $message = 'Request status updated successfully.';
        } else {
            $error = 'The request could not be updated.';
        }
    }
}

$requests = [];

if ($shopId) {
    $stmt = $pdo->prepare("
        SELECT
            sr.id,
            sr.request_message,
            sr.status,
            u.full_name AS customer_name,
            u.email AS customer_email,
            u.phone AS customer_phone,
            v.vehicle_name,
            v.vehicle_type,
            s.service_name,
            s.base_amount
        FROM service_requests sr
        LEFT JOIN users u ON u.id = sr.user_id
        LEFT JOIN vehicles v ON v.id = sr.vehicle_id
        LEFT JOIN services s ON s.id = sr.service_id
        WHERE sr.shop_id = ?
        ORDER BY sr.id DESC
    ");
    $stmt->execute([$shopId]);
    $requests = $stmt->fetchAll();
}

function status_label($status) {
    return ucwords(str_replace('_', ' ', $status ?: 'pending'));
}

function status_class($status) {
    return match ($status) {
        'accepted' => 'status-accepted',
        'rejected' => 'status-rejected',
        'in_progress' => 'status-progress',
        'completed' => 'status-completed',
        default => 'status-pending',
    };
}

$pageTitle = 'Service Requests';
require __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="../assets/css/shop_requests.css">

<section class="shop-requests-page">
<div class="container">
    <div class="requests-head">
        <div>
            <div class="eyebrow">GARAGE WORKSPACE</div>
            <h1>Service Requests</h1>
            <p>Review customer bookings and move each request through its service journey.</p>
        </div>
        <a href="index.php" class="btn btn-outline-light rounded-3">
            <i class="bi bi-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    <?php if ($message): ?>
        <div class="request-alert success-alert">
            <i class="bi bi-check-circle"></i>
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="request-alert error-alert">
            <i class="bi bi-exclamation-circle"></i>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="request-summary">
        <div>
            <span>Total requests</span>
            <strong><?= count($requests) ?></strong>
        </div>
        <div>
            <span>Pending</span>
            <strong><?= count(array_filter($requests, fn($r) => ($r['status'] ?? 'pending') === 'pending')) ?></strong>
        </div>
        <div>
            <span>In progress</span>
            <strong><?= count(array_filter($requests, fn($r) => ($r['status'] ?? '') === 'in_progress')) ?></strong>
        </div>
        <div>
            <span>Completed</span>
            <strong><?= count(array_filter($requests, fn($r) => ($r['status'] ?? '') === 'completed')) ?></strong>
        </div>
    </div>

    <?php if (!$shopId): ?>
        <div class="empty-request">
            <i class="bi bi-shop"></i>
            <h3>Garage account not linked</h3>
            <p>The current shop account could not be matched to a registered garage.</p>
        </div>
    <?php elseif (!$requests): ?>
        <div class="empty-request">
            <i class="bi bi-inbox"></i>
            <h3>No service requests yet</h3>
            <p>Customer bookings sent to <?= htmlspecialchars($shop['shop_name']) ?> will appear here.</p>
        </div>
    <?php else: ?>
        <div class="request-list">
        <?php foreach ($requests as $r): ?>
            <?php $status = $r['status'] ?: 'pending'; ?>
            <article class="request-card">
                <div class="request-top">
                    <div>
                        <span class="request-number">REQUEST #<?= (int)$r['id'] ?></span>
                        <h2><?= htmlspecialchars($r['service_name'] ?: 'Service Request') ?></h2>
                    </div>
                    <span class="status-pill <?= status_class($status) ?>">
                        <?= htmlspecialchars(status_label($status)) ?>
                    </span>
                </div>

                <div class="request-grid">
                    <div class="request-info">
                        <span>Customer</span>
                        <strong><?= htmlspecialchars($r['customer_name'] ?: 'Customer') ?></strong>
                        <small><?= htmlspecialchars($r['customer_email'] ?: '') ?></small>
                        <?php if (!empty($r['customer_phone'])): ?>
                            <small><?= htmlspecialchars($r['customer_phone']) ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="request-info">
                        <span>Vehicle</span>
                        <strong><?= htmlspecialchars($r['vehicle_name'] ?: 'Vehicle') ?></strong>
                        <small><?= htmlspecialchars($r['vehicle_type'] ?: '') ?></small>
                    </div>

                    <div class="request-info">
                        <span>Base amount</span>
                        <strong>₹<?= number_format((float)($r['base_amount'] ?? 0), 2) ?></strong>
                        <small>Service request #<?= (int)$r['id'] ?></small>
                    </div>
                </div>

                <?php if (!empty($r['request_message'])): ?>
                    <div class="request-message">
                        <span>Customer message</span>
                        <p><?= nl2br(htmlspecialchars($r['request_message'])) ?></p>
                    </div>
                <?php endif; ?>

                <div class="request-actions">
                    <?php if ($status === 'pending'): ?>
                        <form method="post">
                            <input type="hidden" name="request_id" value="<?= (int)$r['id'] ?>">
                            <input type="hidden" name="status" value="accepted">
                            <button class="btn btn-danger action-btn" type="submit">
                                <i class="bi bi-check2"></i> Accept Request
                            </button>
                        </form>
                        <form method="post">
                            <input type="hidden" name="request_id" value="<?= (int)$r['id'] ?>">
                            <input type="hidden" name="status" value="rejected">
                            <button class="btn btn-outline-light action-btn" type="submit">
                                <i class="bi bi-x-lg"></i> Reject
                            </button>
                        </form>
                    <?php elseif ($status === 'accepted'): ?>
                        <form method="post">
                            <input type="hidden" name="request_id" value="<?= (int)$r['id'] ?>">
                            <input type="hidden" name="status" value="in_progress">
                            <button class="btn btn-danger action-btn" type="submit">
                                <i class="bi bi-play-fill"></i> Start Service
                            </button>
                        </form>
                    <?php elseif ($status === 'in_progress'): ?>
                        <form method="post">
                            <input type="hidden" name="request_id" value="<?= (int)$r['id'] ?>">
                            <input type="hidden" name="status" value="completed">
                            <button class="btn btn-danger action-btn" type="submit">
                                <i class="bi bi-check2-circle"></i> Mark Completed
                            </button>
                        </form>
                    <?php elseif ($status === 'completed'): ?>
                        <span class="completed-note"><i class="bi bi-check-circle"></i> Service completed</span>
                    <?php else: ?>
                        <span class="completed-note"><i class="bi bi-x-circle"></i> Request rejected</span>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
