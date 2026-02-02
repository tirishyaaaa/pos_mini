<?php
session_start();

// Show PHP errors during development (remove or comment out in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

$error = '';

// ────────────────────────────────────────────────
// Handle login form submission
// ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $conn = new mysqli("localhost", "root", "", "pos_mini");

    if ($conn->connect_error) {
        $error = "Database connection failed.";
    } else {
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($id, $hashed_password);

        if ($stmt->fetch() && password_verify($password, $hashed_password)) {
            // Login success
            $_SESSION['user_id']   = $id;
            $_SESSION['username']  = $username;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password.";
        }

        $stmt->close();
        $conn->close();
    }
}

// ────────────────────────────────────────────────
// If already logged in → show dashboard
// If not logged in → show login form
// ────────────────────────────────────────────────
if (!isset($_SESSION['user_id'])) {
    // ── LOGIN PAGE ───────────────────────────────────────
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS-MINI | Login</title>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.25);
            padding: 40px 32px;
            width: 100%;
            max-width: 420px;
            text-align: center;
        }
        h1 { color: #2c3e50; margin: 0 0 8px 0; font-size: 2.4rem; }
        .subtitle { color: #7f8c8d; margin-bottom: 28px; font-size: 1.05rem; }
        .form-group { margin-bottom: 20px; text-align: left; }
        label { display: block; margin-bottom: 6px; font-weight: 500; color: #34495e; }
        input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #d1d8e0;
            border-radius: 8px;
            font-size: 1rem;
        }
        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.2);
        }
        button {
            width: 100%;
            padding: 14px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover { background: #218838; }
        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin: 16px 0;
        }
        .link { margin-top: 24px; color: #7f8c8d; font-size: 0.95rem; }
        .link a { color: #667eea; font-weight: 600; text-decoration: none; }
        .link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="card">
        <h1>POS-MINI</h1>
        <p class="subtitle">Login to your mini store dashboard</p>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter username" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter password" required>
            </div>

            <button type="submit">Login</button>
        </form>

        <div class="link">
            Don't have an account? <a href="signup.php">Sign Up</a>
        </div>
    </div>

</body>
</html>
<?php
    exit; // ← very important - stop execution here
}

// ── DASHBOARD ──────────────────────────────────────────
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>POS-MINI | Dashboard</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <style>
        body {
            background: #f0f4f8;
            color: #2d3748;
            min-height: 100vh;
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        header {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.2rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        header h1 { font-size: 1.8rem; margin: 0; }
        .user-info { font-size: 1.05rem; }
        .logout-link { color: #fed7d7; font-weight: 600; text-decoration: none; }
        .logout-link:hover { color: white; }
        .container {
            max-width: 1100px;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
        }
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        h2.section-title {
            color: #4a5568;
            margin-bottom: 1.4rem;
            font-size: 1.5rem;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 0.6rem;
        }
        .input-row {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.2rem;
        }
        .input-row input {
            flex: 1;
            min-width: 140px;
            padding: 12px;
            border: 1px solid #d1d8e0;
            border-radius: 6px;
        }
        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .btn {
            padding: 0.8rem 1.6rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s;
        }
        .btn-primary    { background: #3182ce; color: white; }
        .btn-primary:hover    { background: #2b6cb0; transform: translateY(-2px); }
        .btn-success    { background: #38a169; color: white; }
        .btn-success:hover    { background: #2f855a; transform: translateY(-2px); }
        .btn-danger     { background: #e53e3e; color: white; }
        .btn-danger:hover     { background: #c53030; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
        }
        th, td {
            padding: 0.9rem 1rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        th { background: #edf2f7; color: #4a5568; font-weight: 600; }
        tfoot td { font-weight: 700; font-size: 1.15rem; background: #f7fafc; }
        .grand-total { color: #2f855a; font-size: 1.4rem; }
        @media (max-width: 768px) {
            .input-row { flex-direction: column; }
            header { flex-direction: column; gap: 1rem; text-align: center; }
        }
    </style>
</head>
<body>

    <header>
        <h1>POS-MINI</h1>
        <div class="user-info">
            Welcome, <strong><?= htmlspecialchars($username) ?></strong> •
            <a href="logout.php" class="logout-link">Logout</a>
        </div>
    </header>

    <div class="container">
        <div class="card">
            <h2 class="section-title">Record a New Sale</h2>

            <form id="saleForm" onsubmit="return false;">
                <div class="input-row">
                    <input type="text" id="itemName" placeholder="Item Name" required autofocus>
                    <input type="number" id="price" placeholder="Price (₱)" step="0.01" min="0.01" required>
                    <input type="number" id="quantity" placeholder="Quantity" min="1" value="1" required>
                </div>

                <div class="action-buttons">
                    <button type="button" class="btn btn-primary" onclick="addToCart()">Add to Cart</button>
                    <button type="button" class="btn btn-danger" onclick="clearCart()">Clear Cart</button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2 class="section-title">Current Cart</h2>

            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="cartBody"></tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align:right;">Grand Total:</td>
                        <td class="grand-total">₱<span id="grandTotal">0.00</span></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>

            <div style="text-align: center; margin-top: 2rem;">
                <button class="btn btn-success" style="font-size:1.1rem; padding:1rem 2.5rem;" onclick="recordSale()">
                    Record Sale & Print Receipt
                </button>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // Optional: keep focus on item name
        document.getElementById('itemName')?.focus();
    </script>

</body>
</html>
<?php
// End of file