<?php
session_start();
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Log before deleting
    $res = $conn->query("SELECT * FROM fines WHERE id = $id");
    if ($row = $res->fetch_assoc()) {
        $stmt = $conn->prepare("DELETE FROM fines WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            log_activity($conn, 'Delete Fine', "Deleted fine record for Member ID {$row['member_id']} amount \${$row['amount']}");
            $_SESSION['success'] = "Fine record deleted successfully!";
        } else {
            $_SESSION['error'] = "Error deleting record: " . $conn->error;
        }
    }
}

header("Location: list_fines.php");
exit();
?>
