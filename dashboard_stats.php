<?php
require_once 'config/database.php';

$startOfMonth = date('Y-m-01 00:00:00');
$endOfMonth = date('Y-m-t 23:59:59');
$todayStart = date('Y-m-d 00:00:00');
$todayEnd = date('Y-m-d 23:59:59');
$weekStart = date('Y-m-d 00:00:00', strtotime('monday this week'));
$weekEnd = date('Y-m-d 23:59:59', strtotime('sunday this week'));

$totalBooks = 0;
$categoryTotal = 0;
$newThisMonth = 0;
$booksToday = 0;
$booksThisWeek = 0;
$recentCategory = 'N/A';

$bookResult = $conn->query('SELECT COUNT(*) AS total FROM books');
if ($bookResult) {
    $totalBooks = $bookResult->fetch_assoc()['total'];
}

$categoryResult = $conn->query('SELECT COUNT(DISTINCT category) AS total FROM books');
if ($categoryResult) {
    $categoryTotal = $categoryResult->fetch_assoc()['total'];
}

$todayStmt = $conn->prepare('SELECT COUNT(*) AS total FROM books WHERE created_at BETWEEN ? AND ?');
if ($todayStmt) {
    $todayStmt->bind_param('ss', $todayStart, $todayEnd);
    $todayStmt->execute();
    $todayResult = $todayStmt->get_result();
    $booksToday = $todayResult->fetch_assoc()['total'];
    $todayStmt->close();
}

$weekStmt = $conn->prepare('SELECT COUNT(*) AS total FROM books WHERE created_at BETWEEN ? AND ?');
if ($weekStmt) {
    $weekStmt->bind_param('ss', $weekStart, $weekEnd);
    $weekStmt->execute();
    $weekResult = $weekStmt->get_result();
    $booksThisWeek = $weekResult->fetch_assoc()['total'];
    $weekStmt->close();
}

$monthStmt = $conn->prepare('SELECT COUNT(*) AS total FROM books WHERE created_at BETWEEN ? AND ?');
if ($monthStmt) {
    $monthStmt->bind_param('ss', $startOfMonth, $endOfMonth);
    $monthStmt->execute();
    $monthResult = $monthStmt->get_result();
    $newThisMonth = $monthResult->fetch_assoc()['total'];
    $monthStmt->close();
}

$recentCategoryStmt = $conn->prepare('SELECT category FROM books ORDER BY created_at DESC LIMIT 1');
if ($recentCategoryStmt) {
    $recentCategoryStmt->execute();
    $recentCategoryResult = $recentCategoryStmt->get_result();
    if ($row = $recentCategoryResult->fetch_assoc()) {
        $recentCategory = $row['category'];
    }
    $recentCategoryStmt->close();
}

header('Content-Type: application/json');
echo json_encode([
    'totalBooks' => (int) $totalBooks,
    'categoryTotal' => (int) $categoryTotal,
    'newThisMonth' => (int) $newThisMonth,
    'booksToday' => (int) $booksToday,
    'booksThisWeek' => (int) $booksThisWeek,
    'booksThisMonth' => (int) $newThisMonth,
    'recentCategory' => $recentCategory,
]);
