<?php
$path = __DIR__ . '/storage/app/public/website/1/favicon-25f08254-29f8-434b-8031-ed028aa0c4b7.png';

$im = imagecreatefrompng($path);

foreach ([[0,0], [63,0], [0,63], [63,63], [32,32]] as $point) {
    $color = imagecolorsforindex($im, imagecolorat($im, $point[0], $point[1]));
    echo $point[0] . ',' . $point[1] . ' alpha=' . $color['alpha'] . PHP_EOL;
}

imagedestroy($im);
