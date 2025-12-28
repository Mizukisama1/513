<?php
// check_structure.php - 修正文件列表
echo "<h2>文件结构检查</h2>";

$base_dir = __DIR__;
echo "<p>基础目录: " . $base_dir . "</p>";

// 修正文件列表
$important_files = [
    'index.php',
    'about.php',
    'contact.php',
    'register.php',
    'customer_login.php',
    'list_customers.php',  // 修正文件名
    'feedback.php',
    'order_history.php',   // 修正文件名
    'order_listacy.php',
    'admin_login.php',
    'admin_products.php',
    'config/config.php',
    'includes/header.php',    // 修正目录名
    'includes/footer.php',    // 修正目录名
    'includes/auth-check.php', // 修正目录名
    'data/products.json',
    'products/index.php',
    'products/view.php',
    'cart/index.php',        // 修正目录名
    'cart/add.php',          // 修正目录名
    'cart/update.php',       // 修正目录名
    'cart/remove.php',       // 修正目录名
    'cart/checkout.php',     // 修正目录名
    'cart/thankyou.php',
    'cart/htmlayout.php'
];

echo "<h3>文件存在性检查:</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>文件路径</th><th>状态</th></tr>";

foreach ($important_files as $file) {
    $full_path = $base_dir . '/' . $file;
    $exists = file_exists($full_path) ? '✅ 存在' : '❌ 缺失';
    echo "<tr><td>{$file}</td><td>{$exists}</td></tr>";
}

echo "</table>";

// 检查当前URL路径
echo "<h3>当前URL信息:</h3>";
echo "<p>REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'N/A') . "</p>";
echo "<p>SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'N/A') . "</p>";
echo "<p>PHP_SELF: " . ($_SERVER['PHP_SELF'] ?? 'N/A') . "</p>";

// 测试导航链接
echo "<h3>测试导航链接:</h3>";
$test_links = [
    '首页' => 'index.php',
    '关于我们' => 'about.php',
    '产品列表' => 'products/index.php',
    '联系页面' => 'contact.php',
    '客户列表' => 'list_customers.php',  // 修正链接
    '反馈页面' => 'feedback.php',
    '订单历史' => 'order_history.php'    // 新增链接
];

foreach ($test_links as $name => $link) {
    echo "<p><a href='{$link}' target='_blank'>{$name} - {$link}</a></p>";
}
?>