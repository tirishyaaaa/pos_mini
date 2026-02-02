<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>POS-MINI | Login</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <style>
        /* Login-page specific styles */
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.25);
            padding: 40px 32px;
            width: 100%;
            max-width: 420px;
            text-align: center;
            animation: fadeInScale 0.7s ease-out;
        }

        .logo-title {
            font-size: 2.4rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #7f8c8d;
            margin-bottom: 32px;
            font-size: 1.05rem;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: #34495e;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #d1d8e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.25s;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 12px;
        }

        .btn-login:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .signup-link {
            margin-top: 24px;
            color: #7f8c8d;
            font-size: 0.95rem;
        }

        .signup-link a {
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        .error {
            color: #e74c3c;
            margin: 12px 0;
            font-size: 0.95rem;
        }

        @keyframes fadeInScale {
            from { opacity: 0; transform: scale(0.92); }
            to   { opacity: 1; transform: scale(1); }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 32px 24px;
            }
            .logo-title {
                font-size: 2.1rem;
            }
        }
    </style>
</head>
<body>

    <div class="login-card">

        <h1 class="logo-title">POS-MINI</h1>
        <p class="subtitle">Login to your mini store dashboard</p>

        <?php if (isset($_GET['error'])): ?>
            <div class="error">Invalid username or password. Please try again.</div>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
            <div style="color: #27ae60; margin: 12px 0;"><?= htmlspecialchars($_GET['success']) ?></div>
        <?php endif; ?>

        <form action="dashboard.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter your username" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <div class="signup-link">
            Don't have an account? <a href="signup.php">Sign Up</a>
        </div>

    </div>

</body>
</html>