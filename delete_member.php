<?php
session_start();
include 'config.php';

$id = $_GET['id'];

// Check if member has borrowed books
$borrowed = $conn->query("SELECT COUNT(*) as count FROM borrow WHERE member_id = $id AND status = 'borrowed'")->fetch_assoc()['count'];

if ($borrowed > 0) {
    echo "Cannot delete member who has borrowed books.";
} else {
    $conn->query("DELETE FROM members WHERE id = $id");
    log_activity($conn, 'Delete Member', "Deleted member ID: $id");
    $_SESSION['success'] = "Member deleted successfully!";
    header("Location: list_members.php");
    exit();
}
?>