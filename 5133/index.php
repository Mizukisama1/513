<?php
// index.php - 首页 (已修复产品图片显示问题)
require_once 'config/config.php';

$page_title = "EcoHarbor - Sustainable Living";
include 'includes/header.php';

// === 关键修复：使用 Config 中定义的正确路径读取数据 ===
// 确保读取的是 products/index.php 自动生成的那个带图片的文件
// 如果 config.php 中未定义该常量，则回退到默认路径
$products_file = defined('PRODUCTS_JSON_PATH') ? PRODUCTS_JSON_PATH : 'wp-content/uploads/products.json';
$featured_products = [];

if (file_exists($products_file)) {
    $json_data = file_get_contents($products_file);
    $data = json_decode($json_data, true);
    // 获取前 6 个产品作为特色产品
    $featured_products = array_slice($data['products'] ?? [], 0, 6);
}

// 辅助函数：防止因 config 版本不同导致的报错
if (!function_exists('getEcoRatingColor')) {
    function getEcoRatingColor($rating) {
        if ($rating >= 90) return '#2E8B57'; // Excellent
        if ($rating >= 70) return '#3CB371'; // Good
        return '#FFD700'; // Fair
    }
}
?>

<div class="hero-section" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1542601906990-b4d3fb7d5b17?auto=format&fit=crop&q=80&w=1600'); background-size: cover; background-position: center; color: white; padding: 6rem 0; text-align: center; margin-bottom: 3rem; border-radius: 0 0 20px 20px;">
    <div class="container">
        <h1 style="font-size: 3.5rem; margin-bottom: 1rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">Welcome to EcoHarbor</h1>
        <p style="font-size: 1.5rem; margin-bottom: 2rem; opacity: 0.9; text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">Your trusted partner in sustainable living.</p>
        <div style="display: flex; gap: 1rem; justify-content: center;">
            <a href="products/index.php" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.1rem; background: #2E8B57; color: white; border: none; border-radius: 5px; text-decoration: none; font-weight: bold;">🌿 Shop Now</a>
            <a href="about.php" class="btn" style="padding: 1rem 2rem; font-size: 1.1rem; background: white; color: #333; border: none; border-radius: 5px; text-decoration: none; font-weight: bold;">Our Mission</a>
        </div>
    </div>
</div>

<div class="container">
    <h2 style="text-align: center; color: #2E8B57; margin-bottom: 2rem; font-size: 2rem;">✨ Featured Products</h2>
    
    <?php if (empty($featured_products)): ?>
        <div style="text-align: center; padding: 2rem; background: #f9f9f9; border-radius: 10px;">
            <p>No products loaded yet. Please visit the <a href="products/index.php" style="color: #2E8B57; font-weight: bold;">Products Page</a> once to initialize the data.</p>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem; margin-bottom: 4rem;">
            <?php foreach($featured_products as $product): ?>
                <div class="card" style="border: 1px solid #ddd; border-radius: 10px; overflow: hidden; background: white; transition: transform 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <div style="height: 200px; overflow: hidden; border-bottom: 1px solid #eee; background: #f8f9fa;">
                        <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    
                    <div class="card-body" style="padding: 1.5rem;">
                        <h3 style="margin: 0 0 0.5rem 0; font-size: 1.2rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo htmlspecialchars($product['name']); ?></h3>
                        
                        <div style="margin-bottom: 1rem;">
                            <span style="background: <?php echo getEcoRatingColor($product['eco_rating']); ?>; color: white; padding: 3px 8px; border-radius: 10px; font-size: 0.8rem; font-weight: bold;">
                                Eco Rating: <?php echo $product['eco_rating']; ?>
                            </span>
                        </div>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                            <span style="font-size: 1.2rem; font-weight: bold; color: #2E8B57;">$<?php echo number_format($product['price'], 2); ?></span>
                            <a href="products/view.php?id=<?php echo $product['id']; ?>" style="color: #2E8B57; text-decoration: none; font-weight: bold;">View Details →</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div style="background: #f8f9fa; padding: 4rem 2rem; border-radius: 10px; margin-bottom: 4rem; text-align: center;">
        <h2 style="color: #333; margin-bottom: 3rem;">Why Choose EcoHarbor?</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <div>
                <div style="font-size: 3.5rem; margin-bottom: 1rem;">🌍</div>
                <h3 style="margin-bottom: 0.5rem;">Sustainable</h3>
                <p style="color: #666;">All products are sourced with the planet in mind, ensuring minimal environmental impact.</p>
            </div>
            <div>
                <div style="font-size: 3.5rem; margin-bottom: 1rem;">♻️</div>
                <h3 style="margin-bottom: 0.5rem;">Recyclable</h3>
                <p style="color: #666;">Zero-waste packaging and recyclable materials are our standard.</p>
            </div>
            <div>
                <div style="font-size: 3.5rem; margin-bottom: 1rem;">🤝</div>
                <h3 style="margin-bottom: 0.5rem;">Ethical</h3>
                <p style="color: #666;">Fair trade practices and support for local artisans and communities.</p>
            </div>
        </div>
    </div>
</div>

<style>
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.15) !important;
    }
</style>

<?php include 'includes/footer.php'; ?>