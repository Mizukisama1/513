<?php
// fix-redirects.php
// 临时性智能重写/重定向器：当请求 URL 中误包含 /wordpress 或 /wp- 前缀时，移除该前缀并重定向到正确路径。
// 建议：长期应在模板/链接处或服务器（Nginx/Apache）配置里根本修复，避免依赖此文件。

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 读取当前请求
$request_uri = $_SERVER['REQUEST_URI'] ?? '/';
$parsed_path = parse_url($request_uri, PHP_URL_PATH) ?? '/';
$lower_path = strtolower($parsed_path);

// 只在路径包含 wordpress 或 wp- 时进行处理
if (strpos($lower_path, '/wordpress') !== false || strpos($lower_path, '/wp-') !== false) {

    // 避免自身造成重定向循环：记录上次重写的原始 URI
    if (isset($_SESSION['__fixed_redirect_last']) && $_SESSION['__fixed_redirect_last'] === $request_uri) {
        // 已经尝试过重定向该 URI，不再重复重定向，直接返回（继续加载页面）
        return;
    }

    // 移除首个出现的 "/wordpress"（不区分大小写）
    $new_path = preg_replace('#/wordpress#i', '', $parsed_path, 1);

    // 将首个出现的 "/wp-" 替换为 "/"（例如 /wp-content -> /content）以修复被错误前缀的情况
    $new_path = preg_replace('#/wp-#i', '/', $new_path, 1);

    // 额外清理可能产生的重复斜杠
    $new_path = preg_replace('#/+#', '/', $new_path);

    // 保证至少为根路径 "/"
    if ($new_path === '' || $new_path === null) {
        $new_path = '/';
    }

    // 重建目标 URL（保留查询字符串）
    $query = parse_url($request_uri, PHP_URL_QUERY);
    $target = rtrim(((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost'), '/') . $new_path;
    if ($query) {
        $target .= '?' . $query;
    }

    // 记录并重定向（302 临时重定向）
    $_SESSION['__fixed_redirect_last'] = $request_uri;
    header('Location: ' . $target, true, 302);
    exit();
}

// 如果没有问题，则继续加载页面（本文件通常被 include 在入口文件最顶部）
?>