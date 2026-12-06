<?php
// admin/login.php - Admin login (sessions + password_verify)
require_once '../includes/db.php';

if (isset($_SESSION['admin'])) {
    redirect('dashboard.php');
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!csrf_valid()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $stmt = $conn->prepare('SELECT id, username, password FROM admins WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin'] = (int)$admin['id'];      // this is what auth.php checks
            $_SESSION['admin_name'] = $admin['username'];
            redirect('dashboard.php');
        }
        $error = 'Incorrect username or password.';
    }
}

$page_title = 'Admin Login';
$hide_sidebar = true;
include 'includes/admin_header.php';
?>
<section class="auth-wrap">
    <div class="auth-card">
        <a class="logo" href="../index.php"><?= icon('car', 26) ?><span><?= SITE_NAME ?></span></a>
        <h1>Admin login</h1>
        <p class="auth-sub">Staff only. Log in to manage cars, bookings and messages.</p>
        <?php show_flash(); ?>
        <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="login.php" novalidate>
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= e($username) ?>" autocomplete="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </div>
            <button class="btn btn-block" type="submit">Log in</button>
        </form>
        <p class="auth-switch"><a href="../index.php">Back to website</a></p>
    </div>
</section>
<?php include 'includes/admin_footer.php'; ?>
