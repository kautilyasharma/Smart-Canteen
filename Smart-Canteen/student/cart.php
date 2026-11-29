<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
if ($_SESSION['user']['role'] !== 'student') redirect('../admin/dashboard.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (isset($_POST['add'])) {
        $id=(int)($_POST['food_id']??0);
        $stmt=$conn->prepare('SELECT id FROM food_items WHERE id=? AND availability=1');
        $stmt->bind_param('i',$id); $stmt->execute();
        if ($stmt->get_result()->num_rows) $_SESSION['cart'][$id]=min(20,($_SESSION['cart'][$id]??0)+1);
        set_flash('success','Item added to cart.');
        redirect('cart.php');
    }
    if (isset($_POST['update'])) {
        foreach (($_POST['quantity']??[]) as $id=>$qty) {
            $id=(int)$id; $qty=(int)$qty;
            if ($qty<=0) unset($_SESSION['cart'][$id]);
            else $_SESSION['cart'][$id]=min(20,$qty);
        }
        set_flash('success','Cart updated.');
        redirect('cart.php');
    }
    if (isset($_POST['remove'])) {
        $id=(int)$_POST['remove']; unset($_SESSION['cart'][$id]); redirect('cart.php');
    }
}
$cart=$_SESSION['cart']??[]; $rows=[]; $total=0.0;
if ($cart) {
    $ids=array_map('intval',array_keys($cart)); $idList=implode(',',$ids);
    $result=$conn->query("SELECT id,name,price,availability FROM food_items WHERE id IN ($idList)");
    while($row=$result->fetch_assoc()) {
        if (!(int)$row['availability']) continue;
        $row['quantity']=$cart[$row['id']]; $row['subtotal']=(float)$row['price']*$row['quantity'];
        $total += $row['subtotal']; $rows[]=$row;
    }
}
$page_title='Your cart'; $home_prefix='../'; $asset_prefix='../';
require __DIR__ . '/../includes/header.php';
?>
<div class="section-heading"><div><p class="eyebrow">READY WHEN YOU ARE</p><h1>Your cart</h1></div><a href="menu.php" class="btn secondary">Continue shopping</a></div>
<?php if (!$rows): ?><div class="empty-state"><div class="feature-icon">🛒</div><h2>Your cart is empty</h2><p class="muted">Add something tasty from the menu.</p><a class="btn primary" href="menu.php">Browse menu</a></div>
<?php else: ?>
<form method="post" class="panel"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<table class="data-table"><thead><tr><th>Item</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr></thead><tbody>
<?php foreach($rows as $row): ?><tr><td><?= e($row['name']) ?></td><td><?= money($row['price']) ?></td><td><input class="qty" type="number" min="0" max="20" name="quantity[<?= (int)$row['id'] ?>]" value="<?= (int)$row['quantity'] ?>"></td><td><?= money($row['subtotal']) ?></td><td><button class="text-button" name="remove" value="<?= (int)$row['id'] ?>">Remove</button></td></tr><?php endforeach; ?>
</tbody></table><div class="cart-summary"><button class="btn secondary" name="update" value="1">Update cart</button><div><strong>Total: <?= money($total) ?></strong><a class="btn primary" href="checkout.php">Proceed to checkout</a></div></div></form>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
