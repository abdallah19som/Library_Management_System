<?php
session_start();
include 'config.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: list_fines.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = $_POST['amount'];
    $reason = $_POST['reason'];
    $status = $_POST['status'];

    if (!is_numeric($amount) || $amount < 0) {
        $error = "Amount must be a positive number.";
    } else {
        $stmt = $conn->prepare("UPDATE fines SET amount = ?, reason = ?, status = ? WHERE id = ?");
        $stmt->bind_param("dssi", $amount, $reason, $status, $id);
        
        if ($stmt->execute()) {
            log_activity($conn, 'Edit Fine', "Updated fine ID $id");
            $_SESSION['success'] = "Fine record updated successfully!";
            header("Location: list_fines.php");
            exit();
        } else {
            $error = "Error updating record: " . $conn->error;
        }
        $stmt->close();
    }
}

$fine_query = $conn->query("SELECT f.*, m.name as member_name FROM fines f JOIN members m ON f.member_id = m.id WHERE f.id = $id");
$fine = $fine_query->fetch_assoc();

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Fine</h5>
            </div>
            <div class="card-body p-4">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Member</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($fine['member_name']); ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount ($)</label>
                        <input type="number" step="0.01" class="form-control" name="amount" value="<?php echo $fine['amount']; ?>" required min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason</label>
                        <textarea class="form-control" name="reason" rows="2"><?php echo htmlspecialchars($fine['reason']); ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="unpaid" <?php echo $fine['status'] == 'unpaid' ? 'selected' : ''; ?>>Unpaid</option>
                            <option value="paid" <?php echo $fine['status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="list_fines.php" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Fine</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
