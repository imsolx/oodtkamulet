<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireAdmin();

$conn = getDBConnection();
$message = '';
$messageType = '';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = 'ลบสินค้าสำเร็จ';
        $messageType = 'success';
    } else {
        $message = 'เกิดข้อผิดพลาดในการลบสินค้า';
        $messageType = 'error';
    }
    $stmt->close();
}

// Get all products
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
    <title>จัดการสินค้า - ระบบแอดมิน</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <section style="padding: 2rem 0;">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2 class="section-title" style="margin: 0;">
                    <span class="title-text">จัดการสินค้า</span>
                </h2>
                <a href="product-add.php" class="btn">
                    <i class="fas fa-plus"></i> เพิ่มสินค้าใหม่
                </a>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <i class="fas fa-<?php echo $messageType === 'success' ? 'check' : 'exclamation'; ?>-circle"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>รูปภาพ</th>
                            <th>ชื่อสินค้า</th>
                            <th>ราคา</th>
                            <th>คงเหลือ</th>
                            <th>วันที่เพิ่ม</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($products)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 3rem; color: var(--text-gray);">
                                    <i class="fas fa-box-open" style="font-size: 3rem; margin-bottom: 1rem; display: block; color: var(--gold-primary);"></i>
                                    ยังไม่มีสินค้า
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <img src="../<?php echo $product['image'] ?: 'assets/images/placeholder.php?text=' . urlencode($product['name']) . '&w=60&h=60'; ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;"
                                         onerror="this.src='../assets/images/placeholder.php?text=<?php echo urlencode($product['name']); ?>&w=60&h=60'">
                                </td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td>฿<?php echo number_format($product['price'], 2); ?></td>
                                <td><?php echo $product['stock']; ?> ชิ้น</td>
                                <td><?php echo date('d/m/Y H:i', strtotime($product['created_at'])); ?></td>
                                <td>
                                    <a href="product-edit.php?id=<?php echo $product['id']; ?>" 
                                       class="btn btn-sm" 
                                       style="margin-right: 0.5rem; padding: 5px 15px;">
                                        <i class="fas fa-edit"></i> แก้ไข
                                    </a>
                                    <a href="?delete=<?php echo $product['id']; ?>" 
                                       onclick="return confirm('ต้องการลบสินค้านี้หรือไม่?')"
                                       class="btn btn-sm" 
                                       style="background: #f44336; padding: 5px 15px;">
                                        <i class="fas fa-trash"></i> ลบ
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 2rem;">
                <a href="index.php" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> กลับไปหน้าแอดมิน
                </a>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>

