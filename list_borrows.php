<?php
session_start();
include 'config.php';
include 'header.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$where_sql = "";
if ($search) {
    $where_sql = "WHERE m.name LIKE '%$search%' OR b.title LIKE '%$search%'";
}

$result = $conn->query("SELECT br.*, m.name as member_name, b.title as book_title FROM borrow br JOIN members m ON br.member_id = m.id JOIN books b ON br.book_id = b.id $where_sql ORDER BY br.id DESC");
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-arrow-left-right text-primary me-2"></i>Borrowing History</h5>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-outline-secondary">Go</button>
                </div>
            </form>
            <a href="borrow_book.php" class="btn btn-sm btn-primary d-flex align-items-center gap-2">
                <i class="bi bi-journal-arrow-up"></i> Borrow Book
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Member</th>
                        <th>Book</th>
                        <th>Borrow Date</th>
                        <th>Expected Date</th>
                        <th>Return Date</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><span class="text-muted">#<?php echo $row['id']; ?></span></td>
                        <td class="fw-medium">
                            <i class="bi bi-person text-muted me-1"></i>
                            <?php echo htmlspecialchars($row['member_name']); ?>
                        </td>
                        <td>
                            <i class="bi bi-book text-muted me-1"></i>
                            <?php echo htmlspecialchars($row['book_title']); ?>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($row['borrow_date'])); ?></td>
                        <td class="text-primary fw-medium">
                            <?php echo $row['due_date'] ? date('M d, Y', strtotime($row['due_date'])) : '<span class="text-muted">-</span>'; ?>
                        </td>
                        <td>
                            <?php echo $row['return_date'] ? date('M d, Y', strtotime($row['return_date'])) : '<span class="text-muted">-</span>'; ?>
                        </td>
                        <td class="text-center">
                            <?php if($row['status'] == 'borrowed'): ?>
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">Borrowed</span>
                            <?php else: ?>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">Returned</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <div class="btn-group">
                                <?php if ($row['status'] == 'borrowed'): ?>
                                    <a href="return_book.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1" title="Return Book">
                                        <i class="bi bi-journal-arrow-down"></i>
                                    </a>
                                <?php endif; ?>
                                <a href="edit_borrow.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light text-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                <a href="delete_borrow.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light text-danger" onclick="return confirm('Are you sure?')" title="Delete"><i class="bi bi-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if ($result->num_rows == 0): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No borrowing records found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>