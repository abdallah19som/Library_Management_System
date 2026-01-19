<?php
session_start();
include 'config.php';
include 'header.php';

// Search and Filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$genre_filter = isset($_GET['genre']) ? $_GET['genre'] : '';

$where_clauses = [];
if ($search) {
    $where_clauses[] = "(b.title LIKE '%$search%' OR b.author LIKE '%$search%' OR b.genre LIKE '%$search%')";
}
if ($genre_filter) {
    $where_clauses[] = "b.genre = '$genre_filter'";
}

$having_clause = "";
if (count($where_clauses) > 0) {
    // For the main query, these conditions should be in the HAVING clause because of GROUP BY
    // Or, if they are on `b` columns, they can be in WHERE before GROUP BY.
    // Let's put them in WHERE for `b` columns, which is more efficient.
    $where_sql_for_main_query = "WHERE " . implode(' AND ', $where_clauses);
} else {
    $where_sql_for_main_query = "";
}

// Get Data
$query = "SELECT b.*, (b.copies - COUNT(br.id)) as available FROM books b LEFT JOIN borrow br ON b.id = br.book_id AND br.status = 'borrowed' $where_sql_for_main_query GROUP BY b.id";
$result = $conn->query($query);

// Get Genres for Dropdown
$genres_result = $conn->query("SELECT DISTINCT genre FROM books WHERE genre IS NOT NULL AND genre != '' ORDER BY genre ASC");
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-journal-album text-primary me-2"></i>Books Management</h5>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <?php if($search): ?><input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>"><?php endif; ?>
                <select name="genre" class="form-select form-select-sm" onchange="this.form.submit()" style="max-width: 150px;">
                    <option value="">All Genres</option>
                    <?php while($g = $genres_result->fetch_assoc()): ?>
                        <option value="<?php echo htmlspecialchars($g['genre']); ?>" <?php echo ($genre_filter == $g['genre']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($g['genre']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </form>
            <form method="GET" class="d-flex">
                <?php if($genre_filter): ?><input type="hidden" name="genre" value="<?php echo htmlspecialchars($genre_filter); ?>"><?php endif; ?>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-outline-secondary">Go</button>
                </div>
            </form>
            <a href="add_book.php" class="btn btn-sm btn-primary d-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i> Add New
            </a>
        </div>
    </div>
    <div class="card-body">
        
        <!-- The old search form is replaced by the new forms in the header -->

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Genre</th>
                        <th>Year</th>
                        <th class="text-center">Copies</th>
                        <th class="text-center">Available</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><span class="text-muted">#<?php echo $row['id']; ?></span></td>
                        <td class="fw-medium"><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo htmlspecialchars($row['author']); ?></td>
                        <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($row['genre']); ?></span></td>
                        <td><?php echo $row['published_year']; ?></td>
                        <td class="text-center"><?php echo $row['copies']; ?></td>
                        <td class="text-center">
                            <?php if($row['available'] > 0): ?>
                                <span class="badge bg-success bg-opacity-10 text-success"><?php echo $row['available']; ?></span>
                            <?php else: ?>
                                <span class="badge bg-danger bg-opacity-10 text-danger">Out of Stock</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="edit_book.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light text-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            <a href="delete_book.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light text-danger" onclick="return confirm('Are you sure?')" title="Delete"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if ($result->num_rows == 0): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">No books found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>