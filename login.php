<?php
// login.php - Visitor login using sessions and password_verify()
$page_title = 'Log in';
$active = 'login';
require_once 'includes/db.php';

// Where to go after login. Only simple page names are allowed (stops "open redirect" tricks).
$next = $_GET['redirect'] ?? $_POST['redirect'] ?? '';
if (!preg_match('/^[a-z0-9\-]+\.php(\?[a-z0-9=&_\-]*)?$/i', $next)) {
    $next = 'index.php';
}

if (user_logged_in()) {
    redirect($next);
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Your session expired. Please try again.';
    }
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$errors) {
        $stmt = $conn->prepare('SELECT id, name, password FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        // Same message for "no such email" and "wrong password", so attackers learn nothing
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true); // new session id after login
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_name'] = $user['name'];
            flash('success', 'Welcome back, ' . $user['name'] . '.');
            redirect($next);
        }
        $errors[] = 'Incorrect email or password.';
    }
}

include 'includes/header.php';
?>
<section class="auth-wrap">
    <div class="auth-card">
        <h1>Log in</h1>
        <p class="auth-sub">Log in to book a car and see your bookings.</p>
        <?php show_errors($errors); ?>
        <form method="post" action="login.php" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="redirect" value="<?= e($next) ?>">
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </div>
            <button class="btn btn-block" type="submit">Log in</button>
        </form>
        <p class="auth-switch">New here? <a href="register.php">Create an account</a></p>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
