<?php
/**
 * ไฟล์ตรวจสอบ path และการตั้งค่า
 * ลองเข้าถึง: http://localhost/tk/check-path.php
 * หรือ: http://127.0.0.1/tk/check-path.php
 */

echo "<!DOCTYPE html>
<html lang='th'>
<head>
    <meta charset='UTF-8'>
    <title>ตรวจสอบ Path</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #1a1a1a; color: #f5f5f5; }
        .info { color: #D4AF37; padding: 10px; background: rgba(212, 175, 55, 0.2); border: 1px solid #D4AF37; margin: 10px 0; }
        pre { background: #2a2a2a; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>🔍 ตรวจสอบ Path และการตั้งค่า</h1>
    
    <div class='info'>
        <strong>Current Directory:</strong><br>
        <pre>" . __DIR__ . "</pre>
    </div>
    
    <div class='info'>
        <strong>Script Name:</strong><br>
        <pre>" . __FILE__ . "</pre>
    </div>
    
    <div class='info'>
        <strong>Server Document Root:</strong><br>
        <pre>" . ($_SERVER['DOCUMENT_ROOT'] ?? 'N/A') . "</pre>
    </div>
    
    <div class='info'>
        <strong>Request URI:</strong><br>
        <pre>" . ($_SERVER['REQUEST_URI'] ?? 'N/A') . "</pre>
    </div>
    
    <div class='info'>
        <strong>Script Name (from server):</strong><br>
        <pre>" . ($_SERVER['SCRIPT_NAME'] ?? 'N/A') . "</pre>
    </div>
    
    <hr>
    
    <h2>📁 ตรวจสอบไฟล์:</h2>";
    
$files = [
    'test-db.php',
    'setup-database.php',
    'index.php',
    'config/database.php',
    'login.php'
];

foreach ($files as $file) {
    $exists = file_exists($file);
    $status = $exists ? '✅' : '❌';
    echo "<div class='info'>$status $file: " . ($exists ? 'พบ' : 'ไม่พบ') . "</div>";
}

echo "</body></html>";
?>

