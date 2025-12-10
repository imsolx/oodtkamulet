<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireAdmin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
  
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        $error = 'กรุณากรอกข้อมูลให้ครบถ้วน';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'รหัสผ่านใหม่ไม่ตรงกัน';
    } elseif (strlen($newPassword) < 6) {
        $error = 'รหัสผ่านใหม่ต้องมีอย่างน้อย 6 ตัวอักษร';
    } else {
        try {
            $conn = getDBConnection();
            $userId = $_SESSION['user_id'];
          
            // 1. ตรวจสอบรหัสผ่านปัจจุบัน
            $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();  // ย้ายมาที่นี่ ก่อนปิด stmt!
                
                if (password_verify($currentPassword, $user['password'])) {
                    // 2. อัปเดตรหัสผ่านใหม่
                    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
                    $stmt2 = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt2->bind_param("si", $newHash, $userId);
                   
                    if ($stmt2->execute()) {
                        $success = 'เปลี่ยนรหัสผ่านสำเร็จ! กรุณาเข้าสู่ระบบใหม่';
                    } else {
                        $error = 'เกิดข้อผิดพลาดในการบันทึกข้อมูล';
                    }
                    $stmt2->close();
                } else {
                    $error = 'รหัสผ่านปัจจุบันไม่ถูกต้อง';
                }
            } else {
                $error = 'ไม่พบข้อมูลผู้ใช้';
            }
            
            $stmt->close();     // ย้ายมาปิดทีหลัง
            $conn->close();
            
        } catch (Exception $e) {
            $error = 'เกิดข้อผิดพลาด: ' . htmlspecialchars($e->getMessage());
            error_log($e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เปลี่ยนรหัสผ่าน - แอดมิน</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <section style="padding: 3rem 0; min-height: 80vh;">
        <div class="container">
            <div class="form-container" style="max-width: 500px;">
                <h2 class="form-title">
                    <i class="fas fa-key"></i> เปลี่ยนรหัสผ่าน
                </h2>

                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                        <br><a href="../logout.php" style="color: var(--gold-primary);">คลิกที่นี่เพื่อออกจากระบบ</a>
                    </div>
                <?php endif; ?>

                <?php if (!$success): ?>
                <form method="POST">
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> รหัสผ่านปัจจุบัน</label>
                        <input type="password" name="current_password" required autofocus>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> รหัสผ่านใหม่</label>
                        <input type="password" name="new_password" required minlength="6">
                        <small>อย่างน้อย 6 ตัวอักษร</small>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> ยืนยันรหัสผ่านใหม่</label>
                        <input type="password" name="confirm_password" required minlength="6">
                    </div>
                    <button type="submit" class="btn" style="width: 100%;">
                        <i class="fas fa-save"></i> เปลี่ยนรหัสผ่าน
                    </button>
                </form>
                <?php endif; ?>

                <p style="text-align: center; margin-top: 2rem;">
                    <a href="index.php" style="color: var(--gold-primary);">
                        <i class="fas fa-arrow-left"></i> กลับหน้าแอดมิน
                    </a>
                </p>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>