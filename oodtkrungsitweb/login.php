<?php
require_once 'config/database.php';
require_once 'config/session.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน';
    } else {
        try {
            $conn = getDBConnection();
            
            // Check if users table exists
            $tableCheck = $conn->query("SHOW TABLES LIKE 'users'");
            if (!$tableCheck || $tableCheck->num_rows == 0) {
                $error = 'ระบบยังไม่ได้ตั้งค่า กรุณาติดต่อผู้ดูแลระบบ';
                $conn->close();
            } else {
                $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ? OR email = ?");
                
                if ($stmt === false) {
                    $error = 'เกิดข้อผิดพลาดในการเชื่อมต่อฐานข้อมูล: ' . htmlspecialchars($conn->error);
                    $conn->close();
                } else {
                    $stmt->bind_param("ss", $username, $username);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result && $result->num_rows === 1) {
                        $user = $result->fetch_assoc();
                        if (password_verify($password, $user['password'])) {
                            $_SESSION['user_id'] = $user['id'];
                            $_SESSION['username'] = $user['username'];
                            $_SESSION['role'] = $user['role'];
                            
                            header('Location: index.php');
                            exit();
                        } else {
                            $error = 'รหัสผ่านไม่ถูกต้อง';
                        }
                    } else {
                        $error = 'ไม่พบชื่อผู้ใช้หรืออีเมลนี้';
                    }
                    
                    $stmt->close();
                    $conn->close();
                }
            }
        } catch (Exception $e) {
            $error = 'เกิดข้อผิดพลาด: ' . htmlspecialchars($e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - ร้านพระเครื่อง</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <section style="padding: 3rem 0; min-height: 80vh;">
        <div class="form-container">
            <h2 class="form-title">
                <i class="fas fa-sign-in-alt"></i> เข้าสู่ระบบ
            </h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" id="loginForm">
                <div class="form-group">
                    <label for="username"><i class="fas fa-user"></i> ชื่อผู้ใช้หรืออีเมล</label>
                    <input type="text" id="username" name="username" required autofocus>
                </div>
                
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> รหัสผ่าน</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn" style="width: 100%;">
                    <i class="fas fa-sign-in-alt"></i> เข้าสู่ระบบ
                </button>
            </form>
            
            <p style="text-align: center; margin-top: 1.5rem; color: var(--text-gray);">
                ยังไม่มีบัญชี? <a href="register.php" style="color: var(--gold-primary);">สมัครสมาชิก</a>
            </p>
            
            <!-- <div style="margin-top: 2rem; padding: 1rem; background: rgba(212, 175, 55, 0.1); border-radius: 8px; border: 1px solid var(--gold-primary);">
                <p style="color: var(--gold-light); font-size: 0.9rem; margin-bottom: 0.5rem;"><strong>สำหรับแอดมิน:</strong></p>
                <p style="color: var(--text-gray); font-size: 0.85rem;">Username: <code style="background: var(--dark-bg); padding: 2px 6px; border-radius: 4px;">admin</code></p>
                <p style="color: var(--text-gray); font-size: 0.85rem;">Password: <code style="background: var(--dark-bg); padding: 2px 6px; border-radius: 4px;">admin123</code></p>
            </div>
        </div> -->
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>

