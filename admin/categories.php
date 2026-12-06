<?php
// admin/categories.php - Full CRUD for categories on one page: add, view, edit, delete
require_once 'includes/auth.php';
require_once '../includes/db.php';
$page_title = 'Categories';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        flash('error', 'Your session expired. Please try again.');
        redirect('categories.php');
    }
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');

    if ($action === 'add' || $action === 'update') {
        if (mb_strlen($name) < 2 || mb_strlen($name) > 60) {
            flash('error', 'Category name must be 2 to 60 characters.');
            redirect($action === 'update' ? 'categories.php?edit=' . $id : 'categories.php');
        }
        if (mb_strlen($desc) > 255) {
            flash('error', 'The description can be up to 255 characters.');
            redirect($action === 'update' ? 'categories.php?edit=' . $id : 'categories.php');
        }
        try {
            if ($action === 'add') {
                $stmt = $conn->prepare('INSERT INTO categories (name, description) VALUES (?, ?)');
                $stmt->bind_param('ss', $name, $desc);
                $stmt->execute();
                flash('success', 'Category "' . $name . '" was added.');
            } else {
                $stmt = $conn->prepare('UPDATE categories SET name = ?, description = ? WHERE id = ?');
                $stmt->bind_param('ssi', $name, $desc, $id);
                $stmt->execute();
                flash('success', 'Category "' . $name . '" was updated.');
            }
        } catch (mysqli_sql_exception $ex) {
            flash('error', 'A category with this name already exists.'); // name is UNIQUE
        }
    } elseif ($action === 'delete') {
        $check = $conn->prepare('SELECT COUNT(*) FROM cars WHERE category_id = ?');
        $check->bind_param('i', $id);
        $check->execute();
        if ((int)$check->get_result()->fetch_row()[0] > 0) {
            flash('error', 'This category still has cars. Move or delete those cars first.');
        } else {
            $stmt = $conn->prepare('DELETE FROM categories WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            flash('success', 'Category deleted.');
        }
    }
    redirect('categories.php');
}

// Are we editing one category? (categories.php?edit=3)
$edit = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    $stmt = $conn->prepare('SELECT * FROM categories WHERE id = ?');
    $stmt->bind_param('i', $eid);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

$cats = $conn->query(
    'SELECT cat.*, COUNT(c.id) AS total FROM categories cat LEFT JOIN cars c ON c.category_id = cat.id GROUP BY cat.id ORDER BY cat.name'
)->fetch_all(MYSQLI_ASSOC);

include 'includes/admin_header.php';
?>
<div class="split">
    <form method="post" action="categories.php" class="panel admin-form">
        <h2><?= $edit ? 'Edit category' : 'Add category' ?></h2>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= $edit ? 'update' : 'add' ?>">
        <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" maxlength="60" value="<?= e($edit['name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Short description</label>
            <textarea id="description" name="description" rows="3" maxlength="255"><?= e($edit['description'] ?? '') ?></textarea>
        </div>
        <div class="form-actions">
            <button class="btn" type="submit"><?= $edit ? 'Save changes' : 'Add category' ?></button>
            <?php if ($edit): ?><a class="btn btn-outline" href="categories.php">Cancel</a><?php endif; ?>
        </div>
    </form>

    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Cars</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($cats as $c): ?>
                <tr>
                    <td><strong><?= e($c['name']) ?></strong><br><span class="muted"><?= e($c['description']) ?></span></td>
                    <td><?= (int)$c['total'] ?></td>
                    <td class="actions">
                        <a class="btn btn-sm btn-outline" href="categories.php?edit=<?= (int)$c['id'] ?>">Edit</a>
                        <form method="post" action="categories.php" onsubmit="return confirm('Delete this category?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin_footer.php'; ?>
