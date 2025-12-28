<?php
// logout.php - 用户退出登录
require_once 'config/config.php';

// 清除所有会话变量
$_SESSION = array();

// 销毁会话
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// 重定向到首页
$_SESSION['success'] = 'You have been logged out successfully.';
header("Location: index.php");
exit();
?>