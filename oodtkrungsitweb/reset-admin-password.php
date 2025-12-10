<?php
/**
 * สคริปต์สำหรับรีเซ็ตรหัสผ่านแอดมิน
 * ใช้เมื่อลืมรหัสผ่านหรือเข้าสู่ระบบไม่ได้
 * URL: http://localhost/tk/reset-admin-password.php
 */

require_once 'config/database.php';

$message = '';
$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($newPassword) || empty($confirmPassword)) {
        $error = 'กรุณากรอกรหัสผ่านให้ครบถ้วน';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'รหัสผ่านไม่ตรงกัน';
    } elseif (strlen($newPassword) < 6) {
        $error = 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร';
    } else {
        try {
            $conn = getDBConnection();
            
            // Check if admin user exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = 'admin'");
            $stmt->execute();
            $result = $stmt->get_result();
            
            $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            
            if ($result && $result->num_rows > 0) {
                // Update existing admin password
                $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
                $stmt->bind_param("s", $newPasswordHash);
                
                if ($stmt->execute()) {
                    $success = true;
                    $message = 'รีเซ็ตรหัสผ่านแอดมินสำเร็จ!';
                } else {
                    $error = 'เกิดข้อผิดพลาดในการรีเซ็ตรหัสผ่าน: ' . $conn->error;
                }
            } else {
                // Create admin user if doesn't exist
                $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, phone, address, role) 
                                        VALUES ('admin', 'admin@amulet.com', ?, 'Administrator', '0000000000', 'Admin Address', 'admin')");
                $stmt->bind_param("s", $newPasswordHash);
                
                if ($stmt->execute()) {
                    $success = true;
                    $message = 'สร้างบัญชีแอดมินใหม่สำเร็จ!';
                } else {
                    $error = 'เกิดข้อผิดพลาดในการสร้างบัญชีแอดมิน: ' . $conn->error;
                }
            }
            
            $stmt->close();
            $conn->close();
        } catch (Exception $e) {
            $error = 'เกิดข้อผิดพลาด: ' . htmlspecialchars($e->getMessage());
        }
    }
}

// Check current admin status
$adminExists = false;
$adminInfo = null;
try {
    $conn = getDBConnection();
    $result = $conn->query("SELECT id, username, email, role FROM users WHERE username = 'admin'");
    if ($result && $result->num_rows > 0) {
        $adminExists = true;
        $adminInfo = $result->fetch_assoc();
    }
    $conn->close();
} catch (Exception $e) {
    // Ignore
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รีเซ็ตรหัสผ่านแอดมิน - ร้านพระเครื่อง</title>
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background: #1a1a1a;
            color: #f5f5f5;
            padding: 2rem;
            max-width: 600px;
            margin: 0 auto;
        }
        .container {
            background: #2a2a2a;
            padding: 2rem;
            border-radius: 15px;
            border: 2px solid #D4AF37;
        }
        h1 {
            color: #D4AF37;
            text-align: center;
            margin-bottom: 2rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #D4AF37;
            font-weight: bold;
        }
        input[type="password"] {
            width: 100%;
            padding: 12px;
            background: #1a1a1a;
            border: 2px solid #444;
            border-radius: 8px;
            color: #f5f5f5;
            font-size: 1rem;
            box-sizing: border-box;
        }
        input[type="password"]:focus {
            outline: none;
            border-color: #D4AF37;
        }
        .btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #D4AF37 0%, #F4E4BC 50%, #D4AF37 100%);
            color: #1a1a1a;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            margin-top: 1rem;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(212, 175, 55, 0.4);
        }
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
        .alert-success {
            background: rgba(76, 175, 80, 0.2);
            border: 1px solid #4CAF50;
            color: #4CAF50;
        }
        .alert-error {
            background: rgba(244, 67, 54, 0.2);
            border: 1px solid #f44336;
            color: #f44336;
        }
        .alert-info {
            background: rgba(212, 175, 55, 0.2);
            border: 1px solid #D4AF37;
            color: #D4AF37;
        }
        .info-box {
            background: rgba(212, 175, 55, 0.1);
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid #D4AF37;
            margin-bottom: 1.5rem;
        }
        .info-box p {
            margin: 0.5rem 0;
            color: #f5f5f5;
        }
        .info-box code {
            background: #1a1a1a;
            padding: 2px 6px;
            border-radius: 4px;
            color: #D4AF37;
        }
        small {
            color: #999;
            font-size: 0.85rem;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 1.5rem;
            color: #D4AF37;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 รีเซ็ตรหัสผ่านแอดมิน</h1>
        
        <?php if ($adminExists): ?>
            <div class="info-box">
                <p><strong>สถานะ:</strong> พบบัญชีแอดมินในระบบ</p>
                <p><strong>Username:</strong> <code><?php echo htmlspecialchars($adminInfo['username']); ?></code></p>
                <p><strong>Email:</strong> <code><?php echo htmlspecialchars($adminInfo['email']); ?></code></p>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                ⚠️ ไม่พบบัญชีแอดมินในระบบ จะสร้างบัญชีใหม่ให้อัตโนมัติ
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                ❌ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                ✅ <?php echo htmlspecialchars($message); ?>
            </div>
            <div class="info-box">
                <p><strong>ข้อมูลเข้าสู่ระบบ:</strong></p>
                <p>Username: <code>admin</code></p>
                <p>Password: <code><?php echo htmlspecialchars($_POST['new_password'] ?? ''); ?></code></p>
            </div>
            <a href="login.php" class="back-link">← ไปที่หน้าเข้าสู่ระบบ</a>
        <?php else: ?>
            <form method="POST">
                <div class="form-group">
                    <label for="new_password">รหัสผ่านใหม่:</label>
                    <input type="password" id="new_password" name="new_password" required minlength="6" autofocus>
                    <small>รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">ยืนยันรหัสผ่านใหม่:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                </div>
                
                <button type="submit" class="btn">
                    🔄 รีเซ็ตรหัสผ่าน
                </button>
            </form>
            
            <a href="login.php" class="back-link">← กลับไปหน้าเข้าสู่ระบบ</a>
        <?php endif; ?>
    </div>
</body>
</html>

