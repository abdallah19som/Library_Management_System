<?php
session_start();
include 'config.php';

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
        $stmt = $conn->prepare("INSERT INTO books (title, author, genre, published_year, copies) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssii", $title, $author, $genre, $published_year, $copies);
        
        if ($stmt->execute()) {
            log_activity($conn, 'Add Book', "Added book: $title");
            header("Location: list_books.php");
            $_SESSION['success'] = "Book added successfully!";
            exit();
        } else {
            $error = "Error adding book: " . $conn->error;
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
                <h5 class="mb-0 fw-bold"><i class="bi bi-book text-primary me-2"></i>Add New Book</h5>
            </div>
            <div class="card-body p-4">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Author</label>
                        <input type="text" class="form-control" name="author" pattern="[A-Za-z\s\.]+" title="Only letters, spaces, and dots allowed" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Genre</label>
                            <input type="text" class="form-control" name="genre">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Published Year</label>
                            <input type="number" class="form-control" name="published_year" min="1000" max="<?php echo date('Y'); ?>">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Copies</label>
                        <input type="number" class="form-control" name="copies" required min="1">
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="list_books.php" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Add Book</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>