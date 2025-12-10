<?php
require_once 'config/database.php';
require_once 'config/session.php';

if (!isset($_GET['id'])) {
    header('Location: products.php');
    exit();
}

$conn = getDBConnection();
$productId = intval($_GET['id']);
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    $conn->close();
    header('Location: products.php');
    exit();
}

$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();
$product = $result ? $result->fetch_assoc() : null;
$stmt->close();
$conn->close();

if (!$product) {
    header('Location: products.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - ร้านพระเครื่อง</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <section style="padding: 3rem 0;">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: start;" class="product-detail-grid">
                <div class="product-image" style="height: 500px; border-radius: 15px; overflow: hidden;">
                    <img src="<?php echo $product['image'] ?: 'assets/images/placeholder.php?text=' . urlencode($product['name']) . '&w=500&h=500'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='assets/images/placeholder.php?text=<?php echo urlencode($product['name']); ?>&w=500&h=500'">
                </div>
                <div>
                    <h1 style="color: var(--gold-primary); font-size: 2.5rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($product['name']); ?></h1>
                    <p class="product-price" style="font-size: 2rem; margin-bottom: 2rem;">฿<?php echo number_format($product['price'], 2); ?></p>
                    <div style="background: var(--dark-card); padding: 2rem; border-radius: 15px; margin-bottom: 2rem;">
                        <h3 style="color: var(--gold-primary); margin-bottom: 1rem;">รายละเอียดสินค้า</h3>
                        <p style="color: var(--text-gray); line-height: 1.8;"><?php echo nl2br(htmlspecialchars($product['description'] ?: 'ไม่มีรายละเอียด')); ?></p>
                    </div>
                    <div style="margin-bottom: 2rem;">
                        <p style="color: var(--text-gray); margin-bottom: 0.5rem;">คงเหลือ: <strong style="color: var(--gold-light);"><?php echo $product['stock']; ?> ชิ้น</strong></p>
                    </div>
                    <?php if (isLoggedIn()): ?>
                        <button class="btn btn-add-cart" data-product-id="<?php echo $product['id']; ?>" style="width: 100%; padding: 15px; font-size: 1.1rem;">
                            <i class="fas fa-cart-plus"></i> เพิ่มลงตะกร้า
                        </button>
                    <?php else: ?>
                        <a href="login.php" class="btn" style="width: 100%; padding: 15px; font-size: 1.1rem; text-align: center; justify-content: center;">
                            <i class="fas fa-sign-in-alt"></i> เข้าสู่ระบบเพื่อซื้อสินค้า
                        </a>
                    <?php endif; ?>
                    <a href="products.php" style="display: block; text-align: center; margin-top: 1rem; color: var(--gold-light); text-decoration: none;">
                        <i class="fas fa-arrow-left"></i> กลับไปยังสินค้าทั้งหมด
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>

