<?php
require_once __DIR__ . '/functions.php';
$page_title = $page_title ?? 'Smart Canteen';
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> | Smart Canteen</title>
    <link rel="stylesheet" href="<?= e($asset_prefix ?? '') ?>assets/css/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= e($home_prefix ?? '') ?>index.php">🍽 Smart Canteen</a>
    <nav>
        <a href="<?= e($home_prefix ?? '') ?>index.php">Home</a>
        <?php if ($user): ?>
            <?php if ($user['role'] === 'admin'): ?>
                <a href="<?= e($home_prefix ?? '') ?>admin/dashboard.php">Admin</a>
            <?php else: ?>
                <a href="<?= e($home_prefix ?? '') ?>student/menu.php">Menu</a>
                <a href="<?= e($home_prefix ?? '') ?>student/cart.php">Cart (<?= cart_count() ?>)</a>
                <a href="<?= e($home_prefix ?? '') ?>student/my-orders.php">My orders</a>
            <?php endif; ?>
            <span class="nav-user"><?= e($user['name']) ?></span>
            <a class="nav-button" href="<?= e($home_prefix ?? '') ?>logout.php">Logout</a>
        <?php else: ?>
            <a href="<?= e($home_prefix ?? '') ?>login.php">Login</a>
            <a class="nav-button" href="<?= e($home_prefix ?? '') ?>register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
<?php if ($flash = get_flash()): ?>
    <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>
