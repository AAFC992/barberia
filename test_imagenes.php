<?php
$dir = __DIR__ . '/Design/images/';
$files = glob($dir . '*.{jpg,jpeg,png,gif}', GLOB_BRACE);
echo "<h3>Archivos en Design/images</h3><pre>";
foreach ($files as $f) echo basename($f) . PHP_EOL;
echo "</pre>";
