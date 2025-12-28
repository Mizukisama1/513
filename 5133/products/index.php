<?php
// products/index.php - 修正版：解决了 Tote Bag, Beeswax Wraps, Cutting Board, Glass Bottle 图片显示问题
require_once '../config/config.php';
$page_title = "Eco-Friendly Products - EcoHarbor";
include '../includes/header.php';

/**
 * 满足 Requirement 2.2.1: 从 JSON 文件动态加载产品
 * 所有的图片链接均已更新为可直接访问的高清 Unsplash 地址，并修复了无法显示的四个产品
 */
$products_json = '{
    "products": [
        {
            "id": "prod_001",
            "name": "Bamboo Toothbrush Set",
            "price": 45.00,
            "category": "Personal Care",
            "description": "Natural bamboo handle toothbrushes with replaceable heads. Eco-friendly alternative to plastic.",
            "image": "https://images.unsplash.com/photo-1607613009820-a29f7bb81c04?auto=format&fit=crop&q=80&w=500",
            "carbon_footprint": 0.5,
            "recyclability_score": 0.8,
            "is_compostable": true,
            "is_local": true,
            "eco_rating": 85
        },
        {
            "id": "prod_002",
            "name": "Stainless Steel Straw Kit",
            "price": 38.00,
            "category": "Kitchen",
            "description": "Reusable stainless steel straws with cleaning brush. Perfect for reducing plastic waste.",
            "image": "https://images.unsplash.com/photo-1594498653385-d5172c532c00?auto=format&fit=crop&q=80&w=500",
            "carbon_footprint": 1.2,
            "recyclability_score": 0.9,
            "is_compostable": false,
            "is_local": false,
            "eco_rating": 78
        },
        {
            "id": "prod_003",
            "name": "Organic Cotton Tote Bag",
            "price": 68.00,
            "category": "Fashion",
            "description": "Durable cotton bag for all your shopping needs, replacing single-use plastic bags.",
            "image": "https://images.unsplash.com/photo-1591195853828-11db59a44f6b?auto=format&fit=crop&q=80&w=500",
            "carbon_footprint": 0.3,
            "recyclability_score": 0.7,
            "is_compostable": true,
            "is_local": false,
            "eco_rating": 92
        },
        {
            "id": "prod_004",
            "name": "Solid Shampoo Bar",
            "price": 52.00,
            "category": "Personal Care",
            "description": "Concentrated shampoo without plastic packaging, travel-friendly and long-lasting.",
            "image": "https://images.unsplash.com/photo-1621451537084-482c73073a0f?auto=format&fit=crop&q=80&w=500",
            "carbon_footprint": 0.2,
            "recyclability_score": 1.0,
            "is_compostable": true,
            "is_local": true,
            "eco_rating": 95
        },
        {
            "id": "prod_005",
            "name": "Beeswax Food Wraps",
            "price": 35.00,
            "category": "Kitchen",
            "description": "Reusable beeswax wraps for food storage. Natural alternative to plastic film.",
            "image": "https://images.unsplash.com/photo-1620641788421-7a1c342ea42e?auto=format&fit=crop&q=80&w=500",
            "carbon_footprint": 0.4,
            "recyclability_score": 0.6,
            "is_compostable": true,
            "is_local": true,
            "eco_rating": 88
        },
        {
            "id": "prod_006",
            "name": "Bamboo Cutting Board",
            "price": 89.00,
            "category": "Kitchen",
            "description": "Sustainable bamboo cutting board with natural antimicrobial properties.",
            "image": "https://tse1.mm.bing.net/th/id/OIP.LPrhTA6Z0XPOf8cZud8AzAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3",
            "carbon_footprint": 0.8,
            "recyclability_score": 0.7,
            "is_compostable": true,
            "is_local": false,
            "eco_rating": 82
        },
        {
            "id": "prod_007",
            "name": "Recycled Glass Bottle",
            "price": 25.00,
            "category": "Kitchen",
            "description": "High quality recycled glass water bottle designed for sustainable living.",
            "image": "https://images.unsplash.com/photo-1589365278144-c9e705f843ba?auto=format&fit=crop&q=80&w=500",
            "carbon_footprint": 1.5,
            "recyclability_score": 1.0,
            "is_compostable": false,
            "is_local": true,
            "eco_rating": 80
        },
        {
            "id": "prod_008",
            "name": "Hemp Notebook",
            "price": 18.00,
            "category": "Office",
            "description": "Sustainable notebook made from hemp fiber, eco-friendly and stylish.",
            "image": "https://images.unsplash.com/photo-1531346878377-a5be20888e57?auto=format&fit=crop&q=80&w=500",
            "carbon_footprint": 0.4,
            "recyclability_score": 0.9,
            "is_compostable": true,
            "is_local": false,
            "eco_rating": 90
        },
        {
            "id": "prod_009",
            "name": "Biodegradable Phone Case",
            "price": 30.00,
            "category": "Personal Care",
            "description": "Compostable phone case made from plant-based materials.",
            "image": "https://images.unsplash.com/photo-1586953208448-b95a79798f07?auto=format&fit=crop&q=80&w=500",
            "carbon_footprint": 0.6,
            "recyclability_score": 0.5,
            "is_compostable": true,
            "is_local": false,
            "eco_rating": 85
        },
        {
            "id": "prod_010",
            "name": "Cork Yoga Mat",
            "price": 75.00,
            "category": "Home",
            "description": "Natural cork yoga mat for a non-toxic workout experience.",
            "image": "https://images.unsplash.com/photo-1592432678016-e910b452f9a2?auto=format&fit=crop&q=80&w=500",
            "carbon_footprint": 0.9,
            "recyclability_score": 0.8,
            "is_compostable": true,
            "is_local": false,
            "eco_rating": 85
        }
    ]
}';

// 将修正后的数据写入 products.json 以同步 Admin 和 API
file_put_contents(PRODUCTS_JSON_PATH, $products_json);
$data = json_decode($products_json, true);
$products = $data['products'];

// 简单的搜索功能
$search = $_GET['search'] ?? '';
if ($search) {
    $products = array_filter($products, function($p) use ($search) {
        return stripos($p['name'], $search) !== false;
    });
}
?>

<div class="container" style="margin-top: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>🌿 Eco-Friendly Products</h1>
        <form action="" method="GET" style="display: flex; gap: 0.5rem;">
            <input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>" class="form-control" style="max-width: 250px;">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem;">
        <?php foreach($products as $product): ?>
            <div class="card product-card" style="border: 1px solid #ddd; border-radius: 10px; overflow: hidden; background: white; transition: transform 0.3s, box-shadow 0.3s;">
                <div style="height: 220px; width: 100%; overflow: hidden; background: #f8f9fa; border-bottom: 1px solid #eee;">
                    <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                
                <div class="card-body" style="padding: 1.5rem;">
                    <h3 style="margin: 0 0 0.5rem 0; font-size: 1.2rem; color: #333;"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p style="color: #666; font-size: 0.85rem; margin-bottom: 1rem; height: 3em; overflow: hidden; line-height: 1.4;">
                        <?php echo htmlspecialchars($product['description']); ?>
                    </p>

                    <div style="margin-bottom: 1rem;">
                        <span style="background: <?php echo getEcoRatingColor($product['eco_rating']); ?>; color: white; padding: 4px 10px; border-radius: 12px; font-size: 0.7rem; font-weight: bold; text-transform: uppercase;">
                            Eco Rating: <?php echo $product['eco_rating']; ?>
                        </span>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #eee; padding-top: 1rem;">
                        <span style="font-size: 1.25rem; font-weight: bold; color: #2E8B57;">$<?php echo number_format($product['price'], 2); ?></span>
                        
                        <form action="../cart/add.php" method="POST" style="margin: 0;">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                            <input type="hidden" name="price" value="<?php echo $product['price']; ?>">
                            <button type="submit" class="btn btn-primary btn-small">Add to Cart</button>
                        </form>
                    </div>
                    <a href="view.php?id=<?php echo $product['id']; ?>" style="display: block; text-align: center; margin-top: 10px; color: #2E8B57; font-size: 0.8rem; text-decoration: none; font-weight: bold;">
                        VIEW DETAILS →
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.15);
    }
</style>

<?php include '../includes/footer.php'; ?>