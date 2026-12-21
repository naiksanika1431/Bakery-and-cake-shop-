<?php

$pngPath = __DIR__ . '/public/favicon.png';
$icoPath = __DIR__ . '/public/favicon.ico';

if (!file_exists($pngPath)) {
    exit("ERROR: favicon.png not found.\n");
}

$png = file_get_contents($pngPath);

$header = pack('v3', 0, 1, 1);

$entry = pack(
    'CCCCvvVV',
    32, 32, 0, 0,
    1, 32,
    strlen($png),
    22
);

file_put_contents($icoPath, $header . $entry . $png);

echo "SUCCESS: favicon.ico created.\n";
echo "Size: " . filesize($icoPath) . " bytes\n";
