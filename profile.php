<?php
session_start();
include 'config.php';
// header.php moved below to allow redirect

$success = '';
$error = '';

// Determine return URL
$return_url = isset($_POST['return_url']) ? $_POST['return_url'] : (isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'dashboard.php');
// Ensure return_url is not profile.php itself to avoid loops
if (basename($return_url) == 'profile.php') {
    $return_url = 'dashboard.php';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $user_id = $_SESSION['user_id'];

    if (empty($username)) {
        $error = "Username cannot be empty.";
    } elseif (!empty($new_password)) {
        if (strlen($new_password) < 6) {
            $error = "New password must be at least 6 characters long.";
        } elseif ($new_password !== $confirm_password) {
            $error = "New passwords do not match.";
        }
    }

    if (empty($error)) {
        // Update username
        $stmt = $conn->prepare("UPDATE users SET username = ? WHERE id = ?");
        $stmt->bind_param("si", $username, $user_id);
        $stmt->execute();
        $_SESSION['username'] = $username; // Update session
        $stmt->close();

        // Update password if provided
        if (!empty($new_password)) {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $hashed, $user_id);
            $stmt->execute();
            $stmt->close();
        }

        $_SESSION['success'] = "Profile updated successfully!";
        header("Location: " . $return_url);
        exit();
    }
}
include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-person-gear text-primary me-2"></i>My Profile</h5>
            </div>
            <div class="card-body p-4">
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <input type="hidden" name="return_url" value="<?php echo htmlspecialchars($return_url); ?>">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold text-uppercase">Username</label>
                        <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" required>
                    </div>
                    
                    <hr class="my-4">
                    <h6 class="fw-bold mb-3 text-muted">Change Password</h6>
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold text-uppercase">New Password</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Leave blank to keep current" minlength="6">
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold text-uppercase">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Confirm new password">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo htmlspecialchars($return_url); ?>" class="btn btn-light px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Profile</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
