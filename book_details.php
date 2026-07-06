<?php
require_once 'config/database.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die('Book ID is missing.');
}

$bookId = (int) $_GET['id'];

$stmt = $conn->prepare('SELECT * FROM books WHERE id = ?');
$stmt->bind_param('i', $bookId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('Book not found.');
}

$book = $result->fetch_assoc();
$stmt->close();

$placeholderImage = 'https://via.placeholder.com/320x440?text=No+Cover';
$coverUrl = !empty($book['book_cover_url']) ? $book['book_cover_url'] : $placeholderImage;
$createdAt = !empty($book['created_at']) ? $book['created_at'] : 'N/A';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Details - <?php echo htmlspecialchars($book['title']); ?></title>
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
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="page-title"><i class="bi bi-bookmark-star me-2"></i>Book Details</h2>
                <p class="subtitle mb-0">Detailed view of the selected book.</p>
            </div>
            <a href="view_books.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left-circle me-2"></i>Back to Books</a>
        </div>

        <div class="card shadow-sm p-4">
            <div class="row g-4">
                <div class="col-lg-4 text-center">
                    <img src="<?php echo htmlspecialchars($coverUrl); ?>" alt="<?php echo htmlspecialchars($book['title']); ?> cover" class="img-fluid rounded-4 mb-3" style="max-height: 520px; object-fit: cover;" onerror="this.onerror=null;this.src='<?php echo $placeholderImage; ?>';">
                </div>
                <div class="col-lg-8">
                    <h3 class="mb-3"><?php echo htmlspecialchars($book['title']); ?></h3>
                    <p class="text-muted mb-4">By <?php echo htmlspecialchars($book['author']); ?></p>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="text-uppercase text-muted fs-7 mb-1">Category</div>
                            <div class="fw-semibold"><?php echo htmlspecialchars($book['category']); ?></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-uppercase text-muted fs-7 mb-1">Price</div>
                            <div class="fw-semibold">$<?php echo number_format((float) $book['price'], 2); ?></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-uppercase text-muted fs-7 mb-1">ISBN</div>
                            <div class="fw-semibold"><?php echo htmlspecialchars($book['isbn'] ?? 'N/A'); ?></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-uppercase text-muted fs-7 mb-1">Publisher</div>
                            <div class="fw-semibold"><?php echo htmlspecialchars($book['publisher'] ?? 'N/A'); ?></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-uppercase text-muted fs-7 mb-1">Language</div>
                            <div class="fw-semibold"><?php echo htmlspecialchars($book['language'] ?? 'N/A'); ?></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-uppercase text-muted fs-7 mb-1">Pages</div>
                            <div class="fw-semibold"><?php echo htmlspecialchars($book['pages'] ?? 'N/A'); ?></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-uppercase text-muted fs-7 mb-1">Published Date</div>
                            <div class="fw-semibold"><?php echo htmlspecialchars($book['publish_date'] ?? 'N/A'); ?></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-uppercase text-muted fs-7 mb-1">Created Date</div>
                            <div class="fw-semibold"><?php echo htmlspecialchars($createdAt); ?></div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-semibold">Description</h5>
                        <p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars($book['description'] ?? 'No description available.')); ?></p>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="btn btn-primary"><i class="bi bi-pencil-square me-2"></i>Edit</a>
                        <a href="delete_book.php?id=<?php echo $book['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Delete this book?');"><i class="bi bi-trash me-2"></i>Delete</a>
                        <a href="view_books.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left-circle me-2"></i>Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
