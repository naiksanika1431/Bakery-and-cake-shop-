<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$branch = App\Models\Branch::findOrFail(1);

$path = Illuminate\Support\Facades\Storage::disk('public')->path($branch->logo);

$source = imagecreatefromstring(file_get_contents($path));

$width = imagesx($source);
$height = imagesy($source);
$size = min($width, $height);

$x = intval(($width - $size) / 2);
$y = intval(($height - $size) / 2);

$favicon = imagecreatetruecolor(64, 64);

imagecopyresampled(
    $favicon,
    $source,
    0, 0,
    $x, $y,
    64, 64,
    $size, $size
);

$output = Illuminate\Support\Facades\Storage::disk('public')
    ->path('branches/favicons/branch-1.png');

if (!is_dir(dirname($output))) {
    mkdir(dirname($output), 0755, true);
}

imagepng($favicon, $output);

imagedestroy($source);
imagedestroy($favicon);

echo "PNG favicon generated successfully: " . $output . PHP_EOL;
