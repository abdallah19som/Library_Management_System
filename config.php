<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'library_management');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Activity Logging Helper
function log_activity($conn, $action, $details = '') {
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        
        // Wrap in try-catch to prevent foreign key errors if user is deleted but session remains
        try {
            $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $user_id, $action, $details);
            $stmt->execute();
            $stmt->close();
        } catch (Throwable $e) {
            // Silently fail logging if user_id is invalid/deleted to not break the app flow
        }
    }
}
?>