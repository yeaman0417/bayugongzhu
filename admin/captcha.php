<?php
require '../config.php';
header("Content-type: image/png");

$width = 100;
$height = 42;
$image = imagecreate($width, $height);
$bg_color = imagecolorallocate($image, 255, 255, 255);
imagefill($image, 0, 0, $bg_color);

// 生成4位验证码
$chars = 'abcdefghjkmnpqrstuvwxyz23456789';
$code = '';
for($i=0; $i<4; $i++) {
    $code .= $chars[mt_rand(0, strlen($chars)-1)];
}
$_SESSION['captcha'] = $code;

// 画干扰线
for($i=0; $i<3; $i++) {
    $line_color = imagecolorallocate($image, mt_rand(100,200), mt_rand(100,200), mt_rand(100,200));
    imageline($image, 0, mt_rand(0,$height), $width, mt_rand(0,$height), $line_color);
}

// 写入验证码
for($i=0; $i<4; $i++) {
    $font_color = imagecolorallocate($image, mt_rand(0,100), mt_rand(0,100), mt_rand(0,100));
    imagestring($image, 5, 20 + $i*20, 12, $code[$i], $font_color);
}

imagepng($image);
imagedestroy($image);
?>