<nav class="navbar">
    <div class="container">
        <div class="nav-brand">
            <i class="fas fa-yin-yang"></i>
            <a href="../index.php" style="color: inherit; text-decoration: none;">ร้านพระเครื่อง อ๊อดทีเค รังสิต</a>
        </div>
        <ul class="nav-menu">
            <li><a href="../index.php" <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : ''; ?>>หน้าแรก</a></li>
            <li><a href="../products.php" <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'class="active"' : ''; ?>>สินค้า</a></li>

            <!-- ตะกร้าสินค้า: เฉพาะลูกค้าทั่วไป (ไม่ใช่แอดมิน) -->
            <?php if (isLoggedIn() && !isAdmin()): ?>
                <li>
                    <a href="../cart.php" <?php echo basename($_SERVER['PHP_SELF']) == 'cart.php' ? 'class="active"' : ''; ?>>
                        <i class="fas fa-shopping-cart"></i>
                        ตะกร้าสินค้า
                        <span class="cart-count" id="cartCount">0</span>
                    </a>
                </li>
            <?php endif; ?>

            <!-- คำสั่งซื้อ: เฉพาะแอดมินเท่านั้น -->
            <?php if (isAdmin()): ?>
                <li>
                    <a href="orders.php" <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'class="active"' : ''; ?>>
                        <i class="fas fa-clipboard-list"></i>
                        คำสั่งซื้อ
                    </a>
                </li>
            <?php endif; ?>

            <!-- เมนูแอดมิน + ออกจากระบบ -->
            <?php if (isLoggedIn()): ?>
                <?php if (isAdmin()): ?>
                    <li><a href="index.php" <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : ''; ?>>แอดมิน</a></li>
                <?php endif; ?>
                <li><a href="../logout.php">ออกจากระบบ</a></li>
            <?php else: ?>
                <li><a href="../login.php">เข้าสู่ระบบ</a></li>
                <li><a href="../register.php">สมัครสมาชิก</a></li>
            <?php endif; ?>
        </ul>
        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</nav>