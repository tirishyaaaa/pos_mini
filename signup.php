<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$message = '';
$message_type = 'error'; // 'error' or 'success'

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (empty($username) || empty($password)) {
        $message = "Username and password are required.";
    } elseif ($password !== $password_confirm) {
        $message = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters long.";
    } else {
        $conn = new mysqli("localhost", "root", "", "pos_mini");

        if ($conn->connect_error) {
            $message = "Database connection failed.";
        } else {
            // Check if username already exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $message = "Username already exists. Please choose another.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $insert_stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
                $insert_stmt->bind_param("ss", $username, $hashed_password);

                if ($insert_stmt->execute()) {
                    $message = "Account created successfully! Please <a href='index.php'>login</a>.";
                    $message_type = 'success';
                    // Optional: auto-login here or redirect
                    // header("Location: index.php?success=Account created! Please login.");
                    // exit();
                } else {
                    $message = "Error creating account. Please try again.";
                }
                $insert_stmt->close();
            }
            $stmt->close();
            $conn->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>POS-MINI | Sign Up</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <style>
        /* Same base as login page */
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .signup-card {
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

        .btn-signup {
            width: 100%;
            padding: 14px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 16px;
        }

        .btn-signup:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }

        .login-link {
            margin-top: 24px;
            color: #7f8c8d;
            font-size: 0.95rem;
        }

        .login-link a {
            color: #28a745;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .message {
            padding: 12px;
            border-radius: 8px;
            margin: 16px 0;
            font-size: 0.95rem;
        }

        .message.error {
            background: #fee2e2;
            color: #991b1b;
        }

        .message.success {
            background: #ecfdf5;
            color: #065f46;
        }

        @keyframes fadeInScale {
            from { opacity: 0; transform: scale(0.92); }
            to   { opacity: 1; transform: scale(1); }
        }

        @media (max-width: 480px) {
            .signup-card {
                padding: 32px 24px;
            }
            .logo-title {
                font-size: 2.1rem;
            }
        }
    </style>
</head>
<body>

    <div class="signup-card">

        <h1 class="logo-title">POS-MINI</h1>
        <p class="subtitle">Create your mini store account</p>

        <?php if (!empty($message)): ?>
            <div class="message <?= $message_type ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    placeholder="Choose a username" 
                    value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" 
                    required 
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="At least 6 characters" 
                    required
                >
            </div>

            <div class="form-group">
                <label for="password_confirm">Confirm Password</label>
                <input 
                    type="password" 
                    id="password_confirm" 
                    name="password_confirm" 
                    placeholder="Re-enter password" 
                    required
                >
            </div>

            <button type="submit" class="btn-signup">Create Account</button>
        </form>

        <div class="login-link">
            Already have an account? <a href="index.php">Login here</a>
        </div>

    </div>

</body>
</html>