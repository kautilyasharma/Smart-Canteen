<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $action=$_POST['action']??'';
    if ($action==='add') {
        $name=trim($_POST['name']??''); $category=trim($_POST['category']??''); $description=trim($_POST['description']??''); $price=(float)($_POST['price']??0);
        if ($name==='' || $price<=0) $error='Enter a food name and a price greater than zero.';
        else { $stmt=$conn->prepare('INSERT INTO food_items (name,category,description,price) VALUES (?,?,?,?)'); $stmt->bind_param('sssd',$name,$category,$description,$price); $stmt->execute(); set_flash('success','Food item added.'); redirect('manage-food.php'); }
    } elseif ($action==='toggle') {
        $id=(int)$_POST['id']; $stmt=$conn->prepare('UPDATE food_items SET availability=1-availability WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute(); set_flash('success','Availability updated.'); redirect('manage-food.php');
    }
}
$items=$conn->query('SELECT * FROM food_items ORDER BY created_at DESC');
$page_title='Manage food'; $home_prefix='../'; $asset_prefix='../';
require __DIR__ . '/../includes/header.php';
?>
<div class="section-heading"><div><p class="eyebrow">MENU MANAGEMENT</p><h1>Manage food</h1></div><a class="btn secondary" href="dashboard.php">Dashboard</a></div>
<div class="panel"><h2>Add a food item</h2><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form form-grid"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="add">
<label>Food name<input name="name" required maxlength="100"></label><label>Category<input name="category" placeholder="Snacks, Meals, Drinks"></label><label>Price (₹)<input name="price" type="number" min="0.01" step="0.01" required></label><label>Description<input name="description" maxlength="500"></label><button class="btn primary" type="submit">Add food</button></form></div>
<div class="panel"><h2>Current menu</h2><table class="data-table"><thead><tr><th>Food</th><th>Category</th><th>Price</th><th>Availability</th><th>Action</th></tr></thead><tbody>
<?php while($item=$items->fetch_assoc()): ?><tr><td><?= e($item['name']) ?></td><td><?= e($item['category']) ?></td><td><?= money($item['price']) ?></td><td><?= $item['availability']?'Available':'Unavailable' ?></td><td><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><button class="text-button">Toggle</button></form></td></tr><?php endwhile; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
