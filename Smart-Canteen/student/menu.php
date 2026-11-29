<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
if ($_SESSION['user']['role'] !== 'student') redirect('../admin/dashboard.php');
$category = trim($_GET['category'] ?? '');
if ($category !== '') {
    $stmt = $conn->prepare('SELECT * FROM food_items WHERE availability=1 AND category=? ORDER BY name');
    $stmt->bind_param('s', $category); $stmt->execute(); $items = $stmt->get_result();
} else {
    $items = $conn->query('SELECT * FROM food_items WHERE availability=1 ORDER BY category,name');
}
$categories = $conn->query('SELECT DISTINCT category FROM food_items WHERE availability=1 AND category IS NOT NULL ORDER BY category');
$page_title='Food menu'; $home_prefix='../'; $asset_prefix='../';
require __DIR__ . '/../includes/header.php';
?>
<div class="section-heading"><div><p class="eyebrow">MADE FRESH FOR YOU</p><h1>Today's menu</h1><p class="muted">Choose your favourites and add them to your cart.</p></div><a class="btn primary" href="cart.php">View cart (<?= cart_count() ?>)</a></div>
<div class="chips"><a class="chip <?= $category===''?'active':'' ?>" href="menu.php">All</a><?php while($cat=$categories->fetch_assoc()): ?><a class="chip <?= $category===$cat['category']?'active':'' ?>" href="menu.php?category=<?= urlencode($cat['category']) ?>"><?= e($cat['category']) ?></a><?php endwhile; ?></div>
<div class="food-grid">
<?php if ($items->num_rows): while($item=$items->fetch_assoc()): ?>
<article class="food-card">
    <div class="food-image"><?php if (!empty($item['image'])): ?><img src="../<?= e($item['image']) ?>" alt="<?= e($item['name']) ?>"><?php else: ?><span>🍴</span><?php endif; ?></div>
    <div class="food-info"><span class="tag"><?= e($item['category'] ?? 'Food') ?></span><h3><?= e($item['name']) ?></h3><p><?= e($item['description'] ?? '') ?></p>
    <div class="food-bottom"><strong><?= money($item['price']) ?></strong><form method="post" action="cart.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="food_id" value="<?= (int)$item['id'] ?>"><button class="btn small primary" name="add" value="1">Add to cart</button></form></div></div>
</article>
<?php endwhile; else: ?><div class="empty-state">No food items are available yet. Please check back later.</div><?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
