<?php
require_once 'config/database.php';
require_once 'config/session.php';

$conn = getDBConnection();
$sql = "SELECT * FROM products ORDER BY created_at DESC";
$result = $conn->query($sql);
$products = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สินค้าทั้งหมด - ร้านพระเครื่อง</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <section class="featured-products" style="padding-top: 3rem;">
        <div class="container">
            <h2 class="section-title">
                <span class="title-line"></span>
                <span class="title-text">สินค้าทั้งหมด</span>
                <span class="title-line"></span>
            </h2>
            <div class="products-grid">
                <?php if (empty($products)): ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
                        <i class="fas fa-box-open" style="font-size: 4rem; color: var(--gold-primary); margin-bottom: 1rem;"></i>
                        <p style="font-size: 1.2rem; color: var(--text-gray);">ยังไม่มีสินค้า</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                    <div class="product-card animate-card">
                        <div class="product-image">
                            <img src="<?php echo $product['image'] ?: 'assets/images/placeholder.php?text=' . urlencode($product['name']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.src='assets/images/placeholder.php?text=<?php echo urlencode($product['name']); ?>'">
                            <div class="product-overlay">
                                <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-sm">ดูรายละเอียด</a>
                            </div>
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-price">฿<?php echo number_format($product['price'], 2); ?></p>
                            <?php if (isLoggedIn()): ?>
                                <button class="btn btn-add-cart" data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-cart-plus"></i> เพิ่มลงตะกร้า
                                </button>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-add-cart">
                                    <i class="fas fa-cart-plus"></i> เพิ่มลงตะกร้า
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
    <?php if (isLoggedIn()): ?>
    <script>
        fetch('api/cart-count.php')
            .then(response => response.json())
            .then(data => {
                if (data.success && document.getElementById('cartCount')) {
                    document.getElementById('cartCount').textContent = data.count;
                }
            });
    </script>
    <?php endif; ?>
</body>
</html>

