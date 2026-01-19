<?php
session_start();
include 'config.php';
include 'header.php';

$members = $conn->query("SELECT id, name FROM members ORDER BY name");
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $member_id = $_POST['member_id'];
    $amount = $_POST['amount'];
    $reason = $_POST['reason'];

    if (empty($member_id) || empty($amount)) {
        $error = "Please select a member and enter an amount.";
    } elseif (!is_numeric($amount) || $amount < 0) {
        $error = "Amount must be a positive number.";
    } else {
        $status = isset($_POST['mark_paid']) ? 'paid' : 'unpaid';
        $stmt = $conn->prepare("INSERT INTO fines (member_id, amount, reason, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("idss", $member_id, $amount, $reason, $status);
        
        if ($stmt->execute()) {
            log_activity($conn, 'Fine Assessed', "Fined Member $member_id amount $$amount" . ($status == 'paid' ? ' (Paid)' : ''));
            $_SESSION['success'] = "Fine assessed successfully!";
            echo "<script>window.location.href='list_fines.php';</script>";
            exit();
        } else {
            $error = "Error assessing fine: " . $conn->error;
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Assess New Fine</h5>
            </div>
            <div class="card-body p-4">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Member</label>
                        <select name="member_id" class="form-select" required>
                            <option value="">Select Member</option>
                            <?php while ($m = $members->fetch_assoc()): ?>
                                <option value="<?php echo $m['id']; ?>"><?php echo htmlspecialchars($m['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount ($)</label>
                        <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required min="0">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Reason</label>
                         <textarea name="reason" class="form-control" rows="2" placeholder="e.g. Late return, damaged book..."></textarea>
                    </div>
                    <div class="d-flex justify-content-between gap-2">
                        <a href="list_fines.php" class="btn btn-light">Cancel</a>
                        <div class="d-flex gap-2">
                            <button type="submit" name="mark_paid" class="btn btn-success px-4">Assess & Pay</button>
                            <button type="submit" class="btn btn-danger px-4">Assess Fine</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
