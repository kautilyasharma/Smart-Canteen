<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
if ($_SESSION['user']['role'] !== 'student') redirect('../admin/dashboard.php');
$cart=$_SESSION['cart']??[];
if (!$cart) { set_flash('error','Your cart is empty.'); redirect('menu.php'); }
$ids=array_map('intval',array_keys($cart)); $result=$conn->query('SELECT id,name,price,availability FROM food_items WHERE id IN ('.implode(',',$ids).')');
$items=[]; $total=0.0;
while($item=$result->fetch_assoc()) if ((int)$item['availability']) { $item['quantity']=$cart[$item['id']]; $item['subtotal']=(float)$item['price']*$item['quantity']; $total+=$item['subtotal']; $items[]=$item; }
if (!$items) { unset($_SESSION['cart']); set_flash('error','Your cart items are no longer available.'); redirect('menu.php'); }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $pickup=str_replace('T',' ',$_POST['pickup_time']??'');
    $timestamp=strtotime($pickup);
    if (!$timestamp || $timestamp < time()+300 || $timestamp > time()+86400) $error='Choose a pickup time at least 5 minutes from now and within 24 hours.';
    else {
        try {
            $conn->begin_transaction();
            $userId=(int)$_SESSION['user']['id']; $pickupSql=date('Y-m-d H:i:s',$timestamp);
            $stmt=$conn->prepare("INSERT INTO orders (user_id,total_amount,pickup_time,status,payment_method) VALUES (?,?,?,'pending','cash_on_pickup')");
            $stmt->bind_param('ids',$userId,$total,$pickupSql); $stmt->execute(); $orderId=$conn->insert_id;
            $line=$conn->prepare('INSERT INTO order_items (order_id,food_item_id,quantity,price,subtotal) VALUES (?,?,?,?,?)');
            foreach($items as $item) { $fid=(int)$item['id']; $qty=(int)$item['quantity']; $price=(float)$item['price']; $sub=(float)$item['subtotal']; $line->bind_param('iiidd',$orderId,$fid,$qty,$price,$sub); $line->execute(); }
            $pay=$conn->prepare("INSERT INTO payments (order_id,amount,payment_method,payment_status) VALUES (?,?,'cash_on_pickup','pending')");
            $pay->bind_param('id',$orderId,$total); $pay->execute();
            $conn->commit(); unset($_SESSION['cart']); set_flash('success','Order placed! Your order number is #'.$orderId.'.'); redirect('my-orders.php');
        } catch(Throwable $ex) { $conn->rollback(); $error='We could not place your order. Please try again.'; }
    }
}
$page_title='Checkout'; $home_prefix='../'; $asset_prefix='../';
require __DIR__ . '/../includes/header.php';
?>
<div class="form-card wide"><p class="eyebrow">ALMOST THERE</p><h1>Checkout</h1>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<div class="order-total"><span>Order total</span><strong><?= money($total) ?></strong></div>
<form method="post" class="form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Pickup date and time<input type="datetime-local" name="pickup_time" min="<?= e(date('Y-m-d\TH:i',time()+300)) ?>" max="<?= e(date('Y-m-d\TH:i',time()+86400)) ?>" required></label>
<label>Payment method<input value="Cash on pickup" disabled></label>
<button class="btn primary full" type="submit">Place order · <?= money($total) ?></button></form>
<p class="muted">Payment is collected at the canteen counter when you pick up your order.</p></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
