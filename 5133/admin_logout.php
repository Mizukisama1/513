<?php
// admin_logout.php - 管理员退出
require_once 'config/config.php';

unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_username']);

$_SESSION['success'] = 'You have been logged out successfully.';
header('Location: admin_login.php');
exit;
?>