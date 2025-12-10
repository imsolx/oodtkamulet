<?php
require_once '../config/database.php';
require_once '../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'กรุณาเข้าสู่ระบบ']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$productId = intval($data['product_id'] ?? 0);
$quantity = intval($data['quantity'] ?? 1);

if ($productId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit();
}

$conn = getDBConnection();
$userId = $_SESSION['user_id'];

// Check if product exists
$stmt = $conn->prepare("SELECT id, stock FROM products WHERE id = ?");

if ($stmt === false) {
    $conn->close();
    echo json_encode(['success' => false, 'message' => 'เกิดข้อผิดพลาด: ' . $conn->error]);
    exit();
}

$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    echo json_encode(['success' => false, 'message' => 'ไม่พบสินค้า']);
    exit();
}

$product = $result->fetch_assoc();
$stmt->close();

// Check if item already in cart
$stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");

if ($stmt === false) {
    $conn->close();
    echo json_encode(['success' => false, 'message' => 'เกิดข้อผิดพลาด: ' . $conn->error]);
    exit();
}

$stmt->bind_param("ii", $userId, $productId);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    // Update quantity
    $cartItem = $result->fetch_assoc();
    $newQuantity = $cartItem['quantity'] + $quantity;
    
    if ($newQuantity > $product['stock']) {
        $stmt->close();
        $conn->close();
        echo json_encode(['success' => false, 'message' => 'สินค้าไม่พอ']);
        exit();
    }
    
    $stmt2 = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    if ($stmt2 !== false) {
        $stmt2->bind_param("ii", $newQuantity, $cartItem['id']);
        $stmt2->execute();
        $stmt2->close();
    }
    $stmt->close();
} else {
    // Add new item
    if ($quantity > $product['stock']) {
        $stmt->close();
        $conn->close();
        echo json_encode(['success' => false, 'message' => 'สินค้าไม่พอ']);
        exit();
    }
    
    $stmt2 = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
    if ($stmt2 !== false) {
        $stmt2->bind_param("iii", $userId, $productId, $quantity);
        $stmt2->execute();
        $stmt2->close();
    }
    $stmt->close();
}

$conn->close();
echo json_encode(['success' => true, 'message' => 'เพิ่มสินค้าลงตะกร้าสำเร็จ']);
?>

