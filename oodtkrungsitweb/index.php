<?php
require_once 'config/database.php';
require_once 'config/session.php';

$conn = getDBConnection();
$sql = "SELECT * FROM products ORDER BY created_at DESC LIMIT 8";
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
    <title>ร้านพระเครื่อง อ๊อดทีเค รังสิต - Amulet Shop</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <i class="fas fa-yin-yang"></i>
                <span>ร้านพระเครื่อง อ๊อดทีเค รังสิต</span>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php" class="active">หน้าแรก</a></li>
                <li><a href="products.php">สินค้า</a></li>
                <li><a href="cart.php">
                    <i class="fas fa-shopping-cart"></i>
                    ตะกร้า
                    <?php if (isLoggedIn()): ?>
                        <span class="cart-count" id="cartCount">0</span>
                    <?php endif; ?>
                </a></li>
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <li><a href="admin/index.php">แอดมิน</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php">ออกจากระบบ</a></li>
                <?php else: ?>
                    <li><a href="login.php">เข้าสู่ระบบ</a></li>
                    <li><a href="register.php">สมัครสมาชิก</a></li>
                <?php endif; ?>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title animate-fade-in">ร้านพระเครื่องคุณภาพ</h1>
            <p class="hero-subtitle animate-fade-in-delay">พระเครื่องศักดิ์สิทธิ์ คัดสรรด้วยใจ</p>
            <a href="products.php" class="btn btn-primary animate-fade-in-delay-2">
                <span>ชมสินค้า</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        <div class="hero-decoration">
            <div class="gold-circle circle-1"></div>
            <div class="gold-circle circle-2"></div>
            <div class="gold-circle circle-3"></div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-products">
        <div class="container">
            <h2 class="section-title">
                <span class="title-line"></span>
                <span class="title-text">สินค้าแนะนำ</span>
                <span class="title-line"></span>
            </h2>
            <div class="products-grid">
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
            </div>
            <div class="text-center" style="margin-top: 3rem;">
                <a href="products.php" class="btn btn-outline">ดูสินค้าทั้งหมด</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-yin-yang"></i> ร้านพระเครื่อง</h3>
                    <p>ร้านพระเครื่องคุณภาพ คัดสรรด้วยใจ</p>
                </div>
                <div class="footer-section">
                    <h4>ติดต่อเรา</h4>
                    <p><i class="fas fa-phone"></i> 02-XXX-XXXX</p>
                    <p><i class="fas fa-envelope"></i> info@amulet.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; ©2025 อ๊อดทีเค รังสิต สงวนลิขสิทธิ์</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <?php if (isLoggedIn()): ?>
    <script>
        // Load cart count
        fetch('api/cart-count.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('cartCount').textContent = data.count;
                }
            });
    </script>
    <?php endif; ?>
</body>
</html>

