<?php
// api_products.php - Public Product API Endpoint
// Requirement 2.2.4 

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'config/config.php';

// 使用 Config 中定义的正确路径
$products_file = PRODUCTS_JSON_PATH;

if (file_exists($products_file)) {
    // 读取并返回 JSON 内容
    echo file_get_contents($products_file);
} else {
    http_response_code(404);
    echo json_encode([
        'error' => 'Product data not found',
        'path_checked' => $products_file
    ]);
}
exit;
?>