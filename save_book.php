<?php
require_once 'config/database.php';

$errors = [];

$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$category = trim($_POST['category'] ?? '');
$price = trim($_POST['price'] ?? '');
$publishDate = trim($_POST['publish_date'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add_book.php');
    exit;
}

if ($title === '') {
    $errors[] = 'Title is required.';
}
if ($author === '') {
    $errors[] = 'Author is required.';
}
if ($category === '') {
    $errors[] = 'Category is required.';
}
if ($price === '' || !is_numeric($price) || (float) $price < 0) {
    $errors[] = 'Please enter a valid price.';
}
if ($publishDate === '' || !DateTime::createFromFormat('Y-m-d', $publishDate)) {
    $errors[] = 'Please enter a valid publish date.';
}
if ($description === '') {
    $errors[] = 'Description is required.';
}

if (!empty($errors)) {
    header('Location: add_book.php?error=1');
    exit;
}

$insertStmt = $conn->prepare('INSERT INTO books (title, author, category, price, publish_date, description) VALUES (?, ?, ?, ?, ?, ?)');
if (!$insertStmt) {
    header('Location: add_book.php?error=1');
    exit;
}

$priceFloat = (float) $price;
$insertStmt->bind_param('sssdss', $title, $author, $category, $priceFloat, $publishDate, $description);

if ($insertStmt->execute()) {
    header('Location: add_book.php?success=1');
    exit;
}

header('Location: add_book.php?error=1');
exit;
