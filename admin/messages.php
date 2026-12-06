<?php
// admin/messages.php - Messages sent from the contact form
require_once 'includes/auth.php';
require_once '../includes/db.php';
$page_title = 'Messages';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (csrf_valid()) {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare('DELETE FROM messages WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        flash('success', 'Message deleted.');
    } else {
        flash('error', 'Your session expired. Please try again.');
    }
    redirect('messages.php');
}

$messages = $conn->query('SELECT * FROM messages ORDER BY created_at DESC')->fetch_all(MYSQLI_ASSOC);

include 'includes/admin_header.php';
?>
<p class="muted toolbar"><?= count($messages) ?> messages</p>
<?php foreach ($messages as $m): ?>
    <article class="panel message">
        <header>
            <div>
                <strong><?= e($m['name']) ?></strong>
                <a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a>
            </div>
            <span class="muted"><?= e(date('d M Y, g:i a', strtotime($m['created_at']))) ?></span>
        </header>
        <p><?= nl2br(e($m['message'])) ?></p>
        <form method="post" action="messages.php" onsubmit="return confirm('Delete this message?');">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
        </form>
    </article>
<?php endforeach; ?>
<?php if (!$messages): ?><div class="empty"><h3>No messages yet</h3><p>Messages from the contact form will appear here.</p></div><?php endif; ?>
<?php include 'includes/admin_footer.php'; ?>
