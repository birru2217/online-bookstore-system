<?php
require_once __DIR__ . '/../includes/auth.php';
logout_all();
header('Location: ' . SITE_URL . '/admin/login.php');
exit;
