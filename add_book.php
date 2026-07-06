<?php
require_once 'config/database.php';

$successMessage = '';
$errorMessage = '';
if (isset($_GET['success']) && $_GET['success'] === '1') {
    $successMessage = 'Book added successfully.';
}
if (isset($_GET['error']) && $_GET['error'] === '1') {
    $errorMessage = 'Unable to save the book. Please check the values and try again.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm section-card">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <h2 class="page-title mb-1">Add New Book</h2>
                            <p class="subtitle mb-0">Create a new entry in your library catalog.</p>
                        </div>

                        <div class="mb-3">
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="history.back(); return false;">← Back</button>
                        </div>

                        <?php if ($successMessage): ?>
                            <div class="alert alert-success shadow-sm border-0 mt-4"><?php echo htmlspecialchars($successMessage); ?></div>
                        <?php endif; ?>
                        <?php if ($errorMessage): ?>
                            <div class="alert alert-danger shadow-sm border-0 mt-4"><?php echo htmlspecialchars($errorMessage); ?></div>
                        <?php endif; ?>

                        <?php
                        // Load categories to populate dropdown
                        $categories = [];
                        $catStmt = $conn->prepare('SELECT id, category_name FROM categories ORDER BY category_name');
                        if ($catStmt) {
                            $catStmt->execute();
                            $catRes = $catStmt->get_result();
                            while ($r = $catRes->fetch_assoc()) {
                                $categories[] = $r;
                            }
                            $catStmt->close();
                        }
                        ?>

                        <form action="save_book.php" method="post" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" class="form-control" id="title" name="title" required>
                                <div class="invalid-feedback">Please enter the book title.</div>
                            </div>

                            <div class="mb-3">
                                <label for="author" class="form-label">Author</label>
                                <input type="text" class="form-control" id="author" name="author" required>
                                <div class="invalid-feedback">Please enter the author name.</div>
                            </div>

                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <?php if (!empty($categories)): ?>
                                    <select name="category" id="category" class="form-select" required>
                                        <option value="">Select category</option>
                                        <?php foreach ($categories as $c): ?>
                                            <option value="<?php echo htmlspecialchars($c['category_name']); ?>"><?php echo htmlspecialchars($c['category_name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                <?php else: ?>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="category" name="category" placeholder="No categories yet - enter to create" required>
                                        <a href="categories.php" class="btn btn-outline-secondary">Manage</a>
                                    </div>
                                <?php endif; ?>
                                <div class="invalid-feedback">Please select or enter a category.</div>
                            </div>

                            <div class="mb-3">
                                <label for="price" class="form-label">Price</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" required>
                                <div class="invalid-feedback">Please enter a valid price.</div>
                            </div>

                            <div class="mb-3">
                                <label for="publish_date" class="form-label">Publish Date</label>
                                <input type="date" class="form-control" id="publish_date" name="publish_date" required>
                                <div class="invalid-feedback">Please select a publish date.</div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                                <div class="invalid-feedback">Please enter a short description.</div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save Book</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
</body>
</html>
