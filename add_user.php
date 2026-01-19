<?php
session_start();
include 'config.php';
if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Basic validation
    if (empty($username) || empty($password) || empty($role)) {
        $error = "All fields are required.";
    } elseif (!preg_match("/^[a-zA-Z]+$/", $username)) {
        $error = "Username should only contain letters.";
    } elseif (strlen($username) < 3) {
        $error = "Username must be at least 3 characters long.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $hashed_password, $role);
        
        try {
            if ($stmt->execute()) {
                log_activity($conn, 'Add User', "Added new user: $username ($role)");
                $_SESSION['success'] = "User added successfully!";
                header("Location: list_users.php");
                exit();
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) { // Duplicate entry
                $error = "Error: Username '$username' is already taken.";
            } else {
                $error = "Database Error: " . $e->getMessage();
            }
        }
        $stmt->close();
    }
}

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-person-plus text-primary me-2"></i>Add New User</h5>
            </div>
            <div class="card-body p-4">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" pattern="[A-Za-z]+" title="Only letters allowed" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" minlength="6" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Role</label>
                        <select class="form-select" name="role" required>
                            <option value="Employee">Employee</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="list_users.php" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>