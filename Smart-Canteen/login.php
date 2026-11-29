<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
if (!empty($_SESSION['user'])) redirect($_SESSION['user']['role'] === 'admin' ? 'admin/dashboard.php' : 'student/menu.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare('SELECT id,name,email,password,role FROM users WHERE email=? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        unset($user['password']);
        $_SESSION['user'] = $user;
        redirect($user['role'] === 'admin' ? 'admin/dashboard.php' : 'student/menu.php');
    }
    $error = 'Incorrect email or password.';
}
$page_title = 'Login'; $home_prefix = ''; $asset_prefix = '';
require __DIR__ . '/includes/header.php';
?>
<div class="form-card">
    <p class="eyebrow">WELCOME BACK</p><h1>Log in</h1>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Email address<input type="email" name="email" required></label>
        <label>Password<input type="password" name="password" required></label>
        <button class="btn primary full" type="submit">Log in</button>
    </form>
    <p class="muted center">New student? <a href="register.php">Create an account</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
