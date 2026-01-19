<?php
session_start();
include 'config.php';
include 'header.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$where_sql = "";
if ($search) {
    $where_sql = "WHERE m.name LIKE '%$search%' OR b.title LIKE '%$search%'";
}

$query = "SELECT r.*, m.name as member_name, b.title as book_title FROM reservations r 
          JOIN members m ON r.member_id = m.id 
          JOIN books b ON r.book_id = b.id 
          $where_sql 
          ORDER BY r.reservation_date DESC";
$result = $conn->query($query);
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-calendar-check text-primary me-2"></i>Reservations</h5>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-outline-secondary">Go</button>
                </div>
            </form>
            <a href="add_reservation.php" class="btn btn-sm btn-primary d-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i> Add New
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Book</th>
                        <th>Date Reserved</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-medium">
                            <i class="bi bi-person text-muted me-2"></i>
                            <?php echo htmlspecialchars($row['member_name']); ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['book_title']); ?></td>
                        <td class="text-muted small"><?php echo date('M d, Y', strtotime($row['reservation_date'])); ?></td>
                        <td>
                            <?php if($row['status'] == 'active'): ?>
                                <span class="badge bg-primary bg-opacity-10 text-primary">Active</span>
                            <?php elseif($row['status'] == 'fulfilled'): ?>
                                <span class="badge bg-success bg-opacity-10 text-success">Fulfilled</span>
                            <?php else: ?>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary">Cancelled</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="edit_reservation.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light text-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            <a href="delete_reservation.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light text-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if ($result->num_rows == 0): ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">No reservations found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
