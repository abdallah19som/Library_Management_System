<?php
session_start();
include 'config.php';

$id = $_GET['id'];
$return_date = date('Y-m-d');

$stmt = $conn->prepare("UPDATE borrow SET status = 'returned', return_date = ? WHERE id = ?");
$stmt->bind_param("si", $return_date, $id);
if ($stmt->execute()) {
    log_activity($conn, 'Return Book', "Returned book ID: $id");
    $_SESSION['success'] = "Book returned successfully!";
    header("Location: list_borrows.php");
    exit();
} else {
    echo "Error returning book.";
}
$stmt->close();
?>