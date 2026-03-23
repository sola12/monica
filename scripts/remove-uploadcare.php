<?php
$composer = json_decode(file_get_contents('composer.json'), true);
$composer['require'] = array_filter(
    $composer['require'],
    fn($key) => stripos($key, 'uploadcare') === false,
    ARRAY_FILTER_USE_KEY
);
file_put_contents('composer.json', json_encode($composer, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
echo "uploadcare removed from composer.json\n";
