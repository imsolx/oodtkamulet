<?php
// Database configuration
define('DB_HOST', 'sql301.infinityfree.com');
define('DB_USER', 'if0_40624729');
define('DB_PASS', 'OLvOrUj566Gr');
define('DB_NAME', 'if0_40624729_amulet_shop2');

// Create connection
function getDBConnection() {
    // Try to connect to database, if fails, try to create it
    $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        // Database might not exist, try to create it
        $tempConn = @new mysqli(DB_HOST, DB_USER, DB_PASS);
        if (!$tempConn->connect_error) {
            $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
            $tempConn->query($sql);
            $tempConn->close();
            
            // Try connecting again
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
        } else {
            die("Connection failed: " . $conn->connect_error);
        }
    }
    
    $conn->set_charset("utf8");
    return $conn;
}

// Initialize database tables
function initDatabase() {
    try {
        // Connect to the database (will create if not exists)
        $conn = getDBConnection();
        
        // Create users table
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
        )";
        if (!$conn->query($sql)) {
            error_log("Error creating users table: " . $conn->error);
        }
        
        // Create products table
        $sql = "CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(200) NOT NULL,
            description TEXT,
            price DECIMAL(10, 2) NOT NULL,
            image VARCHAR(255),
            stock INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        if (!$conn->query($sql)) {
            error_log("Error creating products table: " . $conn->error);
        }
        
        // Create cart table
        $sql = "CREATE TABLE IF NOT EXISTS cart (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            product_id INT NOT NULL,
            quantity INT DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        )";
        if (!$conn->query($sql)) {
            error_log("Error creating cart table: " . $conn->error);
        }
        
        // Create default admin user (password: admin123)
        $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $sql = "INSERT IGNORE INTO users (username, email, password, full_name, phone, address, role) 
                VALUES ('admin', 'admin@amulet.com', '$adminPassword', 'Administrator', '0000000000', 'Admin Address', 'admin')";
        $conn->query($sql);
        
        $conn->close();
    } catch (Exception $e) {
        error_log("Database initialization error: " . $e->getMessage());
    }
}

// Initialize database on first run
// Check if tables exist, if not, create them
static $db_initialized = false;
if (!$db_initialized) {
    try {
        $conn = getDBConnection();
        $result = $conn->query("SHOW TABLES LIKE 'users'");
        if (!$result || $result->num_rows == 0) {
            initDatabase();
        }
        $conn->close();
        $db_initialized = true;
    } catch (Exception $e) {
        // Silently fail, will try again on next request
    }
}
?>

