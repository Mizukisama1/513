<?php
// cart/index.php - 购物车页面
require_once '../config/config.php';

// 检查登录状态
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'Please login to view your cart.';
    header('Location: ../customer_login.php');
    exit;
}

$page_title = "Shopping Cart - EcoHarbor";
include '../includes/header.php';

// 初始化购物车
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart = $_SESSION['cart'];
?>

<div class="cart-page">
    <h1>Shopping Cart</h1>
    
    <?php if (empty($cart)): ?>
        <div class="empty-cart">
            <h2>🛒 Your cart is empty</h2>
            <p>Browse our products and add items to your cart.</p>
            <a href="../products/index.php" class="btn">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="cart-items">
            <?php foreach($cart as $product_id => $item): ?>
                <div class="cart-item">
                    <div class="item-details">
                        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                        <p class="item-price">$<?php echo number_format($item['price'], 2); ?> each</p>
                    </div>
                    
                    <div class="item-quantity">
                        <form action="update.php" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="10">
                            <button type="submit" class="btn">Update</button>
                        </form>
                    </div>
                    
                    <div class="item-subtotal">
                        $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                    </div>
                    
                    <div class="item-remove">
                        <form action="remove.php" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                            <button type="submit" class="btn">Remove</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="cart-actions">
            <a href="../products/index.php" class="btn">Continue Shopping</a>
            <a href="checkout.php" class="btn">Proceed to Checkout</a>
        </div>
    <?php endif; ?>
</div>

<style>
.cart-page {
    max-width: 800px;
    margin: 0 auto;
    padding: 0 20px;
}

.empty-cart {
    text-align: center;
    padding: 3rem;
}

.cart-items {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-bottom: 2rem;
}

.cart-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    padding: 1.5rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.cart-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.btn {
    padding: 0.75rem 1.5rem;
    background: #2E8B57;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}
</style>

<?php include '../includes/footer.php'; ?>