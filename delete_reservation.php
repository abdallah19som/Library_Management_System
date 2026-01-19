<?php
session_start();
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM reservations WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        log_activity($conn, 'Delete Reservation', "Deleted reservation ID: $id");
        $_SESSION['success'] = "Reservation deleted successfully!";
        header("Location: list_reservations.php");
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    header("Location: list_reservations.php");
}
?>
