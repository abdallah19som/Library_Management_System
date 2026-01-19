<?php
session_start();
include 'config.php';

// Fetch initial data
$members = $conn->query("SELECT * FROM members");
$books = $conn->query("SELECT b.*, (b.copies - COUNT(br.id)) as available FROM books b LEFT JOIN borrow br ON b.id = br.book_id AND br.status = 'borrowed' GROUP BY b.id HAVING available > 0");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $member_id = $_POST['member_id'];
    $book_id = $_POST['book_id'];
    $borrow_date = date('Y-m-d');

    if (empty($member_id) || empty($book_id)) {
        $error = "Please select both a member and a book.";
    } else {
        // Check if member already has this book borrowed
        $duplicate_check = $conn->prepare("SELECT id FROM borrow WHERE member_id = ? AND book_id = ? AND status = 'borrowed'");
        $duplicate_check->bind_param("ii", $member_id, $book_id);
        $duplicate_check->execute();
        $duplicate_check->store_result();
        
        if ($duplicate_check->num_rows > 0) {
            $error = "This member already has an active borrow for this book. Each member can only borrow one copy of the same book at a time.";
            $duplicate_check->close();
        } else {
            $duplicate_check->close();
            // Check availability again
        $available_query = $conn->query("SELECT (b.copies - COUNT(br.id)) as available FROM books b LEFT JOIN borrow br ON b.id = br.book_id AND br.status = 'borrowed' WHERE b.id = $book_id GROUP BY b.id");
        $available = ($available_query->num_rows > 0) ? $available_query->fetch_assoc()['available'] : 0;

        if ($available > 0) {
            $due_date = $_POST['due_date'];

            // Default due date if not provided (though required in form)
            if (empty($due_date)) {
                $due_date = date('Y-m-d', strtotime('+14 days'));
            }

            $stmt = $conn->prepare("INSERT INTO borrow (member_id, book_id, borrow_date, due_date) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiss", $member_id, $book_id, $borrow_date, $due_date);
            if ($stmt->execute()) {
                log_activity($conn, 'Borrow Book', "Member $member_id borrowed Book $book_id (Due: $due_date)");
                $_SESSION['success'] = "Book borrowed successfully!";
                header("Location: list_borrows.php");
                exit();
            } else {
                $error = "Error borrowing book: " . $conn->error;
            }
            $stmt->close();
        } else {
            $error = "Sorry, this book is no longer available.";
            }
        }
    }
}

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-journal-plus text-primary me-2"></i>Borrow Book</h5>
            </div>
            <div class="card-body p-4">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Member</label>
                        <select class="form-select" name="member_id" required>
                            <option value="">Select Member</option>
                            <?php 
                            $members->data_seek(0); // Reset pointer
                            while ($member = $members->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $member['id']; ?>"><?php echo htmlspecialchars($member['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Book</label>
                        <select class="form-select" name="book_id" required>
                            <option value="">Select Book</option>
                            <?php 
                            $books->data_seek(0); // Reset pointer
                            while ($book = $books->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $book['id']; ?>"><?php echo htmlspecialchars($book['title']) . ' (Available: ' . $book['available'] . ')'; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Expected Date</label>
                        <input type="date" class="form-control" name="due_date" value="<?php echo date('Y-m-d'); ?>" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="list_borrows.php" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Borrow Book</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>