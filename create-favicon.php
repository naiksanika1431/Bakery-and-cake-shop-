<?php

$sourcePath = __DIR__ . '/storage/app/public/branches/logos/aXkqdlQKvpZIfP7VdMxv870SDGSzaNkcokVwekps.jpg';
$source = imagecreatefromstring(file_get_contents($sourcePath));

if ($source === false) {
    exit("Could not load branch logo.\n");
}

$icon = imagecreatetruecolor(32, 32);

imagecopyresampled(
    $icon,
    $source,
    0, 0, 0, 0,
    32, 32,
    imagesx($source),
    imagesy($source)
);

imagepng($icon, __DIR__ . '/public/favicon.png');

imagedestroy($icon);
imagedestroy($source);

echo "SUCCESS: public/favicon.png created.\n";
