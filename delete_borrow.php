<?php
session_start();
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Log before deleting
    $res = $conn->query("SELECT * FROM borrow WHERE id = $id");
    if ($row = $res->fetch_assoc()) {
        $stmt = $conn->prepare("DELETE FROM borrow WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            log_activity($conn, 'Delete Borrow', "Deleted borrow record for Book ID {$row['book_id']} by Member ID {$row['member_id']}");
            $_SESSION['success'] = "Borrow record deleted successfully!";
        } else {
            $_SESSION['error'] = "Error deleting record: " . $conn->error;
        }
    }
}

header("Location: list_borrows.php");
exit();
?>
