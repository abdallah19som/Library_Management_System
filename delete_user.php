<?php
session_start();
include 'config.php';
if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];
$conn->query("DELETE FROM users WHERE id = $id");
log_activity($conn, 'Delete User', "Deleted user ID: $id");
$_SESSION['success'] = "User deleted successfully!";
header("Location: list_users.php");
exit();
?>