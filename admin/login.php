<?php
require_once __DIR__ . '/../includes/functions.php';
if (!is_admin()) {
    redirect('/login.php');
}
redirect('/admin/index.php');

