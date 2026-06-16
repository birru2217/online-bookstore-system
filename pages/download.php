<?php
// download.php — alias of read.php that forces "Save As".
$_GET['dl'] = '1';
require __DIR__ . '/read.php';
