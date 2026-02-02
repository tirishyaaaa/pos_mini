<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "pos_mini");
if ($conn->connect_error) {
    die("Database connection failed.");
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'Cashier';
$receipt_group = $_GET['group'] ?? '';

if (empty($receipt_group)) {
    die("<h2>Error: No receipt group specified.</h2>");
}

// Fetch items for this receipt group + user (security)
$stmt = $conn->prepare("
    SELECT item_name, price, quantity, total, sale_date
    FROM sales
    WHERE user_id = ? AND receipt_group = ?
    ORDER BY sale_date ASC
");
$stmt->bind_param("is", $user_id, $receipt_group);
$stmt->execute();
$result = $stmt->get_result();

$items = [];
$grand_total = 0;
$sale_date = '';

while ($row = $result->fetch_assoc()) {
    $items[] = $row;
    $grand_total += $row['total'];
    if (empty($sale_date)) {
        $sale_date = date('F d, Y  h:i A', strtotime($row['sale_date']));
    }
}

$stmt->close();
$conn->close();

if (empty($items)) {
    die("<h2>No items found for this receipt.</h2>");
}

// Optional: tax example (you can remove or make configurable)
$tax_rate = 0.00; // change to 0.12 if needed
$tax = $grand_total * $tax_rate;
$final_total = $grand_total + $tax;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #<?= htmlspecialchars(substr($receipt_group, -8)) ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            margin: 0;
            padding: 0;
            background: #f9f9f9;
            color: #111;
            font-size: 14px;
            line-height: 1.35;
        }
        .receipt {
            width: 380px;
            margin: 20px auto;
            padding: 20px 18px;
            background: white;
            border: 1px dashed #888;
            box-shadow: 0 2px 10px rgba(0,0,0,0.12);
        }
        .store-header {
            text-align: center;
            margin-bottom: 18px;
        }
        .store-header h1 {
            margin: 0;
            font-size: 1.7rem;
            letter-spacing: 0.8px;
        }
        .store-info {
            font-size: 0.9rem;
            color: #444;
        }
        .receipt-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.95rem;
            border-bottom: 1px dashed #aaa;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 4px 0;
        }
        .item { width: 52%; }
        .qty  { width: 12%; text-align: center; }
        .price, .total { width: 18%; text-align: right; }
        .section-total {
            border-top: 1px dashed #444;
            margin-top: 10px;
            padding-top: 8px;
            font-weight: bold;
        }
        .grand {
            font-size: 1.18rem;
            text-align: right;
            margin: 14px 0 20px 0;
        }
        .thankyou {
            text-align: center;
            color: #006400;
            font-size: 1rem;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            font-size: 0.85rem;
            color: #555;
        }
        .btn-area {
            text-align: center;
            margin: 30px 0;
        }
        button {
            padding: 10px 24px;
            margin: 0 12px;
            font-size: 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .print-btn { background: #0066cc; color: white; }
        .close-btn  { background: #666; color: white; }
        @media print {
            body { background: white; }
            .receipt { border: none; box-shadow: none; margin: 0; padding: 12px; width: 100%; }
            .btn-area { display: none; }
        }
    </style>
</head>
<body>

<div class="receipt">

    <div class="store-header">
        <h1>POS-MINI STORE</h1>
        <div class="store-info">
            Mahayahay, Bankal Lapu-Lapu City<br>
            Contact: 0921 567 2587
        </div>
    </div>

    <div class="receipt-meta">
        <div>Receipt: <?= htmlspecialchars(substr($receipt_group, -8)) ?></div>
        <div><?= $sale_date ?></div>
    </div>

    <div style="text-align:center; margin-bottom:10px; font-size:0.95rem;">
        Cashier: <?= htmlspecialchars($username) ?>
    </div>

    <table>
        <thead>
            <tr>
                <th class="item">Item</th>
                <th class="qty">Qty</th>
                <th class="price">Price</th>
                <th class="total">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $row): ?>
            <tr>
                <td class="item"><?= htmlspecialchars($row['item_name']) ?></td>
                <td class="qty"><?= $row['quantity'] ?></td>
                <td class="price">₱<?= number_format($row['price'], 2) ?></td>
                <td class="total">₱<?= number_format($row['total'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="section-total">
        <div style="display:flex; justify-content:space-between;">
            <span>Subtotal:</span>
            <span>₱<?= number_format($grand_total, 2) ?></span>
        </div>
        <?php if ($tax > 0): ?>
        <div style="display:flex; justify-content:space-between;">
            <span>VAT (<?= ($tax_rate * 100) ?>%):</span>
            <span>₱<?= number_format($tax, 2) ?></span>
        </div>
        <?php endif; ?>
    </div>

    <div class="grand">
        TOTAL DUE: ₱<?= number_format($final_total, 2) ?>
    </div>

    <div class="thankyou">
        Thank you for your purchase!<br>
        Come again soon ♡
    </div>

    <div class="footer">
        ───────────────────────────────<br>
        POS-MINI System • <?= date('Y') ?>
    </div>

</div>

<div class="btn-area">
    <button class="print-btn" onclick="window.print()">🖨️ Print Receipt</button>
    <button class="close-btn" onclick="window.close()">✖ Close</button>
</div>

</body>
</html>