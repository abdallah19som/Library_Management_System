<?php
session_start();
include 'config.php';

$id = $_GET['id'];

// Move logic before header
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $genre = $_POST['genre'];
    $published_year = $_POST['published_year'];
    $copies = $_POST['copies'];

    if (empty($title) || empty($author) || empty($copies)) {
        $error = "Title, Author, and Copies are required.";
    } elseif (!preg_match("/^[a-zA-Z\s\.]+$/", $author)) {
        $error = "Author name should only contain letters, spaces, and dots.";
    } elseif (!is_numeric($published_year) || $published_year > date('Y') || $published_year < 1000) {
        $error = "Please enter a valid published year (between 1000 and " . date('Y') . ").";
    } elseif (!is_numeric($copies) || $copies < 0) {
        $error = "Copies must be a positive number.";
    } else {
        $stmt = $conn->prepare("UPDATE books SET title = ?, author = ?, genre = ?, published_year = ?, copies = ? WHERE id = ?");
        $stmt->bind_param("sssiii", $title, $author, $genre, $published_year, $copies, $id);
        
        if ($stmt->execute()) {
            log_activity($conn, 'Edit Book', "Updated book details for ID: $id");
            $_SESSION['success'] = "Book updated successfully!";
            header("Location: list_books.php");
            exit();
        } else {
            $error = "Error updating book: " . $conn->error;
        }
        $stmt->close();
    }
}

// Fetch book data after logic (but before HTML) is fine, or re-fetch 
$book_query = $conn->query("SELECT * FROM books WHERE id = $id");
if ($book_query->num_rows == 0) {
    header("Location: list_books.php");
    exit();
}
$book = $book_query->fetch_assoc();

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Book</h5>
            </div>
            <div class="card-body p-4">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Author</label>
                        <input type="text" class="form-control" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" pattern="[A-Za-z\s\.]+" title="Only letters, spaces, and dots allowed" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Genre</label>
                            <input type="text" class="form-control" name="genre" value="<?php echo htmlspecialchars($book['genre']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Published Year</label>
                            <input type="number" class="form-control" name="published_year" value="<?php echo $book['published_year']; ?>" min="1000" max="<?php echo date('Y'); ?>">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Copies</label>
                        <input type="number" class="form-control" name="copies" value="<?php echo $book['copies']; ?>" required min="1">
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="list_books.php" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Book</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>