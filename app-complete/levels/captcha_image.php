<?php
session_start();

$chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
$code = "";
for ($i = 0; $i < 5; $i++) {
    $code = $code . $chars[rand(0, strlen($chars) - 1)];
}
$_SESSION["captcha"] = $code;

if (function_exists("imagecreate")) {
    header("Content-Type: image/png");
    $img = imagecreate(180, 60);
    $bg = imagecolorallocate($img, 255, 248, 231);
    $text = imagecolorallocate($img, 229, 37, 33);
    $line = imagecolorallocate($img, 92, 148, 252);
    imageline($img, 0, rand(0, 60), 180, rand(0, 60), $line);
    imageline($img, 0, rand(0, 60), 180, rand(0, 60), $line);
    imagestring($img, 5, 55, 22, $code, $text);
    imagepng($img);
    imagedestroy($img);
} else {
    header("Content-Type: image/svg+xml");
    echo '<svg xmlns="http://www.w3.org/2000/svg" width="180" height="60">';
    echo '<rect width="180" height="60" fill="#fff8e7" stroke="#000" stroke-width="3"/>';
    echo '<text x="35" y="40" font-family="monospace" font-size="30" font-weight="bold" fill="#e52521">' . $code . '</text>';
    echo '</svg>';
}
?>
