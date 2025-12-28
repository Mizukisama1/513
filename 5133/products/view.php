<?php
// products/view.php - 产品详情页面
require_once '../config/config.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$product_id = $_GET['id'];

// 读取产品数据
$products_file = '../data/products.json';
$products_data = json_decode(file_get_contents($products_file), true);
$products = $products_data['products'] ?? [];

// 查找指定产品
$product = null;
foreach ($products as $p) {
    if ($p['id'] === $product_id) {
        $product = $p;
        break;
    }
}

if (!$product) {
    header("Location: index.php");
    exit();
}

$page_title = $product['name'] . " - EcoHarbor";
include '../includes/header.php';

$eco_color = getEcoRatingColor($product['eco_rating']);
$eco_label = getEcoRatingLabel($product['eco_rating']);
?>

<div class="product-detail-page">
    <div class="product-detail">
        <div class="product-gallery">
            <div class="main-image">
                <div class="image-placeholder">
                    <span>📷</span>
                    <p>Product Image</p>
                </div>
            </div>
        </div>
        
        <div class="product-info">
            <div class="eco-badge large" style="background-color: <?php echo $eco_color; ?>">
                <?php echo $eco_label; ?> (<?php echo $product['eco_rating']; ?>%)
            </div>
            
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <p class="product-category">Category: <?php echo htmlspecialchars($product['category']); ?></p>
            
            <div class="product-description">
                <p><?php echo htmlspecialchars($product['description']); ?></p>
            </div>
            
            <div class="product-specs">
                <h3>Environmental Impact</h3>
                <div class="specs-grid">
                    <div class="spec-item">
                        <strong>Carbon Footprint:</strong>
                        <span><?php echo formatCarbonFootprint($product['carbon_footprint']); ?></span>
                    </div>
                    <div class="spec-item">
                        <strong>Recyclability Score:</strong>
                        <span><?php echo number_format($product['recyclability_score'] * 100, 0); ?>%</span>
                    </div>
                    <div class="spec-item">
                        <strong>Compostable:</strong>
                        <span><?php echo $product['is_compostable'] ? '✅ Yes' : '❌ No'; ?></span>
                    </div>
                    <div class="spec-item">
                        <strong>Local Product:</strong>
                        <span><?php echo $product['is_local'] ? '✅ Yes' : '❌ No'; ?></span>
                    </div>
                    <div class="spec-item">
                        <strong>Stock Available:</strong>
                        <span><?php echo $product['stock_quantity']; ?> units</span>
                    </div>
                </div>
            </div>
            
            <?php if (!empty($product['features'])): ?>
            <div class="product-features">
                <h3>Key Features</h3>
                <ul>
                    <?php foreach($product['features'] as $feature): ?>
                        <li><?php echo htmlspecialchars($feature); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <div class="product-purchase">
                <div class="price">$<?php echo number_format($product['price'], 2); ?></div>
                <div class="stock-status">
                    <?php if ($product['stock_quantity'] > 0): ?>
                        <span class="in-stock">✅ In Stock (<?php echo $product['stock_quantity']; ?> available)</span>
                    <?php else: ?>
                        <span class="out-of-stock">❌ Out of Stock</span>
                    <?php endif; ?>
                </div>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <form action="../cart/add.php" method="POST" class="purchase-form">
                        <div class="quantity-selector">
                            <label for="quantity">Quantity:</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" 
                                   max="<?php echo $product['stock_quantity']; ?>" 
                                   <?php echo $product['stock_quantity'] == 0 ? 'disabled' : ''; ?>>
                        </div>
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                        <input type="hidden" name="price" value="<?php echo $product['price']; ?>">
                        <button type="submit" class="btn btn-primary btn-large" 
                                <?php echo $product['stock_quantity'] == 0 ? 'disabled' : ''; ?>>
                            <?php echo $product['stock_quantity'] == 0 ? 'Out of Stock' : 'Add to Cart'; ?>
                        </button>
                    </form>
                <?php else: ?>
                    <div class="login-prompt">
                        <p>Please <a href="../customer_login.php">login</a> to purchase this product.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="related-actions">
        <a href="index.php" class="btn btn-outline">← Back to Products</a>
        <a href="../cart/" class="btn btn-secondary">View Cart</a>
    </div>
</div>

<style>
.product-detail-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.product-detail {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    margin-bottom: 2rem;
}

.product-gallery {
    background: white;
    border-radius: 10px;
    padding: 2rem;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.main-image {
    height: 400px;
    background: linear-gradient(135deg, #e9ecef, #dee2e6);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
}

.image-placeholder span {
    font-size: 4rem;
    color: #6c757d;
    margin-bottom: 1rem;
}

.product-info {
    background: white;
    border-radius: 10px;
    padding: 2rem;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.eco-badge.large {
    display: inline-block;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: bold;
    margin-bottom: 1rem;
}

.product-info h1 {
    color: #333;
    margin-bottom: 0.5rem;
    font-size: 2rem;
}

.product-category {
    color: #6c757d;
    margin-bottom: 1.5rem;
    font-size: 1.1rem;
}

.product-description {
    margin-bottom: 2rem;
}

.product-description p {
    line-height: 1.6;
    color: #666;
    font-size: 1.1rem;
}

.product-specs {
    margin-bottom: 2rem;
}

.product-specs h3 {
    color: #2E8B57;
    margin-bottom: 1rem;
    font-size: 1.3rem;
}

.specs-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.spec-item {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 5px;
}

.spec-item strong {
    color: #333;
}

.product-features {
    margin-bottom: 2rem;
}

.product-features h3 {
    color: #2E8B57;
    margin-bottom: 1rem;
    font-size: 1.3rem;
}

.product-features ul {
    list-style: none;
    padding: 0;
}

.product-features li {
    padding: 0.5rem 0;
    border-bottom: 1px solid #eee;
    color: #666;
}

.product-features li:before {
    content: "✓ ";
    color: #2E8B57;
    font-weight: bold;
}

.product-purchase {
    border-top: 2px solid #e9ecef;
    padding-top: 2rem;
}

.price {
    font-size: 2rem;
    font-weight: bold;
    color: #2E8B57;
    margin-bottom: 1rem;
}

.stock-status {
    margin-bottom: 1.5rem;
}

.in-stock {
    color: #28a745;
    font-weight: bold;
}

.out-of-stock {
    color: #dc3545;
    font-weight: bold;
}

.quantity-selector {
    margin-bottom: 1.5rem;
}

.quantity-selector label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: bold;
    color: #333;
}

.quantity-selector input {
    width: 100px;
    padding: 0.5rem;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
}

.btn-large {
    padding: 1rem 2rem;
    font-size: 1.1rem;
}

.login-prompt {
    text-align: center;
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 5px;
}

.login-prompt a {
    color: #2E8B57;
    text-decoration: none;
    font-weight: bold;
}

.related-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 2rem;
}

@media (max-width: 768px) {
    .product-detail {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .specs-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include '../includes/footer.php'; ?>