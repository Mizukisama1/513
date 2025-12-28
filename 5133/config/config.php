<?php
// config/config.php - 最终修正版 (解决 WordPress 常量冲突)

// 1. 数据库配置
// 注意：为了防止与 WordPress 的 wp-config.php 冲突，我们将常量名改为了 ECO_ 前缀
if (!defined('ECO_DB_HOST')) define('ECO_DB_HOST', 'sql105.infinityfree.com');
if (!defined('ECO_DB_USER')) define('ECO_DB_USER', 'if0_39998920');
if (!defined('ECO_DB_PASS')) define('ECO_DB_PASS', '6148550327');
if (!defined('ECO_DB_NAME')) define('ECO_DB_NAME', 'if0_39998920_wd1');

// 2. 路径配置
if (!defined('PRODUCTS_JSON_PATH')) {
    define('PRODUCTS_JSON_PATH', __DIR__ . '/../data/products.json');
}

// 3. 强制 HTTPS 绝对路径
if (!function_exists('site_base_url')) {
    function site_base_url() {
        return 'https://mizuki6.lovestoblog.com/5133/';
    }
}

if (!function_exists('url')) {
    function url($path = '') {
        return site_base_url() . ltrim($path, '/');
    }
}

// 4. 数据库连接函数 (已更新使用新的 ECO_ 常量)
if (!function_exists('getEcommerceDB')) {
    function getEcommerceDB() {
        try {
            // 这里使用了新的常量名 ECO_DB_...，确保不会被 WordPress 覆盖
            $dsn = "mysql:host=" . ECO_DB_HOST . ";dbname=" . ECO_DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, ECO_DB_USER, ECO_DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            // 显示具体的连接错误
            die("Custom DB Connection Error: " . $e->getMessage());
        }
    }
}

if (!function_exists('getWordPressDB')) {
    function getWordPressDB() { return getEcommerceDB(); }
}

// 5. 环保评级辅助函数
if (!function_exists('getEcoRatingColor')) {
    function getEcoRatingColor($score) {
        if ($score >= 80) return '#2E8B57';
        if ($score >= 60) return '#ffc107';
        return '#dc3545';
    }
}
// 补充缺失的 getEcoRatingLabel 函数
if (!function_exists('getEcoRatingLabel')) {
    function getEcoRatingLabel($score) {
        if ($score >= 80) return 'Excellent Choice';
        if ($score >= 60) return 'Good Choice';
        return 'Eco Conscious';
    }
}

// 6. 开启 Session
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    @session_start();
}
?>