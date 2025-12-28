<?php
// cart/checkout.php - 结账页面
require_once '../config/config.php';
require_once '../includes/auth-check.php';

if (empty($_SESSION['cart'])) {
    header('Location: ../products/');
    exit;
}

$cart = $_SESSION['cart'];
$total_amount = 0;
$total_items = 0;

// 计算总价
foreach ($cart as $item) {
    $total_amount += $item['price'] * $item['quantity'];
    $total_items += $item['quantity'];
}

$shipping_cost = 5.00;
$final_total = $total_amount + $shipping_cost;

// 处理结账
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $shipping_address = trim($_POST['shipping_address'] ?? '');
    $payment_method = $_POST['payment_method'] ?? 'credit_card';
    
    if (empty($shipping_address)) {
        $_SESSION['error'] = 'Please provide a shipping address.';
    } else {
        try {
            $ecom_db = getEcommerceDB();
            
            // 创建订单
            $query = "INSERT INTO orders 
                     (customer_id, customer_name, customer_email, customer_phone, 
                      total_amount, order_status, items, shipping_address) 
                     VALUES (?, ?, ?, ?, ?, 'pending', ?, ?)";
            
            $stmt = $ecom_db->prepare($query);
            $stmt->execute([
                $_SESSION['user_id'],
                $_SESSION['first_name'] . ' ' . $_SESSION['last_name'],
                $_SESSION['email'],
                $_SESSION['phone'] ?? '',
                $final_total,
                json_encode($cart),
                $shipping_address
            ]);
            
            $order_id = $ecom_db->lastInsertId();
            
            // 清空购物车
            $_SESSION['cart'] = [];
            
            // 保存订单ID用于确认页面
            $_SESSION['last_order_id'] = $order_id;
            
            $_SESSION['success'] = 'Order placed successfully! Thank you for your purchase.';
            header('Location: thankyou.php');
            exit;
            
        } catch(PDOException $e) {
            $_SESSION['error'] = 'Order failed. Please try again.';
        }
    }
}

$page_title = "Checkout - EcoHarbor";
include '../includes/header.php';
?>

<div class="checkout-page">
    <h1>Checkout</h1>
    
    <div class="checkout-content">
        <div class="checkout-form">
            <form method="POST" action="">
                <div class="form-section">
                    <h3>Shipping Information</h3>
                    
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" required 
                               value="<?php echo htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required 
                               value="<?php echo htmlspecialchars($_SESSION['email']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($_SESSION['phone'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="shipping_address">Shipping Address *</label>
                        <textarea id="shipping_address" name="shipping_address" rows="4" required 
                                  placeholder="Enter your complete shipping address including street, city, state, and zip code"></textarea>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3>Payment Method</h3>
                    
                    <div class="payment-options">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="credit_card" checked>
                            <span>💳 Credit Card</span>
                        </label>
                        
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="paypal">
                            <span>📊 PayPal</span>
                        </label>
                        
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="bank_transfer">
                            <span>🏦 Bank Transfer</span>
                        </label>
                    </div>
                    
                    <div class="payment-details" id="credit_card_details">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="card_number">Card Number</label>
                                <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="expiry_date">Expiry Date</label>
                                <input type="text" id="expiry_date" name="expiry_date" placeholder="MM/YY">
                            </div>
                            
                            <div class="form-group">
                                <label for="cvv">CVV</label>
                                <input type="text" id="cvv" name="cvv" placeholder="123">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="order-summary-section">
                    <h3>Order Summary</h3>
                    <div class="order-summary">
                        <?php foreach($cart as $product_id => $item): ?>
                            <div class="order-item">
                                <span><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['quantity']; ?></span>
                                <span>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="order-item">
                            <span>Shipping</span>
                            <span>$<?php echo number_format($shipping_cost, 2); ?></span>
                        </div>
                        
                        <div class="order-item total">
                            <span>Total Amount</span>
                            <span>$<?php echo number_format($final_total, 2); ?></span>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-large btn-block">
                        Place Order - $<?php echo number_format($final_total, 2); ?>
                    </button>
                    
                    <p class="security-note">
                        🔒 Your payment information is secure and encrypted.
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.checkout-page {
    max-width: 800px;
    margin: 0 auto;
    padding: 0 20px;
}

.checkout-content {
    background: white;
    border-radius: 10px;
    padding: 2rem;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.form-section {
    margin-bottom: 2rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid #e9ecef;
}

.form-section h3 {
    color: #2E8B57;
    margin-bottom: 1.5rem;
    font-size: 1.3rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: bold;
    color: #333;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
}

.form-group textarea {
    resize: vertical;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.payment-options {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.payment-option {
    display: flex;
    align-items: center;
    padding: 1rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    cursor: pointer;
    transition: border-color 0.3s;
}

.payment-option:hover {
    border-color: #2E8B57;
}

.payment-option input[type="radio"] {
    margin-right: 1rem;
}

.payment-option span {
    font-weight: bold;
}

.payment-details {
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.order-summary-section {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 8px;
    margin-top: 2rem;
}

.order-summary-section h3 {
    color: #2E8B57;
    margin-bottom: 1rem;
}

.order-summary {
    margin-bottom: 1.5rem;
}

.order-item {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
    border-bottom: 1px solid #dee2e6;
}

.order-item.total {
    font-weight: bold;
    font-size: 1.2rem;
    color: #2E8B57;
    border-bottom: none;
    border-top: 2px solid #dee2e6;
    margin-top: 0.5rem;
}

.btn-block {
    width: 100%;
    display: block;
}

.security-note {
    text-align: center;
    color: #6c757d;
    font-size: 0.9rem;
    margin-top: 1rem;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .payment-options {
        flex-direction: column;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentOptions = document.querySelectorAll('input[name="payment_method"]');
    const creditCardDetails = document.getElementById('credit_card_details');
    
    function togglePaymentDetails() {
        const selectedMethod = document.querySelector('input[name="payment_method"]:checked').value;
        
        if (selectedMethod === 'credit_card') {
            creditCardDetails.style.display = 'block';
        } else {
            creditCardDetails.style.display = 'none';
        }
    }
    
    paymentOptions.forEach(option => {
        option.addEventListener('change', togglePaymentDetails);
    });
    
    // 初始状态
    togglePaymentDetails();
});
</script>

<?php include '../includes/footer.php'; ?>