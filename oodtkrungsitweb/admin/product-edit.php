<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireAdmin();

if (!isset($_GET['id'])) {
    header('Location: products.php');
    exit();
}

$conn = getDBConnection();
$productId = intval($_GET['id']);
$error = '';
$success = '';

// Get product data
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    $conn->close();
    header('Location: products.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $image = $product['image'];
    
    if (empty($name) || $price <= 0) {
        $error = 'กรุณากรอกชื่อสินค้าและราคาให้ถูกต้อง';
    } else {
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../assets/images/products/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($fileExtension, $allowedExtensions)) {
                $fileName = uniqid() . '.' . $fileExtension;
                $uploadPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    // Delete old image if exists
                    if ($image && file_exists('../' . $image)) {
                        unlink('../' . $image);
                    }
                    $image = 'assets/images/products/' . $fileName;
                }
            }
        }
        
        $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ?, image = ? WHERE id = ?");
        $stmt->bind_param("ssdisi", $name, $description, $price, $stock, $image, $productId);
        
        if ($stmt->execute()) {
            $success = 'แก้ไขสินค้าสำเร็จ';
            // Reload product data
            $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->bind_param("i", $productId);
            $stmt->execute();
            $result = $stmt->get_result();
            $product = $result->fetch_assoc();
            $stmt->close();
        } else {
            $error = 'เกิดข้อผิดพลาดในการแก้ไขสินค้า';
        }
        
        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขสินค้า - ระบบแอดมิน</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <section style="padding: 2rem 0;">
        <div class="container">
            <div style="margin-bottom: 2rem;">
                <a href="products.php" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> กลับไปจัดการสินค้า
                </a>
            </div>

            <div class="form-container">
                <h2 class="form-title">
                    <i class="fas fa-edit"></i> แก้ไขสินค้า
                </h2>
                
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data" id="productForm">
                    <div class="form-group">
                        <label for="name"><i class="fas fa-tag"></i> ชื่อสินค้า *</label>
                        <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description"><i class="fas fa-align-left"></i> รายละเอียด</label>
                        <textarea id="description" name="description" rows="5"><?php echo htmlspecialchars($product['description']); ?></textarea>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="price"><i class="fas fa-money-bill-wave"></i> ราคา (บาท) *</label>
                            <input type="number" id="price" name="price" step="0.01" min="0" required value="<?php echo $product['price']; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="stock"><i class="fas fa-box"></i> จำนวนคงเหลือ</label>
                            <input type="number" id="stock" name="stock" min="0" value="<?php echo $product['stock']; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="image"><i class="fas fa-image"></i> รูปภาพ</label>
                        <?php if ($product['image']): ?>
                            <div style="margin-bottom: 1rem;">
                                <img src="../<?php echo $product['image']; ?>" alt="Current" style="max-width: 300px; max-height: 300px; border-radius: 8px; border: 2px solid var(--gold-primary);">
                                <p style="color: var(--text-gray); font-size: 0.9rem; margin-top: 0.5rem;">รูปภาพปัจจุบัน</p>
                            </div>
                        <?php endif; ?>
                        <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(this, 'imagePreview')">
                        <div style="margin-top: 1rem;">
                            <img id="imagePreview" src="" alt="Preview" style="max-width: 300px; max-height: 300px; border-radius: 8px; display: none; border: 2px solid var(--gold-primary);">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn" style="width: 100%;">
                        <i class="fas fa-save"></i> บันทึกการแก้ไข
                    </button>
                </form>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>

