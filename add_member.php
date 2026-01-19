<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if (empty($name) || empty($email)) {
        $error = "Name and Email are required.";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
        $error = "Name should only contain letters and spaces.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (empty($phone) || !preg_match("/^[0-9]{10}$/", $phone)) {
        $error = "Phone number is required and must be exactly 10 digits.";
    } else {
        $stmt = $conn->prepare("INSERT INTO members (name, email, phone) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $phone);
        
        try {
            if ($stmt->execute()) {
                log_activity($conn, 'Add Member', "Added new member: $name");
                $_SESSION['success'] = "Member added successfully!";
                header("Location: list_members.php");
                exit();
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $error = "Error: Email '$email' is already registered.";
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
                <h5 class="mb-0 fw-bold"><i class="bi bi-person-plus text-primary me-2"></i>Add New Member</h5>
            </div>
            <div class="card-body p-4">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" pattern="[A-Za-z\s]+" title="Only letters and spaces allowed" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Phone</label>
                        <input type="tel" class="form-control" name="phone" pattern="[0-9]{10}" minlength="10" maxlength="10" title="Must be exactly 10 digits" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="list_members.php" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Add Member</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>