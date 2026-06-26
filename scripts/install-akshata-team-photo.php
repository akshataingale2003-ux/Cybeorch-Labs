<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$source = $argv[1] ?? '';
if ($source === '' || !is_file($source)) {
    fwrite(STDERR, "Source image not found.\n");
    exit(1);
}

$destinations = [
    $root . '/assets/brochure/images/team/Akshata_Ingale.jpeg',
    $root . '/assets/images/Team_Profile/Akshata_Ingale.jpeg',
    $root . '/company-profile/assets/images/team/Akshata_Ingale.jpeg',
];

$info = getimagesize($source);
if ($info === false) {
    fwrite(STDERR, "Invalid image.\n");
    exit(1);
}

$image = match ($info[2]) {
    IMAGETYPE_JPEG => imagecreatefromjpeg($source),
    IMAGETYPE_PNG  => imagecreatefrompng($source),
    IMAGETYPE_WEBP => imagecreatefromwebp($source),
    default        => null,
};

if (!$image) {
    fwrite(STDERR, "Unsupported image type.\n");
    exit(1);
}

$width = imagesx($image);
$height = imagesy($image);
$cropSize = min($width, $height);
$srcX = (int) (($width - $cropSize) / 2);
$srcY = (int) (($height - $cropSize) / 2);
$outputSize = 400;

$canvas = imagecreatetruecolor($outputSize, $outputSize);
imagecopyresampled($canvas, $image, 0, 0, $srcX, $srcY, $outputSize, $outputSize, $cropSize, $cropSize);

foreach ($destinations as $dest) {
    $dir = dirname($dest);
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    imagejpeg($canvas, $dest, 90);
    echo 'Wrote ' . $dest . PHP_EOL;
}

imagedestroy($image);
imagedestroy($canvas);
