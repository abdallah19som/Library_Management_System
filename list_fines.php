<?php
session_start();
include 'config.php';
include 'header.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$where_sql = "";
if ($search) {
    $where_sql = "WHERE m.name LIKE '%$search%' OR f.reason LIKE '%$search%'";
}

$query = "SELECT f.*, m.name as member_name FROM fines f 
          JOIN members m ON f.member_id = m.id 
          $where_sql 
          ORDER BY f.created_at DESC";
$result = $conn->query($query);
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-cash-coin text-primary me-2"></i>Fines Management</h5>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-outline-secondary">Go</button>
                </div>
            </form>
            <a href="add_fine.php" class="btn btn-sm btn-danger d-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i> Assess Fine
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Reason</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-medium"><?php echo htmlspecialchars($row['member_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['reason']); ?></td>
                        <td class="fw-bold text-danger">$<?php echo number_format($row['amount'], 2); ?></td>
                        <td>
                            <?php if($row['status'] == 'unpaid'): ?>
                                <span class="badge bg-danger bg-opacity-10 text-danger">Unpaid</span>
                            <?php else: ?>
                                <span class="badge bg-success bg-opacity-10 text-success">Paid</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                        <td class="text-end">
                            <div class="btn-group">
                                <?php if($row['status'] == 'unpaid'): ?>
                                    <a href="pay_fine.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success" onclick="return confirm('Mark this fine as paid?')"><i class="bi bi-check-lg"></i></a>
                                <?php endif; ?>
                                <a href="edit_fine.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light text-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                <a href="delete_fine.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light text-danger" onclick="return confirm('Are you sure?')" title="Delete"><i class="bi bi-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if ($result->num_rows == 0): ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted">No fines record found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
