<?php
session_start();
include 'config.php';
if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}
include 'header.php';

// Safe Get Variables
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// --- Stats Queries ---
$total_books = $conn->query("SELECT SUM(copies) as total FROM books")->fetch_assoc()['total'];
$borrowed_books = $conn->query("SELECT COUNT(*) as count FROM borrow WHERE status = 'borrowed'")->fetch_assoc()['count'];
$available_books = $total_books - $borrowed_books;

// --- Chart Data: Borrowing Trends (Last 6 Months) ---
$months = [];
$borrows_data = [];
for ($i = 5; $i >= 0; $i--) {
    $m = date('M Y', strtotime("-$i months"));
    $months[] = $m;
    $borrows_data[$m] = 0;
}

$trend_query = $conn->query("
    SELECT DATE_FORMAT(borrow_date, '%b %Y') as month, COUNT(*) as count 
    FROM borrow 
    WHERE borrow_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) 
    GROUP BY YEAR(borrow_date), MONTH(borrow_date)
");

while($row = $trend_query->fetch_assoc()) {
    $m_label = date('M Y', strtotime($row['month']));
    if (isset($borrows_data[$m_label])) {
        $borrows_data[$m_label] = $row['count'];
    }
}
$borrows = array_values($borrows_data);

// --- Overdue & Logs ---
$overdue = $conn->query("SELECT br.*, m.name as member_name, b.title as book_title, 
    DATEDIFF(CURDATE(), IFNULL(br.due_date, DATE_ADD(br.borrow_date, INTERVAL 14 DAY))) as days_overdue 
    FROM borrow br 
    JOIN members m ON br.member_id = m.id 
    JOIN books b ON br.book_id = b.id 
    WHERE br.status = 'borrowed' 
    AND (
        (br.due_date IS NOT NULL AND CURDATE() > br.due_date) 
        OR 
        (br.due_date IS NULL AND DATEDIFF(CURDATE(), br.borrow_date) > 14)
    )");
$log_search = isset($_GET['log_search']) ? $_GET['log_search'] : '';
$log_where = "WHERE date(l.created_at) BETWEEN '$start_date' AND '$end_date'";
if ($log_search) {
    $log_where .= " AND (l.action LIKE '%$log_search%' OR l.details LIKE '%$log_search%' OR u.username LIKE '%$log_search%')";
}

$logs_query = "SELECT l.*, u.username FROM activity_logs l LEFT JOIN users u ON l.user_id = u.id $log_where ORDER BY l.created_at DESC LIMIT 10";

// Auto-healing for activity_logs
try {
    $logs = $conn->query($logs_query);
} catch (mysqli_sql_exception $e) {
    if (strpos($e->getMessage(), "doesn't exist") !== false) {
        $conn->query("CREATE TABLE IF NOT EXISTS activity_logs (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT, action VARCHAR(50), details TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL)");
        $logs = $conn->query($logs_query);
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold m-0">Analytics & Reports</h3>
        <p class="text-muted m-0 small">Overview of library performance</p>
    </div>
    <form class="d-flex gap-2 align-items-center bg-white p-2 rounded shadow-sm border" method="GET">
        <input type="date" name="start_date" class="form-control form-control-sm border-0 bg-light" value="<?php echo $start_date; ?>">
        <span class="text-muted small">to</span>
        <input type="date" name="end_date" class="form-control form-control-sm border-0 bg-light" value="<?php echo $end_date; ?>">
        <button type="submit" class="btn btn-sm btn-primary px-3 rounded-pill"><i class="bi bi-filter"></i></button>
        <a href="export_report.php?start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" class="btn btn-sm btn-success px-3 rounded-pill" title="Export CSV"><i class="bi bi-cloud-download"></i></a>
    </form>
</div>

<!-- Charts Section -->
<div class="row g-4 mb-4">
    <!-- Trend Chart -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold">Borrowing Trends</h5>
            </div>
            <div class="card-body">
                <canvas id="trendChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>
    <!-- Status Chart -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold">Collection Status</h5>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <div style="position: relative; width: 100%; max-width: 250px;">
                    <canvas id="statusChart"></canvas>
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center;">
                        <h2 class="mb-0 fw-bold text-dark"><?php echo $total_books; ?></h2>
                        <small class="text-muted text-uppercase" style="font-size: 0.7rem;">Total</small>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-0 text-center pb-4">
                <div class="row g-2">
                    <div class="col-6">
                        <div class="p-2 rounded bg-success bg-opacity-10">
                            <h5 class="mb-0 fw-bold text-success"><?php echo $available_books; ?></h5>
                            <small class="text-success opacity-75">Available</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 rounded bg-warning bg-opacity-10">
                            <h5 class="mb-0 fw-bold text-warning"><?php echo $borrowed_books; ?></h5>
                            <small class="text-warning opacity-75">Borrowed</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Overdue List -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-danger"><i class="bi bi-exclamation-circle-fill me-2"></i>Overdue Books</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Details</th>
                                <th class="text-end pe-4">Days Late</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $overdue->fetch_assoc()): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['book_title']); ?></div>
                                    <div class="small text-muted"><?php echo htmlspecialchars($row['member_name']); ?></div>
                                </td>
                                <td class="text-end pe-4">
                                    <span class="badge bg-danger rounded-pill px-3"><?php echo $row['days_overdue']; ?> days overdue</span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if ($overdue->num_rows == 0): ?>
                            <tr><td colspan="2" class="text-center py-4 text-muted">No overdue books.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Activity Log -->
    <div class="col-lg-6">
         <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="bi bi-activity me-2"></i>Recent Activity</h5>
                <form method="GET" class="d-flex">
                    <input type="hidden" name="start_date" value="<?php echo $start_date; ?>">
                    <input type="hidden" name="end_date" value="<?php echo $end_date; ?>">
                    <div class="input-group input-group-sm">
                        <input type="text" name="log_search" class="form-control" placeholder="Search logs..." value="<?php echo htmlspecialchars($log_search); ?>">
                        <button type="submit" class="btn btn-outline-secondary">Go</button>
                    </div>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Action</th>
                                <th class="text-end pe-4">Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($logs && $logs->num_rows > 0): ?>
                                <?php while ($row = $logs->fetch_assoc()): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="bi bi-circle-fill text-primary" style="font-size: 8px;"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark"><?php echo htmlspecialchars($row['action']); ?></div>
                                                <div class="small text-muted text-truncate" style="max-width: 250px;"><?php echo htmlspecialchars($row['details']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4 text-muted small">
                                        <?php echo date('M d, H:i', strtotime($row['created_at'])); ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="2" class="text-center text-muted py-4">No activity found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Trends Chart
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'Borrows',
                data: <?php echo json_encode($borrows); ?>,
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#667eea',
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { borderDash: [2, 4] } }, x: { grid: { display: false } } }
        }
    });

    // Status Chart
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Available', 'Borrowed'],
            datasets: [{
                data: [<?php echo $available_books; ?>, <?php echo $borrowed_books; ?>],
                backgroundColor: ['#198754', '#ffc107'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            cutout: '80%',
            plugins: { legend: { display: false } }
        }
    });
</script>

<?php include 'footer.php'; ?>