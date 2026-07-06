<?php
require_once 'config/database.php';

$errors = [];
$success = '';

// Handle add category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = trim($_POST['category_name'] ?? '');
    if ($name === '') {
        $errors[] = 'Category name is required.';
    } else {
        $stmt = $conn->prepare('INSERT INTO categories (category_name) VALUES (?)');
        if ($stmt) {
            $stmt->bind_param('s', $name);
            if ($stmt->execute()) {
                $success = 'Category added.';
            } else {
                $errors[] = 'Unable to add category. It may already exist.';
            }
            $stmt->close();
        } else {
            $errors[] = 'Database error.';
        }
    }
}

// Handle delete category (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = $_POST['id'] ?? '';
    if (!ctype_digit($id)) {
        $errors[] = 'Invalid category id.';
    } else {
        $id = (int) $id;
        // Don't allow deleting a category that still has books
        $check = $conn->prepare('SELECT COUNT(*) AS total FROM books WHERE category = (SELECT category_name FROM categories WHERE id = ?)');
        if ($check) {
            $check->bind_param('i', $id);
            $check->execute();
            $res = $check->get_result();
            $count = $res->fetch_assoc()['total'] ?? 0;
            $check->close();

            if ($count > 0) {
                $errors[] = 'Cannot delete category with existing books.';
            } else {
                $del = $conn->prepare('DELETE FROM categories WHERE id = ?');
                if ($del) {
                    $del->bind_param('i', $id);
                    if ($del->execute()) {
                        $success = 'Category deleted.';
                    } else {
                        $errors[] = 'Unable to delete category.';
                    }
                    $del->close();
                }
            }
        }
    }
}

// Load categories
$categories = [];
$stmt = $conn->prepare('SELECT id, category_name FROM categories ORDER BY category_name');
if ($stmt) {
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $categories[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Manage Categories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">BookMS</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="add_book.php">Add Book</a></li>
                <li class="nav-item"><a class="nav-link" href="view_books.php">View Books</a></li>
                <li class="nav-item"><a class="nav-link active" href="categories.php">Categories</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="page-title">Categories</h2>
            <p class="subtitle">Manage book categories separately.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="add_book.php" class="btn btn-primary">Add Book</a>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $e) echo htmlspecialchars($e) . '<br>'; ?>
        </div>
    <?php endif; ?>

    <div class="card p-4 mb-4">
        <form method="post" class="row g-3">
            <input type="hidden" name="action" value="add">
            <div class="col-md-8">
                <input type="text" name="category_name" class="form-control" placeholder="New category name" required>
            </div>
            <div class="col-md-4 d-grid">
                <button class="btn btn-success">Add Category</button>
            </div>
        </form>
    </div>

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th class="table-fit">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $c): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($c['category_name']); ?></td>
                                <td class="table-fit">
                                    <form method="post" style="display:inline">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo (int)$c['id']; ?>">
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this category?');">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="2" class="text-center text-muted">No categories yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
