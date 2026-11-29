<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Home';
$home_prefix = '';
$asset_prefix = '';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div>
        <p class="eyebrow">COLLEGE FOOD, MADE SIMPLE</p>
        <h1>Skip the queue.<br><span>Order ahead.</span></h1>
        <p class="hero-copy">Browse the canteen menu, place your order and collect it at your chosen pickup time.</p>
        <div class="actions">
            <a class="btn primary" href="student/menu.php">Explore menu</a>
            <?php if (empty($_SESSION['user'])): ?><a class="btn secondary" href="register.php">Create account</a><?php endif; ?>
        </div>
    </div>
    <div class="hero-art"><div class="food-emoji">🥪</div><div class="food-caption">Fresh · Fast · Convenient</div></div>
</section>
<section class="section">
    <div class="section-heading"><div><p class="eyebrow">HOW IT WORKS</p><h2>Three easy steps</h2></div></div>
    <div class="feature-grid">
        <article class="feature-card"><div class="feature-icon">📋</div><h3>Choose your food</h3><p>Explore available meals, snacks and drinks.</p></article>
        <article class="feature-card"><div class="feature-icon">🛒</div><h3>Place an order</h3><p>Add items to your cart and select a pickup time.</p></article>
        <article class="feature-card"><div class="feature-icon">⏱️</div><h3>Collect your order</h3><p>Track the order status and pay at pickup.</p></article>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
