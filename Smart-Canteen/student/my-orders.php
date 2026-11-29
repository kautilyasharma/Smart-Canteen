<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
if ($_SESSION['user']['role'] !== 'student') redirect('../admin/dashboard.php');
$userId=(int)$_SESSION['user']['id'];
$stmt=$conn->prepare('SELECT o.*, GROUP_CONCAT(CONCAT(oi.quantity," × ",f.name) ORDER BY f.name SEPARATOR ", ") AS item_list FROM orders o LEFT JOIN order_items oi ON oi.order_id=o.id LEFT JOIN food_items f ON f.id=oi.food_item_id WHERE o.user_id=? GROUP BY o.id ORDER BY o.created_at DESC');
$stmt->bind_param('i',$userId); $stmt->execute(); $orders=$stmt->get_result();
$page_title='My orders'; $home_prefix='../'; $asset_prefix='../';
require __DIR__ . '/../includes/header.php';
?>
<div class="section-heading"><div><p class="eyebrow">YOUR ORDER HISTORY</p><h1>My orders</h1></div><a class="btn primary" href="menu.php">Order food</a></div>
<div class="stack">
<?php if(!$orders->num_rows): ?><div class="empty-state">You haven't placed an order yet.</div><?php endif; ?>
<?php while($order=$orders->fetch_assoc()): ?><article class="panel order-card"><div><span class="muted">Order #<?= (int)$order['id'] ?></span><h3><?= e($order['item_list'] ?? 'Order') ?></h3><p class="muted">Pickup: <?= e($order['pickup_time'] ?? 'Not specified') ?></p></div><div class="order-right"><strong><?= money($order['total_amount']) ?></strong><span class="status <?= e($order['status']) ?>"><?= e(ucfirst($order['status'])) ?></span></div></article><?php endwhile; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
