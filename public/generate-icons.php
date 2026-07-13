<?php
header('Content-Type: text/html; charset=utf-8');
$sizes = [72, 96, 128, 144, 192, 256, 384, 512];
$dir = __DIR__ . '/images/icons';

if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

foreach ($sizes as $size) {
    $img = imagecreatetruecolor($size, $size);
    $bg = imagecolorallocate($img, 15, 122, 92);
    $textColor = imagecolorallocate($img, 255, 255, 255);
    imagefill($img, 0, 0, $bg);

    $text = 'HV';
    $fontSize = (int)($size * 0.35);
    $font = __DIR__ . '/fonts/arial.ttf';

    if (file_exists($font)) {
        $bbox = imagettfbbox($fontSize, 0, $font, $text);
        $x = ($size - ($bbox[2] - $bbox[0])) / 2;
        $y = ($size - ($bbox[1] - $bbox[7])) / 2;
        imagettftext($img, $fontSize, 0, $x, $y, $textColor, $font, $text);
    } else {
        $x = (int)(($size - strlen($text) * imagefontwidth(5)) / 2);
        $y = (int)(($size - imagefontheight(5)) / 2);
        imagestring($img, 5, $x, $y, $text, $textColor);
    }

    $file = "$dir/icon-{$size}x{$size}.png";
    imagepng($img, $file);
    imagedestroy($img);
    echo "OK: icon-{$size}x{$size}.png<br>";
}

$bg = imagecreatetruecolor(32, 32);
$textColor = imagecolorallocate($bg, 15, 122, 92);
imagefill($bg, 0, 0, imagecolorallocate($bg, 255, 255, 255));
imagestring($bg, 2, 4, 8, 'HV', $textColor);
imagepng($bg, "$dir/favicon-32x32.png");
imagedestroy($bg);
echo 'OK: favicon-32x32.png<br>';

echo '<br>Tamamlandi! Bu dosyayi silebilirsin.';
