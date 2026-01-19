<?php
session_start();
include 'config.php';

if ($_SESSION['role'] != 'admin') {
    exit('Access Denied');
}

$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="library_report_' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'w');

// Header Row
fputcsv($output, ['Report Period:', $start_date, 'to', $end_date]);
fputcsv($output, []); // Empty line

// 1. Summary Stats
$total_books = $conn->query("SELECT SUM(copies) as total FROM books")->fetch_assoc()['total'];
$borrowed_books = $conn->query("SELECT COUNT(*) as count FROM borrow WHERE status = 'borrowed'")->fetch_assoc()['count'];

fputcsv($output, ['--- Summary Statistics ---']);
fputcsv($output, ['Metric', 'Count']);
fputcsv($output, ['Total Books', $total_books]);
fputcsv($output, ['Borrowed Books', $borrowed_books]);
fputcsv($output, ['Available Books', $total_books - $borrowed_books]);
fputcsv($output, []);

// 2. Activity Logs
fputcsv($output, ['--- Activity Logs ---']);
fputcsv($output, ['Date', 'User', 'Action', 'Details']);

$logs_query = "SELECT l.created_at, u.username, l.action, l.details 
               FROM activity_logs l 
               LEFT JOIN users u ON l.user_id = u.id 
               WHERE date(l.created_at) BETWEEN '$start_date' AND '$end_date' 
               ORDER BY l.created_at DESC";
$result = $conn->query($logs_query);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['created_at'], 
        $row['username'], 
        $row['action'], 
        $row['details']
    ]);
}

// Log that the report was exported
log_activity($conn, 'Export', "Exported report CSV for range $start_date to $end_date");

fclose($output);
exit();
?>
