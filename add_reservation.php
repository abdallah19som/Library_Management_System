<?php
session_start();
include 'config.php';
include 'header.php';

// Fetch Members and Books for Dropdowns
$members = $conn->query("SELECT id, name FROM members ORDER BY name");
$books = $conn->query("SELECT b.id, b.title, b.copies, 
    (SELECT COUNT(*) FROM borrow WHERE book_id = b.id AND status = 'borrowed') as borrowed_count
    FROM books b 
    GROUP BY b.id
    HAVING borrowed_count >= b.copies
    ORDER BY title");

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $member_id = $_POST['member_id'];
    $book_id = $_POST['book_id'];

    if (empty($member_id) || empty($book_id)) {
        $error = "Please select both a member and a book.";
    } else {
        // Check if member already has this book borrowed
        $borrow_check = $conn->prepare("SELECT id FROM borrow WHERE member_id = ? AND book_id = ? AND status = 'borrowed'");
        $borrow_check->bind_param("ii", $member_id, $book_id);
        $borrow_check->execute();
        if ($borrow_check->get_result()->num_rows > 0) {
            $error = "This member already has this book borrowed. They cannot reserve it until they return it.";
        } else {
            // Check if member already has an active reservation for this book
            $res_check = $conn->prepare("SELECT id FROM reservations WHERE member_id = ? AND book_id = ? AND status = 'active'");
            $res_check->bind_param("ii", $member_id, $book_id);
            $res_check->execute();
            if ($res_check->get_result()->num_rows > 0) {
                $error = "This member already has an active reservation for this book.";
            } else {
                // Validation: Check if all copies are borrowed and if reservation limit is reached
        $check_stmt = $conn->prepare("SELECT b.copies, 
            (SELECT COUNT(*) FROM borrow WHERE book_id = b.id AND status = 'borrowed') as borrowed_count,
            (SELECT COUNT(*) FROM reservations WHERE book_id = b.id AND status = 'active') as active_reservations
            FROM books b WHERE b.id = ?");
        $check_stmt->bind_param("i", $book_id);
        $check_stmt->execute();
        $check_res = $check_stmt->get_result()->fetch_assoc();
        
        if ($check_res['borrowed_count'] < $check_res['copies']) {
            $error = "Reservation not allowed: This book has " . ($check_res['copies'] - $check_res['borrowed_count']) . " available copy(ies). Please borrow it instead.";
        } else {
            $stmt = $conn->prepare("INSERT INTO reservations (member_id, book_id, status) VALUES (?, ?, 'active')");
            $stmt->bind_param("ii", $member_id, $book_id);
            
            if ($stmt->execute()) {
                 log_activity($conn, 'Add Reservation', "Member $member_id reserved Book $book_id");
                $_SESSION['success'] = "Reservation created successfully!";
                echo "<script>window.location.href='list_reservations.php';</script>";
                exit();
            } else {
                $error = "Error creating reservation: " . $conn->error;
            }
        }
            }
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">New Reservation</h5>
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
                    <div class="mb-4">
                        <label class="form-label">Book</label>
                        <select name="book_id" class="form-select" required>
                            <option value="">Select Book</option>
                            <?php while ($b = $books->fetch_assoc()): 
                                $available = $b['copies'] - $b['borrowed_count'];
                                $status_text = ($b['borrowed_count'] >= $b['copies']) ? "(All borrowed)" : "(" . ($available) . " available)";
                            ?>
                                <option value="<?php echo $b['id']; ?>">
                                    <?php echo htmlspecialchars($b['title']) . " " . $status_text; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="list_reservations.php" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Create Reservation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
