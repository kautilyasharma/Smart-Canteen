<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$stats=[];
$stats['orders']=(int)$conn->query('SELECT COUNT(*) n FROM orders')->fetch_assoc()['n'];
$stats['pending']=(int)$conn->query("SELECT COUNT(*) n FROM orders WHERE status IN ('pending','confirmed','preparing')")->fetch_assoc()['n'];
$stats['students']=(int)$conn->query("SELECT COUNT(*) n FROM users WHERE role='student'")->fetch_assoc()['n'];
$stats['sales']=(float)$conn->query("SELECT COALESCE(SUM(total_amount),0) n FROM orders WHERE status='completed'")->fetch_assoc()['n'];
$page_title='Admin dashboard'; $home_prefix='../'; $asset_prefix='../';
require __DIR__ . '/../includes/header.php';
?>
<p class="eyebrow">CANTEEN CONTROL CENTER</p><h1>Admin dashboard</h1><p class="muted">Manage today's menu and keep orders moving.</p>
<div class="stats-grid">
<div class="stat-card"><span>Total orders</span><strong><?= $stats['orders'] ?></strong></div>
<div class="stat-card"><span>Active orders</span><strong><?= $stats['pending'] ?></strong></div>
<div class="stat-card"><span>Students</span><strong><?= $stats['students'] ?></strong></div>
<div class="stat-card"><span>Completed sales</span><strong><?= money($stats['sales']) ?></strong></div>
</div>
<div class="feature-grid admin-links"><a class="feature-card" href="manage-food.php"><div class="feature-icon">🍱</div><h3>Manage food</h3><p>Add, edit and update menu availability.</p></a><a class="feature-card" href="manage-orders.php"><div class="feature-icon">🧾</div><h3>Manage orders</h3><p>Review orders and update their status.</p></a></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
