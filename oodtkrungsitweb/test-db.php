<?php
/**
 * ไฟล์ทดสอบการเชื่อมต่อฐานข้อมูล
 * URL: http://localhost/tk/test-db.php
 */

require_once 'config/database.php';

echo "<!DOCTYPE html>
<html lang='th'>
<head>
    <meta charset='UTF-8'>
    <title>ทดสอบฐานข้อมูล</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #1a1a1a; color: #f5f5f5; }
        .success { color: #4CAF50; padding: 10px; background: rgba(76, 175, 80, 0.2); border: 1px solid #4CAF50; margin: 10px 0; }
        .error { color: #f44336; padding: 10px; background: rgba(244, 67, 54, 0.2); border: 1px solid #f44336; margin: 10px 0; }
        .info { color: #D4AF37; padding: 10px; background: rgba(212, 175, 55, 0.2); border: 1px solid #D4AF37; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>🔍 ทดสอบการเชื่อมต่อฐานข้อมูล</h1>";

try {
    echo "<div class='info'>📡 กำลังเชื่อมต่อฐานข้อมูล...</div>";
    $conn = getDBConnection();
    echo "<div class='success'>✅ เชื่อมต่อฐานข้อมูลสำเร็จ!</div>";
    
    // Check database name
    $result = $conn->query("SELECT DATABASE()");
    $row = $result->fetch_array();
    echo "<div class='info'>📦 ฐานข้อมูลปัจจุบัน: <strong>" . htmlspecialchars($row[0]) . "</strong></div>";
    
    // Check tables
    echo "<div class='info'>📋 กำลังตรวจสอบตาราง...</div>";
    $result = $conn->query("SHOW TABLES");
    
    if ($result && $result->num_rows > 0) {
        echo "<div class='success'>✅ พบตาราง " . $result->num_rows . " ตาราง:</div>";
        echo "<ul>";
        while ($row = $result->fetch_array()) {
            echo "<li>" . htmlspecialchars($row[0]) . "</li>";
        }
        echo "</ul>";
        
        // Check users table
        $tableCheck = $conn->query("SHOW TABLES LIKE 'users'");
        if ($tableCheck && $tableCheck->num_rows > 0) {
            echo "<div class='success'>✅ ตาราง users มีอยู่</div>";
            
            // Check admin user
            $userCheck = $conn->query("SELECT COUNT(*) as count FROM users WHERE username = 'admin'");
            if ($userCheck) {
                $row = $userCheck->fetch_assoc();
                if ($row['count'] > 0) {
                    echo "<div class='success'>✅ พบบัญชีแอดมิน</div>";
                } else {
                    echo "<div class='error'>❌ ไม่พบบัญชีแอดมิน</div>";
                }
            }
        } else {
            echo "<div class='error'>❌ ไม่พบตาราง users</div>";
            echo "<div class='info'>💡 กรุณารัน <a href='setup-database.php' style='color: #D4AF37;'>setup-database.php</a> เพื่อสร้างตาราง</div>";
        }
        
        // Check products table
        $tableCheck = $conn->query("SHOW TABLES LIKE 'products'");
        if ($tableCheck && $tableCheck->num_rows > 0) {
            echo "<div class='success'>✅ ตาราง products มีอยู่</div>";
        } else {
            echo "<div class='error'>❌ ไม่พบตาราง products</div>";
        }
        
        // Check cart table
        $tableCheck = $conn->query("SHOW TABLES LIKE 'cart'");
        if ($tableCheck && $tableCheck->num_rows > 0) {
            echo "<div class='success'>✅ ตาราง cart มีอยู่</div>";
        } else {
            echo "<div class='error'>❌ ไม่พบตาราง cart</div>";
        }
        
    } else {
        echo "<div class='error'>❌ ไม่พบตารางใดๆ ในฐานข้อมูล</div>";
        echo "<div class='info'>💡 กรุณารัน <a href='setup-database.php' style='color: #D4AF37;'>setup-database.php</a> เพื่อสร้างตาราง</div>";
    }
    
    // Test prepare
    echo "<div class='info'>🧪 ทดสอบ prepare()...</div>";
    $stmt = $conn->prepare("SELECT id FROM users LIMIT 1");
    
    if ($stmt === false) {
        echo "<div class='error'>❌ prepare() ล้มเหลว: " . htmlspecialchars($conn->error) . "</div>";
    } else {
        echo "<div class='success'>✅ prepare() ทำงานได้ปกติ</div>";
        $stmt->close();
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<div class='error'>❌ เกิดข้อผิดพลาด: " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "<hr>";
echo "<div class='info'>🔗 <a href='index.php' style='color: #D4AF37;'>กลับไปหน้าแรก</a> | <a href='setup-database.php' style='color: #D4AF37;'>ตั้งค่าฐานข้อมูล</a></div>";
echo "</body></html>";
?>

