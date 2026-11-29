
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();

$allowed = [
    'pending',
    'confirmed',
    'preparing',
    'ready',
    'completed',
    'cancelled'
];

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $id = (int)($_POST['order_id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if (in_array($status, $allowed, true)) {
        $stmt = $conn->prepare(
            'UPDATE orders SET status=? WHERE id=?'
        );
        $stmt->bind_param('si', $status, $id);
        $stmt->execute();

        if ($status === 'completed') {
            $p = $conn->prepare(
                "UPDATE payments
                 SET payment_status='paid'
                 WHERE order_id=?"
            );
            $p->bind_param('i', $id);
            $p->execute();
        }

        set_flash('success', 'Order status updated.');
    }

    redirect('manage-orders.php');
}

// Fetch orders and their items
$sql = "
    SELECT
        o.id,
        o.user_id,
        o.total_amount,
        o.pickup_time,
        o.status,
        o.payment_method,
        o.created_at,
        u.name,
        u.email,
        (
            SELECT GROUP_CONCAT(
                CONCAT(oi.quantity, ' × ', f.name)
                SEPARATOR ', '
            )
            FROM order_items oi
            LEFT JOIN food_items f
                ON f.id = oi.food_item_id
            WHERE oi.order_id = o.id
        ) AS item_list
    FROM orders o
    JOIN users u ON u.id = o.user_id
    ORDER BY o.created_at DESC
";

$orders = $conn->query($sql);

$page_title = 'Manage orders';
$home_prefix = '../';
$asset_prefix = '../';

require __DIR__ . '/../includes/header.php';
?>

<div class="section-heading">
    <div>
        <p class="eyebrow">ORDER OPERATIONS</p>
        <h1>Manage orders</h1>
    </div>
    <a class="btn secondary" href="dashboard.php">Dashboard</a>
</div>

<div class="panel">
    <table class="data-table">
        <thead>
            <tr>
                <th>Order</th>
                <th>Student</th>
                <th>Items</th>
                <th>Total</th>
                <th>Pickup</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!$orders->num_rows): ?>
                <tr>
                    <td colspan="6">No orders yet.</td>
                </tr>
            <?php endif; ?>

            <?php while ($order = $orders->fetch_assoc()): ?>
                <tr>
                    <td>
                        #<?= (int)$order['id'] ?><br>
                        <span class="muted">
                            <?= e($order['created_at']) ?>
                        </span>
                    </td>

                    <td>
                        <?= e($order['name']) ?><br>
                        <span class="muted">
                            <?= e($order['email']) ?>
                        </span>
                    </td>

                    <td>
                        <?= e($order['item_list'] ?? '') ?>
                    </td>

                    <td>
                        <?= money($order['total_amount']) ?>
                    </td>

                    <td>
                        <?= e($order['pickup_time'] ?? '') ?>
                    </td>

                    <td>
                        <form method="post" class="inline-form">
                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= e(csrf_token()) ?>"
                            >

                            <input
                                type="hidden"
                                name="order_id"
                                value="<?= (int)$order['id'] ?>"
                            >

                            <select name="status">
                                <?php foreach ($allowed as $status): ?>
                                    <option
                                        value="<?= $status ?>"
                                        <?= $order['status'] === $status ? 'selected' : '' ?>
                                    >
                                        <?= ucfirst($status) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button class="btn small primary">
                                Save
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
