<?php
require_once 'config/database.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) && ctype_digit($_GET['page']) ? (int) $_GET['page'] : 1;
$perPage = 8;
$offset = ($page - 1) * $perPage;

$whereSql = '';
$params = [];
$types = '';

if ($search !== '') {
    $whereSql = 'WHERE title LIKE ? OR author LIKE ? OR category LIKE ? OR isbn LIKE ?';
    $searchTerm = "%{$search}%";
    $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
    $types = 'ssss';
}

$countSql = "SELECT COUNT(*) AS total FROM books {$whereSql}";
$countStmt = $conn->prepare($countSql);
if (!empty($params)) {
    $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$countResult = $countStmt->get_result();
$totalBooks = $countResult->fetch_assoc()['total'];
$countStmt->close();

$totalPages = max(1, (int) ceil($totalBooks / $perPage));

$dataSql = "SELECT * FROM books {$whereSql} ORDER BY id DESC LIMIT ? OFFSET ?";
$dataStmt = $conn->prepare($dataSql);
if (!empty($params)) {
    $dataStmt->bind_param($types . 'ii', ...$params, $perPage, $offset);
} else {
    $dataStmt->bind_param('ii', $perPage, $offset);
}
$dataStmt->execute();
$result = $dataStmt->get_result();
$dataStmt->close();

$placeholderImage = 'https://via.placeholder.com/120x160?text=No+Cover';
$deletedSuccess = isset($_GET['deleted']) && $_GET['deleted'] === '1';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Books - Book Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="spinner-overlay hidden" id="loadingOverlay">
        <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>
    </div>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php"><i class="bi bi-book-half me-2"></i>BookMS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="add_book.php">Add Book</a></li>
                    <li class="nav-item"><a class="nav-link active" href="view_books.php">View Books</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="page-title"><i class="bi bi-card-list me-2"></i>Book List</h2>
                <p class="subtitle mb-0">Browse all books in your collection.</p>
            </div>
            <a href="add_book.php" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Add Book</a>
        </div>

        <?php if ($deletedSuccess): ?>
            <div class="alert alert-success shadow-sm border-0">Book deleted successfully.</div>
        <?php endif; ?>

        <div class="card p-4 mb-4">
            <form method="get" class="row g-3 align-items-center">
                <div class="col-md-8 col-lg-9">
                    <input type="search" autofocus class="form-control" name="search" placeholder="Search by title, author, category, or ISBN" value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-4 col-lg-3 d-grid">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search me-2"></i>Search</button>
                </div>
            </form>
        </div>

        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="table-fit">Cover</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th class="table-fit">Price</th>
                            <th class="table-fit">Published Date</th>
                            <th class="table-fit">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($book = $result->fetch_assoc()): ?>
                                <tr class="clickable-row" data-href="edit_book.php?id=<?php echo $book['id']; ?>">
                                    <td>
                                        <img src="<?php echo htmlspecialchars($book['book_cover_url'] ?: $placeholderImage); ?>" alt="<?php echo htmlspecialchars($book['title']); ?> Cover" class="book-cover-thumb" onerror="this.src='<?php echo $placeholderImage; ?>';">
                                    </td>
                                    <td><?php echo htmlspecialchars($book['title']); ?></td>
                                    <td><?php echo htmlspecialchars($book['author']); ?></td>
                                    <td><?php echo htmlspecialchars($book['category']); ?></td>
                                    <td>$<?php echo number_format((float) $book['price'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($book['publish_date']); ?></td>
                                    <td class="table-fit table-actions">
                                        <a href="book_details.php?id=<?php echo $book['id']; ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye me-1"></i>View</a>
                                        <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square me-1"></i>Edit</a>
                                        <button type="button" class="btn btn-sm btn-outline-danger delete-book-btn" data-delete-id="<?php echo $book['id']; ?>" data-title="<?php echo htmlspecialchars($book['title'], ENT_QUOTES); ?>"><i class="bi bi-trash me-1"></i>Delete</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No books found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($totalPages > 1): ?>
            <nav aria-label="Books pagination">
                <ul class="pagination justify-content-center mt-4">
                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?search=<?php echo urlencode($search); ?>&page=<?php echo max(1, $page - 1); ?>">Previous</a>
                    </li>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo $page === $i ? 'active' : ''; ?>">
                            <a class="page-link" href="?search=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>

                    <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?search=<?php echo urlencode($search); ?>&page=<?php echo min($totalPages, $page + 1); ?>">Next</a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

    <form id="deleteForm" method="post" action="delete_book.php" class="d-none">
        <input type="hidden" name="id" id="deleteBookInput">
    </form>

    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this book?</p>
                    <p class="fw-semibold mb-0" id="deleteBookTitle"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteButton">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const deleteModal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
            const deleteTitle = document.getElementById('deleteBookTitle');
            const confirmDeleteButton = document.getElementById('confirmDeleteButton');
            const loadingOverlay = document.getElementById('loadingOverlay');
            const deleteForm = document.getElementById('deleteForm');

            document.querySelectorAll('.delete-book-btn').forEach(function (button) {
                button.addEventListener('click', function (event) {
                    event.preventDefault();
                    event.stopPropagation();
                    deleteTitle.textContent = button.dataset.title;
                    document.getElementById('deleteBookInput').value = button.dataset.deleteId;
                    deleteModal.show();
                });
            });

            document.querySelectorAll('.clickable-row').forEach(function (row) {
                row.addEventListener('click', function (event) {
                    if (event.target.closest('.btn')) {
                        return;
                    }
                    window.location.href = row.dataset.href;
                });
            });

            confirmDeleteButton.addEventListener('click', function () {
                if (deleteForm) {
                    deleteForm.submit();
                }
            });

            document.querySelectorAll('a, button, input[type="submit"]').forEach(function (element) {
                element.addEventListener('click', function () {
                    loadingOverlay.classList.remove('hidden');
                });
            });
        });
    </script>
</body>
</html>
