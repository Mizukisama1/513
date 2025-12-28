<?php
// cart/htmlayout.php - 购物车布局组件

/**
 * 显示购物车项目
 */
function displayCartItems($cart) {
    if (empty($cart)) {
        return '
        <div class="empty-cart" style="text-align: center; padding: 3rem; color: #666;">
            <h3>🛒 Your cart is empty</h3>
            <p>Browse our products and add items to your cart.</p>
            <a href="../products/index.php" class="btn" style="display: inline-block; padding: 0.75rem 1.5rem; background: #2E8B57; color: white; text-decoration: none; border-radius: 5px; margin-top: 1rem;">Start Shopping</a>
        </div>';
    }
    
    $html = '<div class="cart-items" style="display: flex; flex-direction: column; gap: 1rem;">';
    $total = 0;
    
    foreach($cart as $product_id => $item) {
        $subtotal = $item['price'] * $item['quantity'];
        $total += $subtotal;
        
        $html .= '
        <div class="cart-item" style="display: flex; justify-content: space-between; align-items: center; background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <div class="item-details" style="flex: 2;">
                <h4 style="margin: 0 0 0.5rem 0; color: #333;">' . htmlspecialchars($item['name']) . '</h4>
                <p style="margin: 0; color: #666;">$' . number_format($item['price'], 2) . ' each</p>
            </div>
            
            <div class="item-quantity" style="flex: 1;">
                <form action="update.php" method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                    <input type="hidden" name="product_id" value="' . $product_id . '">
                    <input type="number" name="quantity" value="' . $item['quantity'] . '" min="1" max="10" 
                           style="padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px; width: 70px;">
                    <button type="submit" class="btn" style="padding: 0.5rem 1rem; background: #2E8B57; color: white; border: none; border-radius: 5px; cursor: pointer;">Update</button>
                </form>
            </div>
            
            <div class="item-subtotal" style="flex: 1; text-align: right;">
                <strong style="color: #2E8B57;">$' . number_format($subtotal, 2) . '</strong>
            </div>
            
            <div class="item-remove" style="flex: 0.5;">
                <form action="remove.php" method="POST">
                    <input type="hidden" name="product_id" value="' . $product_id . '">
                    <button type="submit" class="btn" style="padding: 0.5rem 1rem; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer;">Remove</button>
                </form>
            </div>
        </div>';
    }
    
    // 总计
    $html .= '
    <div class="cart-total" style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: right;">
        <h3 style="margin: 0; color: #333;">Total: $' . number_format($total, 2) . '</h3>
    </div>';
    
    $html .= '</div>';
    
    return $html;
}

/**
 * 显示购物车操作按钮
 */
function displayCartActions() {
    return '
    <div class="cart-actions" style="display: flex; gap: 1rem; justify-content: center; margin-top: 2rem; flex-wrap: wrap;">
        <a href="../products/index.php" class="btn" style="padding: 0.75rem 1.5rem; background: #6c757d; color: white; text-decoration: none; border-radius: 5px;">Continue Shopping</a>
        <a href="checkout.php" class="btn" style="padding: 0.75rem 1.5rem; background: #2E8B57; color: white; text-decoration: none; border-radius: 5px;">Proceed to Checkout</a>
    </div>';
}

/**
 * 显示购物车摘要（用于侧边栏等）
 */
function displayCartSummary($cart) {
    if (empty($cart)) {
        return '<p>Your cart is empty</p>';
    }
    
    $item_count = 0;
    $total = 0;
    
    foreach($cart as $item) {
        $item_count += $item['quantity'];
        $total += $item['price'] * $item['quantity'];
    }
    
    return '
    <div class="cart-summary" style="background: #f8f9fa; padding: 1rem; border-radius: 8px;">
        <h4 style="margin: 0 0 1rem 0; color: #333;">Cart Summary</h4>
        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
            <span>Items:</span>
            <span>' . $item_count . '</span>
        </div>
        <div style="display: flex; justify-content: space-between; font-weight: bold; border-top: 1px solid #ddd; padding-top: 0.5rem;">
            <span>Total:</span>
            <span style="color: #2E8B57;">$' . number_format($total, 2) . '</span>
        </div>
        <a href="index.php" style="display: block; text-align: center; padding: 0.75rem; background: #2E8B57; color: white; text-decoration: none; border-radius: 5px; margin-top: 1rem;">View Cart</a>
    </div>';
}
?>