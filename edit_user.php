<?php
session_start();
include 'config.php';
if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

// Check logic matches add_user but for update
$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $role = $_POST['role'];
    $password = !empty($_POST['password']) ? $_POST['password'] : null;

    if (empty($username)) {
        $error = "Username is required.";
    } elseif (!preg_match("/^[a-zA-Z]+$/", $username)) {
        $error = "Username should only contain letters.";
    } elseif ($password && strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        // Logic to update
        if ($password) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET username = ?, password = ?, role = ? WHERE id = ?");
            $stmt->bind_param("sssi", $username, $hashed_password, $role, $id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET username = ?, role = ? WHERE id = ?");
            $stmt->bind_param("ssi", $username, $role, $id);
        }
        
        try {
            if ($stmt->execute()) {
                log_activity($conn, 'Edit User', "Updated user: $username");
                $_SESSION['success'] = "User updated successfully!";
                header("Location: list_users.php");
                exit();
            }
        } catch (mysqli_sql_exception $e) {
             if ($e->getCode() == 1062) {
                $error = "Error: Username '$username' is already taken.";
            } else {
                $error = "Database Error: " . $e->getMessage();
            }
        }
        $stmt->close();
    }
}

$user_query = $conn->query("SELECT * FROM users WHERE id = $id");
if ($user_query->num_rows == 0) {
     header("Location: list_users.php");
     exit();
}
$user = $user_query->fetch_assoc();

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-person-gear text-primary me-2"></i>Edit User</h5>
            </div>
            <div class="card-body p-4">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" pattern="[A-Za-z]+" title="Only letters allowed" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password (leave blank to keep)</label>
                        <input type="password" class="form-control" name="password" placeholder="New password" minlength="6">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Role</label>
                        <select class="form-select" name="role" required>
                            <option value="Employee" <?php if ($user['role'] == 'Employee') echo 'selected'; ?>>Employee</option>
                            <option value="admin" <?php if ($user['role'] == 'admin') echo 'selected'; ?>>Admin</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="list_users.php" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>