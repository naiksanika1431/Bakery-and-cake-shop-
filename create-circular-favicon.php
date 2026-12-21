<?php

$sourcePath = __DIR__ . '/storage/app/public/branches/logos/aXkqdlQKvpZIfP7VdMxv870SDGSzaNkcokVwekps.jpg';

$source = imagecreatefromstring(file_get_contents($sourcePath));

if (!$source) {
    exit("ERROR: Cannot load branch logo.\n");
}

$size = 128;
$width = imagesx($source);
$height = imagesy($source);

$cropSize = min($width, $height);
$cropX = (int)(($width - $cropSize) / 2);
$cropY = (int)(($height - $cropSize) / 2);

$circle = imagecreatetruecolor($size, $size);

imagealphablending($circle, false);
imagesavealpha($circle, true);

$transparent = imagecolorallocatealpha($circle, 0, 0, 0, 127);
imagefill($circle, 0, 0, $transparent);

imagecopyresampled(
    $circle, $source,
    0, 0, $cropX, $cropY,
    $size, $size, $cropSize, $cropSize
);

$radius = $size / 2;

for ($y = 0; $y < $size; $y++) {
    for ($x = 0; $x < $size; $x++) {
        $distance = sqrt(($x - 63.5) ** 2 + ($y - 63.5) ** 2);

        if ($distance > $radius) {
            imagesetpixel($circle, $x, $y, $transparent);
        }
    }
}

$output = imagecreatetruecolor(32, 32);
imagealphablending($output, false);
imagesavealpha($output, true);

imagecopyresampled($output, $circle, 0, 0, 0, 0, 32, 32, 128, 128);

imagepng($output, __DIR__ . '/public/favicon.png');

imagedestroy($source);
imagedestroy($circle);
imagedestroy($output);

echo "SUCCESS: Circular favicon created.\n";
