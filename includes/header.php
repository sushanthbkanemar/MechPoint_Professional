<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$pageTitle = $pageTitle ?? 'MechPoint Garage';
$isNested = str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/admin/')
          || str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/shop/')
          || str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/user/')
          || str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/customer/');
$assetPrefix = $isNested ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?> | MechPoint Garage</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="<?= $assetPrefix ?>assets/css/style.css">
<link rel="stylesheet" href="<?= $assetPrefix ?>assets/css/auth.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top mp-navbar">
<div class="container">
<a class="navbar-brand fw-bold" href="<?= $assetPrefix ?>index.php"><span class="brand-mark"><i class="bi bi-tools"></i></span>MECH<span>POINT</span></a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="mainNav">
<ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
<li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?>index.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?>about.php">About</a></li>
<li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?>services.php">Services</a></li>
<li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?>contact.php">Contact</a></li>
<?php if (!isset($_SESSION['user_id'])): ?>
<li class="nav-item"><a class="btn btn-danger mp-btn ms-lg-2" href="<?= $assetPrefix ?>customer/login.php">Login <i class="bi bi-arrow-right"></i></a></li>
<?php else: ?>
<li class="nav-item"><a class="btn btn-danger mp-btn ms-lg-2" href="<?= $assetPrefix ?>logout.php">Logout</a></li>
<?php endif; ?>
</ul></div></div></nav>
<main>