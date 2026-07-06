<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: view_books.php');
    exit;
}

if (!isset($_POST['id']) || !ctype_digit($_POST['id'])) {
    header('Location: view_books.php?deleted=0');
    exit;
}

$book_id = (int) $_POST['id'];

$stmt = $conn->prepare('DELETE FROM books WHERE id = ?');
$stmt->bind_param('i', $book_id);

if ($stmt->execute()) {
    header('Location: view_books.php?deleted=1');
    exit;
}

header('Location: view_books.php?deleted=0');
exit;
?>
