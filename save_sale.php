<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit();
}

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !is_array($data) || count($data) === 0) {
    echo json_encode(['success' => false, 'error' => 'No items in cart']);
    exit();
}

$conn = new mysqli("localhost", "root", "", "pos_mini");
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'DB connection failed']);
    exit();
}

$user_id = $_SESSION['user_id'];

// Create a unique receipt group (simple version: user + microtime)
$receipt_group = 'R-' . $user_id . '-' . str_replace('.', '', microtime(true));

$success = true;
$inserted_count = 0;

foreach ($data as $item) {
    $item_name = $item['name'] ?? '';
    $price     = floatval($item['price'] ?? 0);
    $quantity  = intval($item['qty']   ?? 1);
    $total     = $price * $quantity;

    if (empty($item_name) || $price <= 0 || $quantity <= 0) {
        $success = false;
        break;
    }

    $stmt = $conn->prepare("
        INSERT INTO sales 
        (user_id, item_name, price, quantity, total, sale_date, receipt_group) 
        VALUES (?, ?, ?, ?, ?, NOW(), ?)
    ");
    $stmt->bind_param("isdids", $user_id, $item_name, $price, $quantity, $total, $receipt_group);
    
    if (!$stmt->execute()) {
        $success = false;
    } else {
        $inserted_count++;
    }
    $stmt->close();
}

$conn->close();

if ($success && $inserted_count > 0) {
    // Return the receipt_group so JS can pass it to receipt.php
    echo json_encode([
        'success'       => true,
        'receipt_group' => $receipt_group
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to save some items']);
}
?>