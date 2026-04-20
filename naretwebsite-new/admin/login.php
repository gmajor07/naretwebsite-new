<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    if (adminLogin($username, $password)) {
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — NARET</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary:       #1558d6;
            --primary-hover: #1248b3;
            --dark-bg:       #0f172a;
            --border-subtle: rgba(21,88,214,0.15);
            --shadow-md:     0 8px 32px rgba(21,88,214,0.14);
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f6ff 0%, #e8f0fe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-wrapper {
            width: 100%;
            max-width: 440px;
            padding: 1.5rem;
        }
        .login-card {
            background: #fff;
            border-radius: 20px;
            border: 1px solid var(--border-subtle);
            box-shadow: var(--shadow-md);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #1558d6, #3b82f6);
            padding: 2rem 2rem 1.75rem;
            text-align: center;
        }
        .login-header .brand-icon {
            width: 52px;
            height: 52px;
            background: rgba(255,255,255,0.2);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.4rem;
            color: #fff;
        }
        .login-header h1 {
            color: #fff;
            font-size: 1.35rem;
            font-weight: 700;
            margin: 0 0 0.25rem;
        }
        .login-header p {
            color: rgba(255,255,255,0.75);
            font-size: 0.85rem;
            margin: 0;
        }
        .login-body {
            padding: 2rem;
        }
        .form-label {
            font-size: 0.83rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.4rem;
        }
        .form-control {
            border-radius: 10px;
            border: 1.5px solid rgba(21,88,214,0.18);
            padding: 0.65rem 1rem;
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s ease;
        }
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(21,88,214,0.13);
        }
        .input-icon-wrapper {
            position: relative;
        }
        .input-icon-wrapper .bi {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 1rem;
            pointer-events: none;
        }
        .input-icon-wrapper .form-control {
            padding-right: 2.4rem;
        }
        .btn-login {
            background: linear-gradient(135deg, var(--primary), #3b82f6);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 0.7rem;
            font-size: 0.95rem;
            font-weight: 600;
            width: 100%;
            letter-spacing: 0.01em;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(21,88,214,0.3);
        }
        .btn-login:hover {
            background: linear-gradient(135deg, var(--primary-hover), #2563eb);
            box-shadow: 0 6px 20px rgba(21,88,214,0.42);
            transform: translateY(-1px);
        }
        .alert-danger {
            background: rgba(220,38,38,0.08);
            border: 1px solid rgba(220,38,38,0.25);
            border-radius: 10px;
            color: #991b1b;
            font-size: 0.875rem;
            padding: 0.65rem 1rem;
        }
        .login-footer {
            text-align: center;
            padding: 0 2rem 1.75rem;
        }
        .login-footer a {
            font-size: 0.83rem;
            color: var(--primary);
            font-weight: 500;
            text-decoration: none;
        }
        .login-footer a:hover { text-decoration: underline; }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.82rem;
            color: #64748b;
        }
        .back-link a { color: var(--primary); font-weight: 500; }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <div class="brand-icon"><i class="bi bi-shield-lock-fill"></i></div>
                <h1>Admin Portal</h1>
                <p>NARET Company Limited</p>
            </div>
            <div class="login-body">
                <?php if (isset($error)): ?>
                <div class="alert alert-danger mb-4" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-icon-wrapper">
                            <input type="text" class="form-control" id="username" name="username" placeholder="Enter username" required>
                            <i class="bi bi-person"></i>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-icon-wrapper">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
                            <i class="bi bi-lock"></i>
                        </div>
                    </div>
                    <button type="submit" class="btn-login">Sign In</button>
                </form>
            </div>
            <div class="login-footer">
                <a href="forgot_password.php">Forgot your password?</a>
            </div>
        </div>
        <div class="back-link">
            <a href="../index.php"><i class="bi bi-arrow-left me-1"></i>Back to website</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
