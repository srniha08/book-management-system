<?php
require_once 'config/database.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die('Book ID is missing.');
}

$bookId = (int) $_GET['id'];
$errors = [];
$successMessage = '';
$categories = [];

// Load all categories from the categories table; categories are managed separately
// via categories.php so the dropdown reflects what the admin created.
$categoryStmt = $conn->prepare('SELECT id, category_name FROM categories ORDER BY category_name');
if ($categoryStmt) {
    $categoryStmt->execute();
    $categoryResult = $categoryStmt->get_result();
    while ($row = $categoryResult->fetch_assoc()) {
        $categories[] = $row;
    }
    $categoryStmt->close();
}

$bookStmt = $conn->prepare('SELECT * FROM books WHERE id = ?');
$bookStmt->bind_param('i', $bookId);
$bookStmt->execute();
$bookResult = $bookStmt->get_result();
if ($bookResult->num_rows === 0) {
    die('Book not found.');
}
$book = $bookResult->fetch_assoc();
$bookStmt->close();

$values = [
    'title' => $book['title'],
    'author' => $book['author'],
    'category' => $book['category'],
    'price' => $book['price'],
    'book_cover_url' => $book['book_cover_url'],
    'publish_date' => $book['publish_date'],
    'isbn' => $book['isbn'],
    'publisher' => $book['publisher'],
    'language' => $book['language'],
    'pages' => $book['pages'],
    'description' => $book['description']
];

$categoryExists = false;
foreach ($categories as $category) {
    if ($category['category_name'] === $book['category']) {
        $categoryExists = true;
        break;
    }
}

if (!$categoryExists && $book['category'] !== '') {
    $categories[] = ['id' => 0, 'category_name' => $book['category']];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $value) {
        if (isset($_POST[$key])) {
            $values[$key] = trim($_POST[$key]);
        }
    }

    if ($values['title'] === '') {
        $errors['title'] = 'Title is required.';
    }

    if ($values['author'] === '') {
        $errors['author'] = 'Author is required.';
    }

    if ($values['category'] === '') {
        $errors['category'] = 'Category is required.';
    }

    if ($values['price'] === '' || !is_numeric($values['price']) || (float) $values['price'] < 0) {
        $errors['price'] = 'Valid price is required.';
    }

    if ($values['book_cover_url'] === '') {
        $errors['book_cover_url'] = 'Book Cover URL is required.';
    } elseif (!filter_var($values['book_cover_url'], FILTER_VALIDATE_URL)) {
        $errors['book_cover_url'] = 'Enter a valid Book Cover URL.';
    }

    if ($values['publish_date'] === '' || !DateTime::createFromFormat('Y-m-d', $values['publish_date'])) {
        $errors['publish_date'] = 'Publish date is required.';
    }

    if ($values['isbn'] === '') {
        $errors['isbn'] = 'ISBN is required.';
    }

    if ($values['publisher'] === '') {
        $errors['publisher'] = 'Publisher is required.';
    }

    if ($values['language'] === '') {
        $errors['language'] = 'Language is required.';
    }

    if ($values['pages'] === '' || !ctype_digit($values['pages']) || (int) $values['pages'] <= 0) {
        $errors['pages'] = 'Valid page count is required.';
    }

    if ($values['description'] === '') {
        $errors['description'] = 'Description is required.';
    }

    if (empty($errors)) {
        $updateStmt = $conn->prepare('UPDATE books SET title = ?, author = ?, category = ?, price = ?, book_cover_url = ?, publish_date = ?, isbn = ?, publisher = ?, language = ?, pages = ?, description = ? WHERE id = ?');
        $price = (float) $values['price'];
        $pages = (int) $values['pages'];
        $updateStmt->bind_param(
            'sssdsssssisi',
            $values['title'],
            $values['author'],
            $values['category'],
            $price,
            $values['book_cover_url'],
            $values['publish_date'],
            $values['isbn'],
            $values['publisher'],
            $values['language'],
            $pages,
            $values['description'],
            $bookId
        );

        if ($updateStmt->execute()) {
            $updateStmt->close();
            header('Location: edit_book.php?id=' . $bookId . '&success=1');
            exit;
        }

        $errors['general'] = 'Unable to update the book. Please try again.';
        $updateStmt->close();
    }
}

if (isset($_GET['success']) && $_GET['success'] === '1') {
    $successMessage = 'Book updated successfully.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">BookMS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="add_book.php">Add Book</a></li>
                    <li class="nav-item"><a class="nav-link" href="view_books.php">View Books</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <h2 class="page-title mb-1">Edit Book</h2>
                            <p class="subtitle mb-0">Update book details quickly and easily.</p>
                        </div>

                        <div class="mb-3">
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="history.back(); return false;">← Back</button>
                        </div>

                        <?php if ($successMessage): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($successMessage); ?></div>
                        <?php endif; ?>

                        <?php if (!empty($errors['general'])): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($errors['general']); ?></div>
                        <?php endif; ?>

                        <form method="post" class="needs-validation" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" class="form-control <?php echo isset($errors['title']) ? 'is-invalid' : ''; ?>" id="title" name="title" value="<?php echo htmlspecialchars($values['title']); ?>" required>
                                    <div class="invalid-feedback"><?php echo $errors['title'] ?? 'Title is required.'; ?></div>
                                </div>

                                <div class="col-md-6">
                                    <label for="author" class="form-label">Author</label>
                                    <input type="text" class="form-control <?php echo isset($errors['author']) ? 'is-invalid' : ''; ?>" id="author" name="author" value="<?php echo htmlspecialchars($values['author']); ?>" required>
                                    <div class="invalid-feedback"><?php echo $errors['author'] ?? 'Author is required.'; ?></div>
                                </div>

                                <div class="col-md-6">
                                    <label for="category" class="form-label">Category</label>
                                    <?php if (!empty($categories)): ?>
                                        <select class="form-select <?php echo isset($errors['category']) ? 'is-invalid' : ''; ?>" id="category" name="category" required>
                                            <option value="">Select category</option>
                                            <?php foreach ($categories as $categoryOption): ?>
                                                <option value="<?php echo htmlspecialchars($categoryOption['category_name']); ?>" <?php echo $values['category'] === $categoryOption['category_name'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($categoryOption['category_name']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    <?php else: ?>
                                        <input type="text" class="form-control <?php echo isset($errors['category']) ? 'is-invalid' : ''; ?>" id="category" name="category" value="<?php echo htmlspecialchars($values['category']); ?>" required>
                                    <?php endif; ?>
                                    <div class="invalid-feedback"><?php echo $errors['category'] ?? 'Category is required.'; ?></div>
                                </div>

                                <div class="col-md-6">
                                    <label for="book_cover_url" class="form-label">Book Cover URL</label>
                                    <input type="url" class="form-control <?php echo isset($errors['book_cover_url']) ? 'is-invalid' : ''; ?>" id="book_cover_url" name="book_cover_url" value="<?php echo htmlspecialchars($values['book_cover_url']); ?>" required>
                                    <div class="invalid-feedback"><?php echo $errors['book_cover_url'] ?? 'Book Cover URL is required.'; ?></div>
                                </div>

                                <div class="col-md-4">
                                    <label for="price" class="form-label">Price</label>
                                    <input type="number" step="0.01" min="0" class="form-control <?php echo isset($errors['price']) ? 'is-invalid' : ''; ?>" id="price" name="price" value="<?php echo htmlspecialchars($values['price']); ?>" required>
                                    <div class="invalid-feedback"><?php echo $errors['price'] ?? 'Valid price is required.'; ?></div>
                                </div>

                                <div class="col-md-4">
                                    <label for="publish_date" class="form-label">Publish Date</label>
                                    <input type="date" class="form-control <?php echo isset($errors['publish_date']) ? 'is-invalid' : ''; ?>" id="publish_date" name="publish_date" value="<?php echo htmlspecialchars($values['publish_date']); ?>" required>
                                    <div class="invalid-feedback"><?php echo $errors['publish_date'] ?? 'Publish date is required.'; ?></div>
                                </div>

                                <div class="col-md-4">
                                    <label for="isbn" class="form-label">ISBN</label>
                                    <input type="text" class="form-control <?php echo isset($errors['isbn']) ? 'is-invalid' : ''; ?>" id="isbn" name="isbn" value="<?php echo htmlspecialchars($values['isbn']); ?>" required>
                                    <div class="invalid-feedback"><?php echo $errors['isbn'] ?? 'ISBN is required.'; ?></div>
                                </div>

                                <div class="col-md-6">
                                    <label for="publisher" class="form-label">Publisher</label>
                                    <input type="text" class="form-control <?php echo isset($errors['publisher']) ? 'is-invalid' : ''; ?>" id="publisher" name="publisher" value="<?php echo htmlspecialchars($values['publisher']); ?>" required>
                                    <div class="invalid-feedback"><?php echo $errors['publisher'] ?? 'Publisher is required.'; ?></div>
                                </div>

                                <div class="col-md-6">
                                    <label for="language" class="form-label">Language</label>
                                    <input type="text" class="form-control <?php echo isset($errors['language']) ? 'is-invalid' : ''; ?>" id="language" name="language" value="<?php echo htmlspecialchars($values['language']); ?>" required>
                                    <div class="invalid-feedback"><?php echo $errors['language'] ?? 'Language is required.'; ?></div>
                                </div>

                                <div class="col-md-6">
                                    <label for="pages" class="form-label">Pages</label>
                                    <input type="number" min="1" class="form-control <?php echo isset($errors['pages']) ? 'is-invalid' : ''; ?>" id="pages" name="pages" value="<?php echo htmlspecialchars($values['pages']); ?>" required>
                                    <div class="invalid-feedback"><?php echo $errors['pages'] ?? 'Valid page count is required.'; ?></div>
                                </div>

                                <div class="col-12">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control <?php echo isset($errors['description']) ? 'is-invalid' : ''; ?>" id="description" name="description" rows="4" required><?php echo htmlspecialchars($values['description']); ?></textarea>
                                    <div class="invalid-feedback"><?php echo $errors['description'] ?? 'Description is required.'; ?></div>
                                </div>
                            </div>

                            <div class="mt-4 d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Update Book</button>
                                <a href="view_books.php" class="btn btn-outline-secondary"><i class="bi bi-x-circle me-2"></i>Cancel</a>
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
            const form = document.querySelector('.needs-validation');
            if (!form) return;
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        })();
    </script>
</body>
</html>
