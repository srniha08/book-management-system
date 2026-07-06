<?php
require_once 'config/database.php';

$bookTotal = 0;
$categoryTotal = 0;
$newThisMonth = 0;
$recentBooks = [];
$startOfMonth = date('Y-m-01 00:00:00');
$endOfMonth = date('Y-m-t 23:59:59');

$bookCount = $conn->query('SELECT COUNT(*) AS total FROM books');
if ($bookCount) {
    $bookTotal = $bookCount->fetch_assoc()['total'];
}

$categoryCount = $conn->query('SELECT COUNT(DISTINCT category) AS total FROM books');
if ($categoryCount) {
    $categoryTotal = $categoryCount->fetch_assoc()['total'];
}

$todayStart = date('Y-m-d 00:00:00');
$todayEnd = date('Y-m-d 23:59:59');
$weekStart = date('Y-m-d 00:00:00', strtotime('monday this week'));
$weekEnd = date('Y-m-d 23:59:59', strtotime('sunday this week'));

$todayStmt = $conn->prepare('SELECT COUNT(*) AS total FROM books WHERE created_at BETWEEN ? AND ?');
if ($todayStmt) {
    $todayStmt->bind_param('ss', $todayStart, $todayEnd);
    $todayStmt->execute();
    $todayResult = $todayStmt->get_result();
    $booksToday = $todayResult->fetch_assoc()['total'];
    $todayStmt->close();
} else {
    $booksToday = 0;
}

$weekStmt = $conn->prepare('SELECT COUNT(*) AS total FROM books WHERE created_at BETWEEN ? AND ?');
if ($weekStmt) {
    $weekStmt->bind_param('ss', $weekStart, $weekEnd);
    $weekStmt->execute();
    $weekResult = $weekStmt->get_result();
    $booksThisWeek = $weekResult->fetch_assoc()['total'];
    $weekStmt->close();
} else {
    $booksThisWeek = 0;
}

$monthStmt = $conn->prepare('SELECT COUNT(*) AS total FROM books WHERE created_at BETWEEN ? AND ?');
if ($monthStmt) {
    $monthStmt->bind_param('ss', $startOfMonth, $endOfMonth);
    $monthStmt->execute();
    $monthResult = $monthStmt->get_result();
    $booksThisMonth = $monthResult->fetch_assoc()['total'];
    $monthStmt->close();
} else {
    $booksThisMonth = 0;
}

$recentCategory = 'N/A';
$recentCategoryStmt = $conn->prepare('SELECT category FROM books ORDER BY created_at DESC LIMIT 1');
if ($recentCategoryStmt) {
    $recentCategoryStmt->execute();
    $recentCategoryResult = $recentCategoryStmt->get_result();
    if ($row = $recentCategoryResult->fetch_assoc()) {
        $recentCategory = $row['category'];
    }
    $recentCategoryStmt->close();
}

$latestBooksStmt = $conn->prepare('SELECT id, title, author, category, price, book_cover_url FROM books ORDER BY created_at DESC LIMIT 5');
if ($latestBooksStmt) {
    $latestBooksStmt->execute();
    $latestBooksResult = $latestBooksStmt->get_result();
    while ($row = $latestBooksResult->fetch_assoc()) {
        $recentBooks[] = $row;
    }
    $latestBooksStmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Book Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php"><i class="bi bi-book-half me-2"></i>BookMS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="add_book.php">Add Book</a></li>
                    <li class="nav-item"><a class="nav-link" href="view_books.php">View Books</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row mb-4 align-items-center">
            <div class="col-md-8">
                <h2 class="page-title"><i class="bi bi-speedometer2 me-2"></i>Welcome back</h2>
                <p class="subtitle mb-0">Manage your library with a clean and professional dashboard.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="add_book.php" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Add New Book</a>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <a href="view_books.php?search=today" class="card stat-card stat-card-clickable p-4 text-decoration-none text-reset">
                    <div class="icon-box mb-3"><i class="bi bi-calendar-day"></i></div>
                    <h6 class="text-blue">Books Added Today</h6>
                    <h3 class="fw-bold" id="books-today-count"><?php echo (int) $booksToday; ?></h3>
                    <p class="subtitle mb-0">Added since midnight</p>
                </a>
            </div>
            <div class="col-md-3">
                <a href="view_books.php?search=this week" class="card stat-card stat-card-clickable p-4 text-decoration-none text-reset">
                    <div class="icon-box mb-3"><i class="bi bi-calendar-week"></i></div>
                    <h6 class="text-blue">Books Added This Week</h6>
                    <h3 class="fw-bold" id="books-week-count"><?php echo (int) $booksThisWeek; ?></h3>
                    <p class="subtitle mb-0">This calendar week</p>
                </a>
            </div>
            <div class="col-md-3">
                <a href="view_books.php?search=this month" class="card stat-card stat-card-clickable p-4 text-decoration-none text-reset">
                    <div class="icon-box mb-3"><i class="bi bi-graph-up"></i></div>
                    <h6 class="text-blue">Books Added This Month</h6>
                    <h3 class="fw-bold" id="books-month-count"><?php echo (int) $booksThisMonth; ?></h3>
                    <p class="subtitle mb-0">This month</p>
                </a>
            </div>
            <div class="col-md-3">
                <div class="card stat-card p-4">
                    <div class="icon-box mb-3"><i class="bi bi-tags"></i></div>
                    <h6 class="text-blue">Most Recent Category</h6>
                    <h3 class="fw-bold" id="recent-category-value"><?php echo htmlspecialchars($recentCategory); ?></h3>
                    <p class="subtitle mb-0">Latest category used</p>
                </div>

        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>Latest Books</h5>
                    <p class="subtitle mb-0">Recently added items in the library.</p>
                </div>
                <a href="view_books.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-arrow-right-circle me-1"></i>View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="table-fit">Cover</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th class="table-fit">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recentBooks)): ?>
                            <?php foreach ($recentBooks as $row): ?>
                                <tr class="clickable-row" data-href="book_details.php?id=<?php echo $row['id']; ?>">
                                    <td>
                                        <img src="<?php echo htmlspecialchars($row['book_cover_url'] ?: 'https://via.placeholder.com/120x160?text=Cover'); ?>" alt="<?php echo htmlspecialchars($row['title']); ?> cover" class="book-cover-thumb" onerror="this.src='https://via.placeholder.com/120x160?text=Cover';">
                                    </td>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo htmlspecialchars($row['author']); ?></td>
                                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                                    <td>$<?php echo number_format((float) $row['price'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No books in the library yet. Add a book to get started.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function makeClickableRows() {
            document.querySelectorAll('tr.clickable-row').forEach(row => {
                row.addEventListener('click', () => {
                    const href = row.dataset.href;
                    if (href) {
                        window.location = href;
                    }
                });
            });
        }

        async function refreshDashboardStats() {
            try {
                const res = await fetch('dashboard_stats.php');
                if (!res.ok) return;
                const data = await res.json();
                const updates = {
                    'books-today-count': data.booksToday,
                    'books-week-count': data.booksThisWeek,
                    'books-month-count': data.booksThisMonth,
                    'recent-category-value': data.recentCategory,
                };

                Object.entries(updates).forEach(([id, value]) => {
                    const element = document.getElementById(id);
                    if (element && value !== undefined && value !== null) {
                        element.textContent = value;
                    }
                });
            } catch (error) {
                console.warn('Unable to refresh dashboard statistics', error);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            makeClickableRows();
            refreshDashboardStats();
            setInterval(refreshDashboardStats, 10000);
        });
    </script>
</body>
</html>
