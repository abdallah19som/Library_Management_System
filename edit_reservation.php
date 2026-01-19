<?php
session_start();
include 'config.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: list_reservations.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE reservations SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    
    if ($stmt->execute()) {
        log_activity($conn, 'Edit Reservation', "Updated reservation ID $id to $status");
        $_SESSION['success'] = "Reservation updated successfully!";
        header("Location: list_reservations.php");
        exit();
    } else {
        $error = "Error updating record: " . $conn->error;
    }
}

$query = "SELECT r.*, m.name as member_name, b.title as book_title FROM reservations r 
          JOIN members m ON r.member_id = m.id 
          JOIN books b ON r.book_id = b.id 
          WHERE r.id = $id";
$res = $conn->query($query);
$reservation = $res->fetch_assoc();

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Reservation</h5>
            </div>
            <div class="card-body p-4">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Member</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($reservation['member_name']); ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Book</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($reservation['book_title']); ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date Reserved</label>
                        <input type="text" class="form-control" value="<?php echo date('M d, Y H:i', strtotime($reservation['reservation_date'])); ?>" disabled>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="active" <?php echo $reservation['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="fulfilled" <?php echo $reservation['status'] == 'fulfilled' ? 'selected' : ''; ?>>Fulfilled</option>
                            <option value="cancelled" <?php echo $reservation['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="list_reservations.php" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Reservation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
