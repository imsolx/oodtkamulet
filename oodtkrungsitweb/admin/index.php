<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireAdmin();

$conn = getDBConnection();

// Get statistics
$stats = [];
$result = $conn->query("SELECT COUNT(*) as total FROM products");
$stats['products'] = ($result && $row = $result->fetch_assoc()) ? $row['total'] : 0;

$result = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'user'");
$stats['users'] = ($result && $row = $result->fetch_assoc()) ? $row['total'] : 0;

$result = $conn->query("SELECT COUNT(*) as total FROM cart");
$stats['cart_items'] = ($result && $row = $result->fetch_assoc()) ? $row['total'] : 0;

$result = $conn->query("SELECT SUM(p.price * c.quantity) as total FROM cart c JOIN products p ON c.product_id = p.id");
$row = ($result) ? $result->fetch_assoc() : null;
$stats['total_value'] = ($row && isset($row['total'])) ? $row['total'] : 0;

$conn->close();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการแอดมิน - ร้านพระเครื่อง</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-container {
            padding: 2rem 0;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        .stat-card {
            background: var(--dark-card);
            padding: 2rem;
            border-radius: 15px;
            border: 2px solid var(--gold-primary);
            text-align: center;
            box-shadow: var(--shadow-gold);
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card i {
            font-size: 3rem;
            color: var(--gold-primary);
            margin-bottom: 1rem;
        }
        .stat-card h3 {
            font-size: 2.5rem;
            color: var(--gold-light);
            margin-bottom: 0.5rem;
        }
        .stat-card p {
            color: var(--text-gray);
        }
        .admin-menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }
        .admin-menu-item {
            background: var(--dark-card);
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            text-decoration: none;
            color: var(--text-light);
            border: 2px solid transparent;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }
        .admin-menu-item:hover {
            border-color: var(--gold-primary);
            transform: translateY(-5px);
            box-shadow: var(--shadow-gold);
        }
        .admin-menu-item i {
            font-size: 3rem;
            color: var(--gold-primary);
        }
    </style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <section class="admin-container">
        <div class="container">
            <h2 class="section-title">
                <span class="title-line"></span>
                <span class="title-text">ระบบจัดการแอดมิน</span>
                <span class="title-line"></span>
            </h2>

            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-box"></i>
                    <h3><?php echo $stats['products']; ?></h3>
                    <p>สินค้าทั้งหมด</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h3><?php echo $stats['users']; ?></h3>
                    <p>สมาชิกทั้งหมด</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-shopping-cart"></i>
                    <h3><?php echo $stats['cart_items']; ?></h3>
                    <p>รายการในตะกร้า</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-money-bill-wave"></i>
                    <h3>฿<?php echo number_format($stats['total_value'], 2); ?></h3>
                    <p>มูลค่ารวม</p>
                </div>
            </div>

            <div class="admin-menu">
                <a href="products.php" class="admin-menu-item">
                    <i class="fas fa-box-open"></i>
                    <span>จัดการสินค้า</span>
                </a>
                <a href="users.php" class="admin-menu-item">
                    <i class="fas fa-users-cog"></i>
                    <span>จัดการสมาชิก</span>
                </a>
                <a href="orders.php" class="admin-menu-item">
                    <i class="fas fa-clipboard-list"></i>
                    <span>จัดการคำสั่งซื้อ</span>
                </a>
                <a href="change-password.php" class="admin-menu-item">
                    <i class="fas fa-key"></i>
                    <span>เปลี่ยนรหัสผ่าน</span>
                </a>
                <a href="../index.php" class="admin-menu-item">
                    <i class="fas fa-home"></i>
                    <span>กลับหน้าแรก</span>
                </a>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>

