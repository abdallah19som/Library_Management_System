<?php
session_start();
include 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $user['role'];
            
            log_activity($conn, 'Login', "User $username logged in.");
            
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Invalid username.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Library Management System</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #240b36 0%, #c31432 100%); /* Fallback or deeper gradient */
            background: #1a1a2e; /* Dark Base */
            background-image: linear-gradient(to right bottom, #0f0c29, #302b63, #24243e);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
            color: #fff;
        }

        .login-container {
            position: relative;
            width: 100%;
            max-width: 900px;
            height: 550px;
            background: #16213e;
            border-radius: 30px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            display: flex;
            overflow: hidden;
        }

        /* Left Side (Form) */
        .login-form-side {
            width: 50%;
            padding: 50px;
            background: #1a1a2e;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            z-index: 2;
        }

        /* Right Side (Decorative/Welcome) */
        .login-welcome-side {
            width: 50%;
            background: linear-gradient(135deg, #5b247a 0%, #1bcedf 100%);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #fff;
            padding: 40px;
            z-index: 1;
        }

        /* Overlays/Shapes for Right Side */
        .login-welcome-side::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.1);
        }

        .login-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 40px;
            color: #fff;
        }

        /* Input Styling - Underlined */
        .input-group {
            margin-bottom: 30px;
            position: relative;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
        }
        
        .input-group:focus-within {
            border-bottom: 1px solid #1bcedf;
        }

        .input-group i {
            color: rgba(255,255,255,0.5);
            font-size: 1.2rem;
            margin-right: 15px;
        }

        .form-control {
            background: transparent !important;
            border: none;
            color: #fff !important;
            padding: 10px 0;
            font-size: 1rem;
            box-shadow: none !important;
        }

        .form-control::placeholder {
            color: rgba(255,255,255,0.4);
            font-size: 0.95rem;
        }

        .btn-login {
            background: linear-gradient(90deg, #5b247a 0%, #1bcedf 100%);
            border: none;
            border-radius: 50px;
            padding: 12px;
            font-size: 1rem;
            font-weight: 600;
            color: #fff;
            width: 100%;
            margin-top: 10px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(27, 206, 223, 0.4);
            transition: transform 0.2s;
        }

        .btn-login:hover {
            transform: scale(1.02);
        }

        .forgot-password {
            text-align: center;
            margin-top: 20px;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.5);
        }

        .forgot-password a {
            color: #1bcedf;
            text-decoration: none;
        }

        /* Welcome Text */
        .welcome-text h2 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .welcome-text p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Error Alert */
        .alert-error {
            background: rgba(231, 76, 60, 0.2);
            color: #e74c3c;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 3px solid #e74c3c;
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                height: auto;
                max-width: 400px;
                background: #1a1a2e;
            }
            .login-welcome-side {
                display: none;
            }
            .login-form-side {
                width: 100%;
                padding: 40px;
            }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <!-- Left Side: Login Form -->
        <div class="login-form-side">
            <h1 class="login-title">Login</h1>

            <?php if ($error): ?>
                <div class="alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="input-group">
                    <i class="bi bi-person"></i>
                    <input type="text" class="form-control" name="username" placeholder="Username" required>
                </div>

                <div class="input-group">
                    <i class="bi bi-lock"></i>
                    <input type="password" class="form-control" name="password" placeholder="Password" required>
                </div>

                <button type="submit" class="btn-login">Login</button>

                <div class="forgot-password">
                    <a href="#" style="color: rgba(255,255,255,0.5); font-size: 0.85rem;">Forgot Password?</a>
                </div>
            </form>
        </div>

        <!-- Right Side: Welcome Message -->
        <div class="login-welcome-side">
            <div class="welcome-text">
                <h2>Welcome Back!</h2>
                <p>Already a Member? Please Login</p>
            </div>
            <!-- Optional Shapes/Decoration could go here -->
        </div>
    </div>

</body>
</html>