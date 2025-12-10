<?php
require_once 'config/database.php';
require_once 'config/session.php';
requireLogin();

$conn = getDBConnection();
$userId = $_SESSION['user_id'];

// Handle remove from cart
if (isset($_GET['remove']) && is_numeric($_GET['remove'])) {
    $cartId = intval($_GET['remove']);
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    
    if ($stmt !== false) {
        $stmt->bind_param("ii", $cartId, $userId);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: cart.php');
    exit();
}

// Handle update quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $cartId => $quantity) {
        $cartId = intval($cartId);
        $quantity = intval($quantity);
        if ($quantity > 0) {
            $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
            if ($stmt !== false) {
                $stmt->bind_param("iii", $quantity, $cartId, $userId);
                $stmt->execute();
                $stmt->close();
            }
        }
    }
    header('Location: cart.php');
    exit();
}

// Get cart items
$sql = "SELECT c.id, c.quantity, p.id as product_id, p.name, p.price, p.image 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$cartItems = [];
$total = 0;

if ($stmt !== false) {
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $row['subtotal'] = $row['price'] * $row['quantity'];
            $total += $row['subtotal'];
            $cartItems[] = $row;
        }
    }
    
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตะกร้าสินค้า - ร้านพระเครื่อง</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <section style="padding: 3rem 0; min-height: 80vh;">
        <div class="container">
            <h2 class="section-title">
                <span class="title-line"></span>
                <span class="title-text">ตะกร้าสินค้า</span>
                <span class="title-line"></span>
            </h2>
            
            <?php if (empty($cartItems)): ?>
                <div style="text-align: center; padding: 5rem 2rem;">
                    <i class="fas fa-shopping-cart" style="font-size: 5rem; color: var(--gold-primary); margin-bottom: 2rem; opacity: 0.5;"></i>
                    <h3 style="color: var(--text-gray); margin-bottom: 1rem;">ตะกร้าของคุณว่างเปล่า</h3>
                    <a href="products.php" class="btn">
                        <i class="fas fa-shopping-bag"></i> ไปช้อปปิ้ง
                    </a>
                </div>
            <?php else: ?>
                <form method="POST" action="cart.php">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>รูปภาพ</th>
                                    <th>ชื่อสินค้า</th>
                                    <th>ราคา</th>
                                    <th>จำนวน</th>
                                    <th>รวม</th>
                                    <th>ลบ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $item): ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo $item['image'] ?: 'assets/images/placeholder.php?text=' . urlencode($item['name']) . '&w=80&h=80'; ?>" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                                             style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;"
                                             onerror="this.src='assets/images/placeholder.php?text=<?php echo urlencode($item['name']); ?>&w=80&h=80'">
                                    </td>
                                    <td>
                                        <a href="product-detail.php?id=<?php echo $item['product_id']; ?>" 
                                           style="color: var(--gold-primary); text-decoration: none;">
                                            <?php echo htmlspecialchars($item['name']); ?>
                                        </a>
                                    </td>
                                    <td>฿<?php echo number_format($item['price'], 2); ?></td>
                                    <td>
                                        <input type="number" 
                                               name="quantity[<?php echo $item['id']; ?>]" 
                                               value="<?php echo $item['quantity']; ?>" 
                                               min="1" 
                                               style="width: 60px; padding: 8px; background: var(--dark-bg); border: 2px solid var(--gold-primary); border-radius: 5px; color: var(--text-light);">
                                    </td>
                                    <td style="color: var(--gold-light); font-weight: bold;">
                                        ฿<?php echo number_format($item['subtotal'], 2); ?>
                                    </td>
                                    <td>
                                        <a href="cart.php?remove=<?php echo $item['id']; ?>" 
                                           onclick="return confirm('ต้องการลบสินค้านี้ออกจากตะกร้าหรือไม่?')"
                                           style="color: #f44336; text-decoration: none; font-size: 1.2rem;">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" style="text-align: right; font-weight: bold; font-size: 1.2rem;">รวมทั้งหมด:</td>
                                    <td colspan="2" style="color: var(--gold-primary); font-weight: bold; font-size: 1.5rem;">
                                        ฿<?php echo number_format($total, 2); ?>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem;">
                        <a href="products.php" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i> กลับไปช้อปปิ้ง
                        </a>
                        <button type="submit" name="update_cart" class="btn btn-outline">
                            <i class="fas fa-sync"></i> อัปเดตตะกร้า
                        </button>
                        <button type="button" class="btn" onclick="alert('ระบบชำระเงินจะพัฒนาต่อไป')">
                            <i class="fas fa-credit-card"></i> ชำระเงิน
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>

