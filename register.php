<?php
// register.php - Visitor registration. Passwords are saved only as hashes.
$page_title = 'Create Account';
$active = 'login';
require_once 'includes/db.php';

if (user_logged_in()) {
    redirect('index.php');
}

$errors = [];
$old = ['name' => '', 'email' => '', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Your session expired. Please try again.';
    }
    foreach ($old as $key => $unused) {
        $old[$key] = trim($_POST[$key] ?? '');
    }
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (mb_strlen($old['name']) < 2 || mb_strlen($old['name']) > 80) {
        $errors[] = 'Please enter your full name (2 to 80 characters).';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 120) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (!preg_match('/^[0-9+\-\s]{10,20}$/', $old['phone'])) {
        $errors[] = 'Please enter a valid phone number, for example 0300-1234567.';
    }
    if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errors[] = 'Your password must be at least 8 characters and contain letters and numbers.';
    }
    if ($password !== $confirm) {
        $errors[] = 'The two passwords do not match.';
    }

    // Is the email already registered?
    if (!$errors) {
        $check = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $check->bind_param('s', $old['email']);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $errors[] = 'An account with this email already exists. Try logging in.';
        }
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT); // never store the plain password
        $stmt = $conn->prepare('INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $old['name'], $old['email'], $old['phone'], $hash);
        try {
            $stmt->execute();
            flash('success', 'Your account is ready. Please log in.');
            redirect('login.php');
        } catch (mysqli_sql_exception $ex) {
            $errors[] = 'We could not create your account. Please try again.';
        }
    }
}

include 'includes/header.php';
?>
<section class="auth-wrap">
    <div class="auth-card">
        <h1>Create your account</h1>
        <p class="auth-sub">You need an account to book a car and follow your bookings.</p>
        <?php show_errors($errors); ?>
        <form method="post" action="register.php" novalidate>
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="name">Full name</label>
                <input type="text" id="name" name="name" value="<?= e($old['name']) ?>" maxlength="80" autocomplete="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" maxlength="120" autocomplete="email" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone number</label>
                <input type="tel" id="phone" name="phone" value="<?= e($old['phone']) ?>" maxlength="20" placeholder="0300-1234567" autocomplete="tel" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" minlength="8" autocomplete="new-password" required>
                <small class="hint">At least 8 characters, with letters and numbers.</small>
            </div>
            <div class="form-group">
                <label for="confirm">Confirm password</label>
                <input type="password" id="confirm" name="confirm" minlength="8" autocomplete="new-password" required>
            </div>
            <button class="btn btn-block" type="submit">Create account</button>
        </form>
        <p class="auth-switch">Already registered? <a href="login.php">Log in</a></p>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
