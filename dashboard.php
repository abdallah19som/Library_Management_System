<?php
session_start();
include 'config.php';
include 'header.php';

// Get Stats
// Get Stats
$total_books = $conn->query("SELECT COUNT(*) as count FROM books")->fetch_assoc()['count'];
$total_members = $conn->query("SELECT COUNT(*) as count FROM members")->fetch_assoc()['count'];
$active_reservations = $conn->query("SELECT COUNT(*) as count FROM reservations WHERE status = 'active'")->fetch_assoc()['count'];
$unpaid_fines = $conn->query("SELECT SUM(amount) as total FROM fines WHERE status = 'unpaid'")->fetch_assoc()['total'] ?? 0;
$paid_fines = $conn->query("SELECT SUM(amount) as total FROM fines WHERE status = 'paid'")->fetch_assoc()['total'] ?? 0;

// Get Genre Stats for Chart
$genre_query = $conn->query("SELECT genre, COUNT(*) as count FROM books GROUP BY genre");
$genres = [];
$genre_counts = [];
while($row = $genre_query->fetch_assoc()) {
    $genres[] = $row['genre'];
    $genre_counts[] = $row['count'];
}

// Get Recent Activity
$activity_query = $conn->query("SELECT br.*, m.name as member_name, b.title as book_title FROM borrow br JOIN members m ON br.member_id = m.id JOIN books b ON br.book_id = b.id ORDER BY br.id ASC LIMIT 5");
?>


<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm h-100 border-0 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.85rem;">Total Books</p>
                        <h2 class="mb-0 fw-bold"><?php echo $total_books; ?></h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="bi bi-book fs-3"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="badge bg-success bg-opacity-10 text-success"><i class="bi bi-arrow-up"></i> +2.5%</span>
                    <span class="text-muted small ms-1">since last month</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm h-100 border-0 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.85rem;">Reservations</p>
                        <h2 class="mb-0 fw-bold"><?php echo $active_reservations; ?></h2>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                        <i class="bi bi-calendar-event fs-3"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-muted small">Active holds</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm h-100 border-0 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.85rem;">Unpaid Fines</p>
                        <h2 class="mb-0 fw-bold">$<?php echo number_format($unpaid_fines, 2); ?></h2>
                    </div>
                    <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                        <i class="bi bi-cash-stack fs-3"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-muted small">Outstanding dues</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm h-100 border-0 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.85rem;">Members</p>
                        <h2 class="mb-0 fw-bold"><?php echo $total_members; ?></h2>
                    </div>
                    <div class="bg-info bg-opacity-10 text-info rounded-3 p-3">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="d-flex text-muted small">
                        <div class="me-2"><i class="bi bi-circle-fill text-success" style="font-size: 6px; vertical-align: middle;"></i> Active</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3"> <!-- Paid Fines Card -->
        <div class="card shadow-sm h-100 border-0 overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.85rem;">Paid Fines</p>
                        <h2 class="mb-0 fw-bold">$<?php echo number_format($paid_fines, 2); ?></h2>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="bi bi-check-circle-fill fs-3"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-muted small">Collected revenue</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts & Activity -->
<div class="row g-4">
    <!-- Recent Activity -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Recent Borrowings</h5>
                <a href="list_borrows.php" class="btn btn-sm btn-light text-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Member</th>
                                <th>Book</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $activity_query->fetch_assoc()): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm rounded-circle bg-light d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                            <span class="text-primary fw-bold" style="font-size: 0.8rem;"><?php echo substr($row['member_name'], 0, 1); ?></span>
                                        </div>
                                        <div>
                                            <h6 class="mb-0" style="font-size: 0.9rem;"><?php echo htmlspecialchars($row['member_name']); ?></h6>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($row['book_title']); ?></td>
                                <td>
                                    <?php if($row['status'] == 'borrowed'): ?>
                                        <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3">Borrowed</span>
                                    <?php else: ?>
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Returned</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4 text-muted small">
                                    <?php echo date('M d, Y', strtotime($row['borrow_date'])); ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if($activity_query->num_rows == 0): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">No recent activity</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Genre Chart -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Books by Genre</h5>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="genreChart" style="max-height: 250px;"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('genreChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($genres); ?>,
            datasets: [{
                data: <?php echo json_encode($genre_counts); ?>,
                backgroundColor: [
                    '#667eea', '#764ba2', '#ff9a9e', '#fecfef', '#a18cd1', '#fbc2eb'
                ],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: {
                            family: "'Poppins', sans-serif",
                            size: 11
                        }
                    }
                }
            },
            cutout: '70%',
        }
    });
</script>

<?php include 'footer.php'; ?>