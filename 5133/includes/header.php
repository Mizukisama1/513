<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) { @session_start(); }
require_once __DIR__ . '/../config/config.php'; 

// === 修改点：在数组中添加 'Cart' => 'cart/index.php' ===
$nav_items = [
    'Home' => 'index.php',
    'Products' => 'products/index.php',
    'Cart' => 'cart/index.php',   // <--- 新增这一行
    'Forum' => 'forum.php',
    'Careers' => 'careers.php',
    'About' => 'about.php',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo url('assets/css/style.css'); ?>"> 
    <style>
        .site-navbar { background: #2E8B57; padding: 1rem 0; color: white; }
        .nav-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 0 20px; }
        .nav-menu { display: flex; list-style: none; gap: 1.5rem; margin: 0; padding: 0; align-items: center; }
        .nav-link { color: white; text-decoration: none; font-weight: 500; }
        .nav-link:hover { text-decoration: underline; }
        .btn-register-wp { background: white; color: #2E8B57 !important; padding: 6px 18px; border-radius: 50px; font-weight: bold; }
        
        /* 移动端适配 */
        @media (max-width: 768px) {
            .nav-container { flex-direction: column; gap: 1rem; }
            .nav-menu { flex-wrap: wrap; justify-content: center; gap: 1rem; }
        }
    </style>
</head>
<body>
    <nav class="site-navbar">
        <div class="nav-container">
            <a href="<?php echo url('index.php'); ?>" style="color:white; text-decoration:none; font-size:1.5rem; font-weight:bold;">🌿 EcoHarbor</a>
            <ul class="nav-menu">
                <?php foreach ($nav_items as $label => $path): ?>
                    <li><a class="nav-link" href="<?php echo url($path); ?>">
                        <?php 
                        // 如果是 Cart，加个小图标让它显眼一点
                        if ($label === 'Cart') echo '🛒 '; 
                        echo htmlspecialchars($label); 
                        ?>
                    </a></li>
                <?php endforeach; ?>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a class="nav-link" href="<?php echo url('order_history.php'); ?>">My Orders</a></li>
                    <li><a class="nav-link" href="<?php echo url('logout.php'); ?>">Logout</a></li>
                <?php else: ?>
                    <li><a class="nav-link" href="<?php echo url('customer_login.php'); ?>">Login</a></li>
                    <li><a class="nav-link btn-register-wp" href="https://mizuki6.lovestoblog.com/register-3/">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>