<?php
// contact.php - Contact form. The visitor's message is saved in the "messages" table.
$page_title = 'Contact Us';
$active = 'contact';
require_once 'includes/db.php';

$errors = [];
$old = ['name' => '', 'email' => '', 'message' => ''];

// Pre-fill the name and email for logged-in visitors
if (user_logged_in() && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $u = $conn->prepare('SELECT name, email FROM users WHERE id = ?');
    $u->bind_param('i', $_SESSION['user_id']);
    $u->execute();
    if ($row = $u->get_result()->fetch_assoc()) {
        $old['name'] = $row['name'];
        $old['email'] = $row['email'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Your session expired. Please try again.';
    }
    foreach ($old as $key => $unused) {
        $old[$key] = trim($_POST[$key] ?? '');
    }

    // PHP validation (the browser also checks with required / type="email", but PHP must check again)
    if (mb_strlen($old['name']) < 2 || mb_strlen($old['name']) > 80) {
        $errors[] = 'Please enter your name (2 to 80 characters).';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 120) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (mb_strlen($old['message']) < 10 || mb_strlen($old['message']) > 1500) {
        $errors[] = 'Your message must be between 10 and 1500 characters.';
    }

    if (!$errors) {
        $stmt = $conn->prepare('INSERT INTO messages (name, email, message) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $old['name'], $old['email'], $old['message']);
        $stmt->execute();
        flash('success', 'Thank you, ' . $old['name'] . '. Your message has been sent and we will reply by email.');
        redirect('contact.php'); // redirect so a refresh does not send the form twice
    }
}

include 'includes/header.php';
?>
<section class="page-banner">
    <div class="container">
        <h1>Contact us</h1>
        <p>Questions about a car, a wedding booking or a long trip? Write to us.</p>
    </div>
</section>

<section class="container section contact-grid">
    <div class="panel">
        <h2>Send a message</h2>
        <?php show_errors($errors); ?>
        <form method="post" action="contact.php" novalidate>
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="name">Your name</label>
                <input type="text" id="name" name="name" value="<?= e($old['name']) ?>" maxlength="80" required>
            </div>
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" maxlength="120" required>
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="6" maxlength="1500" required><?= e($old['message']) ?></textarea>
            </div>
            <button class="btn" type="submit">Send message</button>
        </form>
    </div>

    <aside class="panel contact-info">
        <h2>Visit or call</h2>
        <ul class="contact-list">
            <li><?= icon('pin', 20) ?><div><strong>Office</strong><span>24-B Main Boulevard, Gulberg III, Lahore</span></div></li>
            <li><?= icon('phone', 20) ?><div><strong>Phone</strong><span>+92 300 1234567</span></div></li>
            <li><?= icon('mail', 20) ?><div><strong>Email</strong><span>hello@Velora Mobility.example</span></div></li>
            <li><?= icon('clock', 20) ?><div><strong>Hours</strong><span>Every day, 8 am to 10 pm</span></div></li>
        </ul>
    </aside>
</section>
<?php include 'includes/footer.php'; ?>
