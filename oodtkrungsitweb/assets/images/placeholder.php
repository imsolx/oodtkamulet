<?php
// Simple placeholder image generator
header('Content-Type: image/svg+xml');
$width = isset($_GET['w']) ? intval($_GET['w']) : 400;
$height = isset($_GET['h']) ? intval($_GET['h']) : 400;
$text = isset($_GET['text']) ? htmlspecialchars($_GET['text']) : 'ไม่มีรูปภาพ';
?>
<svg width="<?php echo $width; ?>" height="<?php echo $height; ?>" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="goldGradient" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:#D4AF37;stop-opacity:0.3" />
            <stop offset="100%" style="stop-color:#B8860B;stop-opacity:0.1" />
        </linearGradient>
    </defs>
    <rect width="100%" height="100%" fill="url(#goldGradient)"/>
    <text x="50%" y="50%" font-family="Arial, sans-serif" font-size="20" fill="#D4AF37" text-anchor="middle" dominant-baseline="middle"><?php echo $text; ?></text>
</svg>

