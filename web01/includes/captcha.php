<?php
session_start();

// Create image
$width = 120;
$height = 40;
$image = imagecreatetruecolor($width, $height);

// Colors
$bg_color = imagecolorallocate($image, 255, 255, 255);
$text_color = imagecolorallocate($image, 0, 0, 0);
$line_color = imagecolorallocate($image, 64, 64, 64);

// Fill background
imagefilledrectangle($image, 0, 0, $width, $height, $bg_color);

// Add random lines
for ($i = 0; $i < 5; $i++) {
    imageline($image, 0, rand() % $height, 200, rand() % $height, $line_color);
}

// Add dots
for ($i = 0; $i < 50; $i++) {
    imagesetpixel($image, rand() % $width, rand() % $height, $line_color);
}

// Generate code
$code = '';
for ($i = 0; $i < 4; $i++) {
    $code .= rand(0, 9);
}
$_SESSION['captcha'] = $code;

// Add text
// Note: Using built-in font for simplicity in environemnt without custom fonts
imagestring($image, 5, 35, 12, $code, $text_color);

header('Content-type: image/png');
imagepng($image);
imagedestroy($image);
?>