<?php
/**
 * สคริปต์สำหรับสร้างฐานข้อมูลและตาราง
 * รันไฟล์นี้ครั้งเดียวเพื่อตั้งค่าฐานข้อมูล
 * URL: http://localhost/tk/setup-database.php
 */

// Database configuration
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'amulet_shop2';

echo "<!DOCTYPE html>
<html lang='th'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>ตั้งค่าฐานข้อมูล - ร้านพระเครื่อง</title>
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background: #1a1a1a;
            color: #f5f5f5;
            padding: 2rem;
            max-width: 800px;
            margin: 0 auto;
        }
        h1 { color: #D4AF37; }
        .success { color: #4CAF50; padding: 1rem; background: rgba(76, 175, 80, 0.2); border: 1px solid #4CAF50; border-radius: 8px; margin: 1rem 0; }
        .error { color: #f44336; padding: 1rem; background: rgba(244, 67, 54, 0.2); border: 1px solid #f44336; border-radius: 8px; margin: 1rem 0; }
        .info { color: #D4AF37; padding: 1rem; background: rgba(212, 175, 55, 0.2); border: 1px solid #D4AF37; border-radius: 8px; margin: 1rem 0; }
        .btn { display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #D4AF37 0%, #F4E4BC 50%, #D4AF37 100%); color: #1a1a1a; text-decoration: none; border-radius: 50px; font-weight: bold; margin-top: 1rem; }
    </style>
</head>
<body>
    <h1>🔧 ตั้งค่าฐานข้อมูล - ร้านพระเครื่อง</h1>";

try {
    // Step 1: Connect to MySQL (without database)
    echo "<div class='info'>📡 กำลังเชื่อมต่อ MySQL...</div>";
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS);
    
    if ($conn->connect_error) {
        throw new Exception("ไม่สามารถเชื่อมต่อ MySQL ได้: " . $conn->connect_error);
    }
    echo "<div class='success'>✅ เชื่อมต่อ MySQL สำเร็จ</div>";
    
    // Step 2: Create database
    echo "<div class='info'>📦 กำลังสร้างฐานข้อมูล '$DB_NAME'...</div>";
    $sql = "CREATE DATABASE IF NOT EXISTS " . $DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if ($conn->query($sql)) {
        echo "<div class='success'>✅ สร้างฐานข้อมูล '$DB_NAME' สำเร็จ</div>";
    } else {
        throw new Exception("ไม่สามารถสร้างฐานข้อมูลได้: " . $conn->error);
    }
    
    // Step 3: Select database
    $conn->select_db($DB_NAME);
    $conn->set_charset("utf8mb4");
    
    // Step 4: Create users table
    echo "<div class='info'>📋 กำลังสร้างตาราง users...</div>";
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        address TEXT NOT NULL,
        role ENUM('user', 'admin') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($sql)) {
        echo "<div class='success'>✅ สร้างตาราง users สำเร็จ</div>";
    } else {
        throw new Exception("ไม่สามารถสร้างตาราง users ได้: " . $conn->error);
    }
    
    // Step 5: Create products table
    echo "<div class='info'>📋 กำลังสร้างตาราง products...</div>";
    $sql = "CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(200) NOT NULL,
        description TEXT,
        price DECIMAL(10, 2) NOT NULL,
        image VARCHAR(255),
        stock INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($sql)) {
        echo "<div class='success'>✅ สร้างตาราง products สำเร็จ</div>";
    } else {
        throw new Exception("ไม่สามารถสร้างตาราง products ได้: " . $conn->error);
    }
    
    // Step 6: Create cart table
    echo "<div class='info'>📋 กำลังสร้างตาราง cart...</div>";
    $sql = "CREATE TABLE IF NOT EXISTS cart (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($sql)) {
        echo "<div class='success'>✅ สร้างตาราง cart สำเร็จ</div>";
    } else {
        throw new Exception("ไม่สามารถสร้างตาราง cart ได้: " . $conn->error);
    }
    
    // Step 7: Create default admin user
    echo "<div class='info'>👤 กำลังสร้างบัญชีแอดมิน...</div>";
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = "INSERT IGNORE INTO users (username, email, password, full_name, phone, address, role) 
            VALUES ('admin', 'admin@amulet.com', ?, 'Administrator', '0000000000', 'Admin Address', 'admin')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $adminPassword);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "<div class='success'>✅ สร้างบัญชีแอดมินสำเร็จ</div>";
            echo "<div class='info'>
                <strong>ข้อมูลเข้าสู่ระบบแอดมิน:</strong><br>
                Username: <code>admin</code><br>
                Password: <code>admin123</code><br>
                ⚠️ <strong>กรุณาเปลี่ยนรหัสผ่านทันที!</strong>
            </div>";
        } else {
            echo "<div class='info'>ℹ️ บัญชีแอดมินมีอยู่แล้ว</div>";
        }
    } else {
        echo "<div class='info'>ℹ️ ไม่สามารถสร้างบัญชีแอดมินได้ (อาจมีอยู่แล้ว)</div>";
    }
    $stmt->close();
    
    $conn->close();
    
    // Success message
    echo "<div class='success' style='font-size: 1.2rem; font-weight: bold;'>
        🎉 <strong>ตั้งค่าฐานข้อมูลสำเร็จแล้ว!</strong>
    </div>";
    
    echo "<div class='info'>
        <strong>ขั้นตอนต่อไป:</strong><br>
        1. ลบไฟล์ <code>setup-database.php</code> เพื่อความปลอดภัย<br>
        2. ไปที่ <a href='index.php' style='color: #D4AF37;'>หน้าแรก</a> เพื่อเริ่มใช้งาน<br>
        3. เข้าสู่ระบบด้วยบัญชีแอดมินเพื่อเพิ่มสินค้า
    </div>";
    
    echo "<a href='index.php' class='btn'>ไปที่หน้าแรก</a>";
    
} catch (Exception $e) {
    echo "<div class='error'>
        ❌ <strong>เกิดข้อผิดพลาด:</strong><br>
        " . htmlspecialchars($e->getMessage()) . "
    </div>";
    
    echo "<div class='info'>
        <strong>วิธีแก้ไข:</strong><br>
        1. ตรวจสอบว่า MySQL/XAMPP ทำงานอยู่<br>
        2. ตรวจสอบข้อมูลในไฟล์ <code>config/database.php</code><br>
        3. ตรวจสอบว่า username และ password ถูกต้อง
    </div>";
}

echo "</body></html>";
?>

