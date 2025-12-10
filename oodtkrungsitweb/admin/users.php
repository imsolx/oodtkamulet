<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireAdmin();

$conn = getDBConnection();
$sql = "SELECT id, username, email, full_name, phone, role, created_at FROM users ORDER BY created_at DESC";
$result = $conn->query($sql);
$users = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการสมาชิก - ระบบแอดมิน</title>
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
                <span class="title-text">จัดการสมาชิก</span>
            </h2>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ชื่อผู้ใช้</th>
                            <th>อีเมล</th>
                            <th>ชื่อ-นามสกุล</th>
                            <th>เบอร์โทร</th>
                            <th>บทบาท</th>
                            <th>วันที่สมัคร</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 3rem; color: var(--text-gray);">
                                    ยังไม่มีสมาชิก
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($user['phone']); ?></td>
                                <td>
                                    <span style="padding: 5px 10px; border-radius: 5px; background: <?php echo $user['role'] === 'admin' ? 'var(--gold-primary)' : 'var(--dark-card)'; ?>; color: <?php echo $user['role'] === 'admin' ? 'var(--dark-bg)' : 'var(--text-light)'; ?>;">
                                        <?php echo $user['role'] === 'admin' ? 'แอดมิน' : 'สมาชิก'; ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($user['created_at'])); ?></td>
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

