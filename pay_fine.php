<?php
session_start();
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "UPDATE fines SET status = 'paid' WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        log_activity($conn, 'Fine Paid', "Fine ID $id marked as paid.");
        $_SESSION['success'] = "Fine marked as paid successfully!";
        header("Location: list_fines.php");
    } else {
        echo "Error updating record: " . $conn->error;
    }
} else {
    header("Location: list_fines.php");
}
?>
