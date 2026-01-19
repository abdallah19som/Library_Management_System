<?php
session_start();
include 'config.php';
if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}
include 'header.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$where_sql = "";
if ($search) {
    $where_sql = "WHERE username LIKE '%$search%'";
}

$result = $conn->query("SELECT * FROM users $where_sql");
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-person-badge text-primary me-2"></i>Users Management</h5>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-outline-secondary">Go</button>
                </div>
            </form>
            <a href="add_user.php" class="btn btn-sm btn-primary d-flex align-items-center gap-2">
                <i class="bi bi-person-plus-fill"></i> Add New User
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th class="text-center">Role</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><span class="text-muted">#<?php echo $row['id']; ?></span></td>
                        <td class="fw-medium">
                            <i class="bi bi-person-circle text-muted me-2"></i>
                            <?php echo htmlspecialchars($row['username']); ?>
                        </td>
                        <td class="text-center">
                            <?php if($row['role'] == 'admin'): ?>
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Admin</span>
                            <?php else: ?>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">Employee</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light text-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            <a href="delete_user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light text-danger" onclick="return confirm('Are you sure?')" title="Delete"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>