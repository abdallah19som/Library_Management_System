<?php
session_start();
include 'config.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: list_borrows.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $due_date = $_POST['due_date'];
    $return_date = !empty($_POST['return_date']) ? $_POST['return_date'] : null;
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE borrow SET due_date = ?, return_date = ?, status = ? WHERE id = ?");
    $stmt->bind_param("sssi", $due_date, $return_date, $status, $id);
    
    if ($stmt->execute()) {
        log_activity($conn, 'Edit Borrow', "Updated borrow ID $id");
        $_SESSION['success'] = "Borrow record updated successfully!";
        header("Location: list_borrows.php");
        exit();
    } else {
        $error = "Error updating record: " . $conn->error;
    }
}

$borrow_query = $conn->query("SELECT br.*, m.name as member_name, b.title as book_title FROM borrow br JOIN members m ON br.member_id = m.id JOIN books b ON br.book_id = b.id WHERE br.id = $id");
$borrow = $borrow_query->fetch_assoc();

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Borrow Record</h5>
            </div>
            <div class="card-body p-4">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Member</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($borrow['member_name']); ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Book</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($borrow['book_title']); ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Borrow Date</label>
                        <input type="date" class="form-control" value="<?php echo $borrow['borrow_date']; ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Expected Date</label>
                        <input type="date" class="form-control" name="due_date" value="<?php echo $borrow['due_date']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Return Date</label>
                        <input type="date" class="form-control" name="return_date" value="<?php echo $borrow['return_date']; ?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="borrowed" <?php echo $borrow['status'] == 'borrowed' ? 'selected' : ''; ?>>Borrowed</option>
                            <option value="returned" <?php echo $borrow['status'] == 'returned' ? 'selected' : ''; ?>>Returned</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="list_borrows.php" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Record</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
