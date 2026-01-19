<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Security Check: Verify user still exists in DB
$current_user_id = $_SESSION['user_id'];
$check_user = $conn->query("SELECT id FROM users WHERE id = $current_user_id");
if ($check_user->num_rows == 0) {
    // User deleted or invalid session
    session_destroy();
    header("Location: login.php?error=session_expired");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --sidebar-width: 280px;
            --primary-bg: #f3f4f6;
            --sidebar-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --accent-color: rgba(255, 255, 255, 0.2);
            --text-color: #333;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--primary-bg);
            margin: 0;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
            min-height: 100vh;
        }

        #sidebar-wrapper {
            min-height: 100vh;
            width: var(--sidebar-width);
            margin-left: 0;
            background: var(--sidebar-bg);
            color: #fff;
            transition: margin 0.25s ease-out;
            position: fixed;
            z-index: 1000;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
        }

        .sidebar-heading {
            padding: 2rem 1.5rem;
            font-size: 1.5rem;
            font-weight: 700;
            text-align: center;
            letter-spacing: 1px;
            background: rgba(0, 0, 0, 0.05);
            color: #fff;
            margin-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .list-group-item {
            background-color: transparent;
            color: rgba(255, 255, 255, 0.8);
            border: none;
            padding: 1rem 2rem;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border-radius: 0 30px 30px 0;
            margin-right: 15px;
        }

        .list-group-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
            padding-left: 2.2rem;
            transform: translateX(5px);
        }

        .list-group-item.active {
            background-color: var(--accent-color);
            color: #fff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px);
            border-left: 5px solid #fff;
        }

        .list-group-item i {
            margin-right: 12px;
            font-size: 1.1rem;
            vertical-align: middle;
            text-align: center;
            width: 25px;
        }

        /* Page Content */
        #page-content-wrapper {
            width: 100%;
            margin-left: var(--sidebar-width);
            padding: 30px;
            transition: margin 0.25s ease-out;
        }

        /* Card Beautification */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            background: #fff;
            margin-bottom: 24px;
            overflow: hidden;
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #f0f0f0;
            padding: 1.5rem;
            font-weight: 700;
            color: #444;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .card-body {
            padding: 2rem;
        }

        /* Table Beautification */
        .table {
            margin-bottom: 0;
            vertical-align: middle;
        }
        
        .table thead th {
            border-bottom: 2px solid #f0f0f0;
            color: #888;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1rem 0.75rem;
        }
        
        .table td {
            color: #555;
            padding: 1rem 0.75rem;
            border-bottom: 1px solid #f9f9f9;
        }

        .btn {
            border-radius: 10px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar-wrapper {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            #page-content-wrapper {
                margin-left: 0;
                padding: 15px;
            }
            #wrapper.toggled #sidebar-wrapper {
                margin-left: 0;
                box-shadow: 0 0 100px rgba(0,0,0,0.5);
            }
            .list-group-item {
                border-radius: 0;
                margin-right: 0;
            }
        }
    </style>
</head>
<body>

<div id="wrapper">
    <!-- Sidebar -->
    <div id="sidebar-wrapper">
        <div class="sidebar-heading">
            <i class="bi bi-book-half"></i> Library System
        </div>
        <div class="list-group list-group-flush mt-3">
            <a href="dashboard.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="list_books.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'list_books.php' ? 'active' : ''; ?>">
                <i class="bi bi-journal-album"></i> Books
            </a>
            <a href="list_members.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'list_members.php' ? 'active' : ''; ?>">
                <i class="bi bi-people"></i> Members
            </a>
            <a href="list_borrows.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'list_borrows.php' ? 'active' : ''; ?>">
                <i class="bi bi-arrow-left-right"></i> Circulation
            </a>
            <a href="list_reservations.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'list_reservations.php' ? 'active' : ''; ?>">
                <i class="bi bi-calendar-check"></i> Reservations
            </a>
            <a href="list_fines.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'list_fines.php' ? 'active' : ''; ?>">
                <i class="bi bi-cash-coin"></i> Fines
            </a>
            
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <div class="sidebar-heading mt-3 mb-1" style="font-size: 0.8rem; text-transform: uppercase; color: rgba(255,255,255,0.4); padding-bottom: 0;">Admin</div>
            <a href="list_users.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'list_users.php' ? 'active' : ''; ?>">
                <i class="bi bi-person-badge"></i> Users
            </a>
            <a href="reports.php" class="list-group-item list-group-item-action <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>">
                <i class="bi bi-graph-up"></i> Reports
            </a>
            <?php endif; ?>

            <a href="logout.php" class="list-group-item list-group-item-action mt-5 text-danger">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
    <!-- /#sidebar-wrapper -->

    <!-- Page Content -->
    <div id="page-content-wrapper">
        <!-- New Top Navbar for Mobile Toggle & User Info -->
        <nav class="navbar navbar-expand-lg navbar-light bg-transparent py-4 px-4">
            <div class="d-flex align-items-center">
                <button class="btn btn-light shadow-sm me-3 d-md-none" id="menu-toggle">
                    <i class="bi bi-list"></i>
                </button>
                <h2 class="fs-2 m-0 text-dark fw-bold">
                    <?php 
                        $pageName = basename($_SERVER['PHP_SELF'], ".php");
                        echo ucfirst(str_replace("_", " ", $pageName));
                    ?>
                </h2>
            </div>
            <button class="navbar-toggler" type="button" id="menu-toggle">
            <span class="navbar-toggler-icon"></span>
        </button>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="profile.php">Profile</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger" href="logout.php">Logout</a>
                    </div>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container-fluid px-4 mt-4">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?php echo $_SESSION['success']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
            <!-- Content starts here -->