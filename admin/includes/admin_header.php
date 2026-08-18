<?php
require_once __DIR__ . '/../../config/auth.php';
require_role('admin');
$pageTitle = $pageTitle ?? 'Admin Dashboard';
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?> | MechPoint Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="admin-body">
<div class="admin-layout">
<aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-brand">
        <span class="brand-mark"><i class="bi bi-tools"></i></span>
        <span>MECH<span>POINT</span></span>
    </div>
    <div class="admin-label">CONTROL CENTER</div>
    <nav class="admin-nav">
        <a class="<?= $current === 'index.php' ? 'active' : '' ?>" href="index.php"><i class="bi bi-grid-1x2-fill"></i>Dashboard</a>
        <a class="<?= $current === 'vehicles.php' ? 'active' : '' ?>" href="vehicles.php"><i class="bi bi-car-front-fill"></i>Vehicles</a>
        <a class="<?= $current === 'services.php' ? 'active' : '' ?>" href="services.php"><i class="bi bi-wrench-adjustable"></i>Services</a>
        <a class="<?= $current === 'shops.php' ? 'active' : '' ?>" href="shops.php"><i class="bi bi-shop"></i>Garages</a>
        <a class="<?= $current === 'users.php' ? 'active' : '' ?>" href="users.php"><i class="bi bi-people-fill"></i>Users</a>
        <a class="<?= $current === 'feedback.php' ? 'active' : '' ?>" href="feedback.php"><i class="bi bi-chat-square-heart-fill"></i>Feedback</a>
        <a class="<?= $current === 'messages.php' ? 'active' : '' ?>" href="messages.php"><i class="bi bi-send-fill"></i>Messages</a>
    </nav>
    <div class="admin-side-bottom">
        <a href="../index.php" target="_blank"><i class="bi bi-box-arrow-up-right"></i>View Website</a>
        <a href="../logout.php"><i class="bi bi-box-arrow-left"></i>Logout</a>
    </div>
</aside>

<div class="admin-main">
<header class="admin-topbar">
    <button class="sidebar-toggle" onclick="document.getElementById('adminSidebar').classList.toggle('open')"><i class="bi bi-list"></i></button>
    <div>
        <div class="topbar-title"><?= htmlspecialchars($pageTitle) ?></div>
        <div class="topbar-subtitle">MechPoint administration</div>
    </div>
    <div class="admin-profile">
        <div class="admin-avatar"><?= strtoupper(substr($_SESSION['full_name'] ?? 'A', 0, 1)) ?></div>
        <div class="d-none d-md-block">
            <strong><?= htmlspecialchars($_SESSION['full_name'] ?? 'Administrator') ?></strong>
            <small>Administrator</small>
        </div>
    </div>
</header>
<main class="admin-content">
