# คู่มือการติดตั้ง - ร้านพระเครื่อง

## ขั้นตอนการติดตั้ง

### 1. ตรวจสอบความต้องการของระบบ

- PHP 7.4 หรือสูงกว่า
- MySQL 5.7 หรือสูงกว่า (หรือ MariaDB)
- Apache Web Server (พร้อม mod_rewrite)
- Extension: mysqli

### 2. ติดตั้งไฟล์

1. คัดลอกไฟล์ทั้งหมดไปยัง web root directory:
   - XAMPP: `C:\xampp\htdocs\tk\`
   - WAMP: `C:\wamp64\www\tk\`
   - Linux: `/var/www/html/tk/`

### 3. ตั้งค่าฐานข้อมูล

1. เปิดไฟล์ `config/database.php`
2. แก้ไขข้อมูลการเชื่อมต่อฐานข้อมูล:

```php
define('DB_HOST', 'localhost');      // ที่อยู่ฐานข้อมูล
define('DB_USER', 'root');           // ชื่อผู้ใช้ฐานข้อมูล
define('DB_PASS', '');               // รหัสผ่านฐานข้อมูล
define('DB_NAME', 'amulet_shop');    // ชื่อฐานข้อมูล
```

3. สร้างฐานข้อมูล MySQL (หรือให้ระบบสร้างอัตโนมัติ):
   ```sql
   CREATE DATABASE amulet_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

### 4. ตั้งค่า Permissions

สำหรับ Linux/Mac:
```bash
chmod 777 assets/images/products
```

สำหรับ Windows: ตรวจสอบว่าโฟลเดอร์ `assets/images/products` สามารถเขียนได้

### 5. เริ่มใช้งาน

1. เปิดเบราว์เซอร์
2. ไปที่ `http://localhost/tk/` (หรือ path ที่คุณติดตั้ง)
3. ระบบจะสร้างตารางฐานข้อมูลอัตโนมัติ

### 6. เข้าสู่ระบบแอดมิน

- **URL:** `http://localhost/tk/login.php`
- **Username:** `admin`
- **Password:** `admin123`

⚠️ **สำคัญ:** เปลี่ยนรหัสผ่านทันทีหลังจากติดตั้ง!

## การแก้ไขปัญหา

### ปัญหา: ไม่สามารถเชื่อมต่อฐานข้อมูลได้
- ตรวจสอบข้อมูลใน `config/database.php`
- ตรวจสอบว่า MySQL service ทำงานอยู่
- ตรวจสอบว่า username และ password ถูกต้อง

### ปัญหา: ไม่สามารถอัปโหลดรูปภาพได้
- ตรวจสอบ permissions ของโฟลเดอร์ `assets/images/products/`
- ตรวจสอบ `upload_max_filesize` ใน php.ini
- ตรวจสอบว่าโฟลเดอร์มีอยู่จริง

### ปัญหา: หน้าเว็บแสดงผลผิดปกติ
- ตรวจสอบว่า Apache mod_rewrite เปิดใช้งาน
- ตรวจสอบไฟล์ `.htaccess` ว่ามีอยู่
- ตรวจสอบ error log ของ Apache

### ปัญหา: Session ไม่ทำงาน
- ตรวจสอบว่า session.save_path ใน php.ini ถูกต้อง
- ตรวจสอบ permissions ของ session directory

## การอัปเดต

1. สำรองฐานข้อมูลก่อน
2. คัดลอกไฟล์ใหม่ทับไฟล์เก่า
3. ตรวจสอบการเปลี่ยนแปลงในฐานข้อมูล (ถ้ามี)

## ความปลอดภัย

สำหรับ Production:
1. เปลี่ยนรหัสผ่านแอดมิน
2. ใช้ HTTPS
3. ตั้งค่าไฟล์ `.htaccess` ให้เหมาะสม
4. ตรวจสอบ SQL injection และ XSS
5. จำกัด permissions ของไฟล์

## ติดต่อสนับสนุน

หากพบปัญหาหรือต้องการความช่วยเหลือ กรุณาตรวจสอบ:
- Error logs ของ Apache/PHP
- Console ของเบราว์เซอร์ (F12)
- Network tab สำหรับ API calls

