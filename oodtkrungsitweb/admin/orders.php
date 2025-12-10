<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireAdmin();

$conn = getDBConnection();
// Get all cart items grouped by user (simulating orders)
$sql = "SELECT c.id, c.user_id, c.product_id, c.quantity, c.created_at,
               u.username, u.full_name, u.phone,
               p.name as product_name, p.price
        FROM cart c
        JOIN users u ON c.user_id = u.id
        JOIN products p ON c.product_id = p.id
        ORDER BY c.created_at DESC";
$result = $conn->query($sql);
$orders = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการคำสั่งซื้อ - ระบบแอดมิน</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <section style="padding: 2rem 0;">
        <div class="container">
            <div style="margin-bottom: 2rem;">
                <a href="index.php" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> กลับไปหน้าแอดมิน
                </a>
            </div>

            <h2 class="section-title" style="margin-bottom: 2rem;">
                <span class="title-text">จัดการคำสั่งซื้อ (ตะกร้าสินค้า)</span>
            </h2>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>สมาชิก</th>
                            <th>สินค้า</th>
                            <th>จำนวน</th>
                            <th>ราคาต่อชิ้น</th>
                            <th>รวม</th>
                            <th>วันที่เพิ่ม</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 3rem; color: var(--text-gray);">
                                    ยังไม่มีคำสั่งซื้อ
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($order['username']); ?></strong><br>
                                    <small style="color: var(--text-gray);"><?php echo htmlspecialchars($order['full_name']); ?></small><br>
                                    <small style="color: var(--text-gray);"><?php echo htmlspecialchars($order['phone']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($order['product_name']); ?></td>
                                <td><?php echo $order['quantity']; ?></td>
                                <td>฿<?php echo number_format($order['price'], 2); ?></td>
                                <td style="color: var(--gold-light); font-weight: bold;">
                                    ฿<?php echo number_format($order['price'] * $order['quantity'], 2); ?>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>

