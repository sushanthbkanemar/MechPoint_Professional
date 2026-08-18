<?php
require __DIR__ . '/includes/admin_header.php';
require __DIR__ . '/../config/database.php';

$counts = [];
foreach ([
    'users' => 'Users',
    'shops' => 'Garages',
    'vehicles' => 'Vehicles',
    'services' => 'Services',
    'service_requests' => 'Requests',
    'feedback' => 'Feedback'
] as $table => $label) {
    $counts[$table] = (int)$pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
}
$recentUsers = $pdo->query("SELECT full_name,email,role,created_at FROM users ORDER BY id DESC LIMIT 5")->fetchAll();
?>
<div class="page-heading">
    <div><div class="eyebrow">Control Center</div><h1>Dashboard overview</h1><p>Monitor and manage the MechPoint platform.</p></div>
    <a class="btn btn-soft px-3 py-2" href="../index.php" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i>View Website</a>
</div>

<div class="row g-3 mb-4">
<?php
$statData = [
 ['users','bi-people-fill','Registered Users','accounts'],
 ['shops','bi-shop','Registered Garages','service providers'],
 ['vehicles','bi-car-front-fill','Vehicle Types','catalog items'],
 ['services','bi-tools','Services','service categories'],
 ['service_requests','bi-inbox','Requests','customer requests'],
 ['feedback','bi-chat-square-heart-fill','Feedback','customer responses']
];
foreach($statData as $s):
?>
<div class="col-6 col-xl-2">
<div class="stat-card">
<div class="stat-icon"><i class="bi <?= $s[1] ?>"></i></div>
<div class="stat-value"><?= $counts[$s[0]] ?></div>
<div class="stat-label"><?= $s[2] ?></div>
<div class="stat-note"><?= $s[3] ?></div>
</div>
</div>
<?php endforeach; ?>
</div>

<div class="row g-4">
<div class="col-xl-8">
<div class="admin-panel">
<div class="panel-head"><div><h5>Quick management</h5><span>Jump directly into a module</span></div></div>
<div class="row g-3 p-3">
<?php foreach([
 ['vehicles.php','bi-car-front-fill','Manage Vehicles','Add, edit and remove vehicle types'],
 ['services.php','bi-wrench-adjustable','Manage Services','Control service categories and pricing'],
 ['shops.php','bi-shop','Manage Garages','Register and manage service centers'],
 ['users.php','bi-people-fill','Manage Users','Review customer and staff accounts']
] as $q): ?>
<div class="col-md-6"><a href="<?= $q[0] ?>" class="stat-card d-block text-decoration-none"><div class="stat-icon"><i class="bi <?= $q[1] ?>"></i></div><h6 class="text-white mt-3 mb-1"><?= $q[2] ?></h6><span class="stat-note"><?= $q[3] ?></span></a></div>
<?php endforeach; ?>
</div>
</div>
</div>
<div class="col-xl-4">
<div class="admin-panel h-100">
<div class="panel-head"><div><h5>Recent accounts</h5><span>Latest registrations</span></div></div>
<div class="mini-list">
<?php foreach($recentUsers as $u): ?>
<div class="mini-row"><div><strong><?= htmlspecialchars($u['full_name']) ?></strong><br><span><?= htmlspecialchars($u['email']) ?></span></div><span class="badge-role"><?= htmlspecialchars($u['role']) ?></span></div>
<?php endforeach; ?>
</div>
</div>
</div>
</div>
<?php require __DIR__ . '/includes/admin_footer.php'; ?>
