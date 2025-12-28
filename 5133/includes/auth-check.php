<?php
// includes/auth-check.php - 权限验证函数

/**
 * 检查用户是否已登录
 */
function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        $_SESSION['error'] = 'Please login to access this page.';
        header("Location: " . url('customer_login.php'));
        exit();
    }
}

/**
 * 检查用户是否是管理员
 */
function checkAdmin() {
    if (!isset($_SESSION['admin_logged_in'])) {
        $_SESSION['error'] = 'Administrator access required.';
        header("Location: " . url('admin_login.php'));
        exit();
    }
}

/**
 * 检查用户是否已登录（用于需要登录的页面）
 */
function requireLogin() {
    if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_logged_in'])) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        $_SESSION['error'] = 'Please login to access this page.';
        header("Location: " . url('customer_login.php'));
        exit();
    }
}

/**
 * 如果已登录则重定向
 */
function redirectIfLoggedIn() {
    if (isset($_SESSION['user_id'])) {
        header("Location: " . url('index.php'));
        exit();
    }
    
    if (isset($_SESSION['admin_logged_in'])) {
        header("Location: " . url('admin_products.php'));
        exit();
    }
}
?>