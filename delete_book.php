<?php
session_start();
include 'config.php';

$id = $_GET['id'];

// Check if book is borrowed
$borrowed = $conn->query("SELECT COUNT(*) as count FROM borrow WHERE book_id = $id AND status = 'borrowed'")->fetch_assoc()['count'];

if ($borrowed > 0) {
    echo "Cannot delete book that is currently borrowed.";
} else {
    $conn->query("DELETE FROM books WHERE id = $id");
    log_activity($conn, 'Delete Book', "Deleted book ID: $id");
    $_SESSION['success'] = "Book deleted successfully!";
    header("Location: list_books.php");
    exit();
}
?>