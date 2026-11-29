<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (!empty($_SESSION['user'])) redirect(($_SESSION['user']['role'] === 'admin') ? 'admin/dashboard.php' : 'student/menu.php');

$errors = [];
$name = $email = $phone = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || mb_strlen($name) > 100) $errors[] = 'Enter a name (up to 100 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 8) $errors[] = 'Password must contain at least 8 characters.';

    if (!$errors) {
        $stmt = $conn->prepare('INSERT INTO users (name,email,phone,password,role) VALUES (?,?,?,?, "student")');
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt->bind_param('ssss', $name, $email, $phone, $hash);
        try {
            $stmt->execute();
            set_flash('success', 'Account created. You can now log in.');
            redirect('login.php');
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() === 1062) $errors[] = 'That email is already registered.';
            else $errors[] = 'Registration could not be completed. Please try again.';
        }
    }
}
$page_title = 'Register'; $home_prefix = ''; $asset_prefix = '';
require __DIR__ . '/includes/header.php';
?>
<div class="form-card">
    <p class="eyebrow">GET STARTED</p><h1>Create student account</h1>
    <?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
    <form method="post" class="form">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Full name<input name="name" value="<?= e($name) ?>" maxlength="100" required></label>
        <label>Email address<input type="email" name="email" value="<?= e($email) ?>" required></label>
        <label>Phone number <span class="muted">(optional)</span><input name="phone" value="<?= e($phone) ?>" maxlength="15"></label>
        <label>Password<input type="password" name="password" minlength="8" required></label>
        <button class="btn primary full" type="submit">Create account</button>
    </form>
    <p class="muted center">Already registered? <a href="login.php">Log in</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
