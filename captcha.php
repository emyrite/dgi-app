<?php
session_start();

// Generate random code
$code = '';
$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // No 0/O/1/I for clarity
for ($i = 0; $i < 5; $i++) {
    $code .= $chars[rand(0, strlen($chars) - 1)];
}
$_SESSION['captcha_code'] = $code;

// Create image
$width = 120; $height = 42;
$image = imagecreatetruecolor($width, $height);
$bg = imagecolorallocate($image, 245, 247, 250);
$fg = imagecolorallocate($image, 34, 55, 120);
$noise = imagecolorallocate($image, 200, 210, 230);

imagefilledrectangle($image, 0, 0, $width, $height, $bg);

// Add noise
for ($i = 0; $i < 70; $i++) {
    imageline($image, rand(0,$width), rand(0,$height), rand(0,$width), rand(0,$height), $noise);
}

// Add text
$font = __DIR__ . '/assets/fonts/arial.ttf';
if (!file_exists($font)) $font = __DIR__ . '/assets/fonts/DejaVuSans.ttf';
if (!file_exists($font)) $font = null;
$font_size = 20;
for ($i = 0; $i < strlen($code); $i++) {
    $angle = rand(-18, 18);
    $x = 14 + $i * 20;
    $y = rand(28, 36);
    if ($font) {
        imagettftext($image, $font_size, $angle, $x, $y, $fg, $font, $code[$i]);
    } else {
        imagestring($image, 5, $x, $y-18, $code[$i], $fg);
    }
}

header('Content-Type: image/png');
imagepng($image);
imagedestroy($image);
