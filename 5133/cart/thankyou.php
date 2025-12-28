<?php
// cart/thankyou.php - 订单确认页面
require_once '../config/config.php';
require_once '../includes/auth-check.php';

if (!isset($_SESSION['last_order_id'])) {
    header('Location: ../products/');
    exit;
}

$order_id = $_SESSION['last_order_id'];
unset($_SESSION['last_order_id']);

// 获取订单详情
try {
    $ecom_db = getEcommerceDB();
    $query = "SELECT * FROM orders WHERE id = ?";
    $stmt = $ecom_db->prepare($query);
    $stmt->execute([$order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        throw new Exception('Order not found');
    }
    
    $items = json_decode($order['items'], true);
    
} catch(Exception $e) {
    $_SESSION['error'] = 'Unable to load order details.';
    header('Location: ../products/');
    exit;
}

$page_title = "Order Confirmation - EcoHarbor";
include '../includes/header.php';
?>

<div class="thankyou-page">
    <div class="confirmation-header">
        <div class="success-icon">✅</div>
        <h1>Order Confirmed!</h1>
        <p class="subtitle">Thank you for your purchase, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!</p>
    </div>
    
    <div class="confirmation-details">
        <div class="order-info">
            <h3>Order Information</h3>
            <div class="info-grid">
                <div class="info-item">
                    <strong>Order ID:</strong>
                    <span>#<?php echo $order['id']; ?></span>
                </div>
                <div class="info-item">
                    <strong>Order Date:</strong>
                    <span><?php echo date('F j, Y g:i A', strtotime($order['order_date'])); ?></span>
                </div>
                <div class="info-item">
                    <strong>Total Amount:</strong>
                    <span class="amount">$<?php echo number_format($order['total_amount'], 2); ?></span>
                </div>
                <div class="info-item">
                    <strong>Status:</strong>
                    <span class="status status-<?php echo $order['order_status']; ?>">
                        <?php echo ucfirst($order['order_status']); ?>
                    </span>
                </div>
            </div>
        </div>
        
        <div class="order-items">
            <h3>Items Ordered</h3>
            <div class="items-list">
                <?php foreach($items as $product_id => $item): ?>
                    <div class="order-item">
                        <div class="item-info">
                            <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                            <p>Quantity: <?php echo $item['quantity']; ?> × $<?php echo number_format($item['price'], 2); ?></p>
                        </div>
                        <div class="item-total">
                            $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <?php if (!empty($order['shipping_address'])): ?>
        <div class="shipping-info">
            <h3>Shipping Address</h3>
            <div class="address-box">
                <p><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="eco-impact-message">
            <h3>🌱 Your Eco Impact</h3>
            <p>By choosing eco-friendly products, you've helped reduce plastic waste and carbon emissions. Thank you for making a sustainable choice!</p>
            <div class="impact-stats">
                <div class="impact-stat">
                    <strong>♻️ Plastic Reduced</strong>
                    <span>Approx. 2.5 kg</span>
                </div>
                <div class="impact-stat">
                    <strong>🌍 CO₂ Saved</strong>
                    <span>Approx. 5.8 kg</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="action-buttons">
        <a href="../order_history.php" class="btn btn-primary">View Order History</a>
        <a href="../products/" class="btn btn-outline">Continue Shopping</a>
        <a href="../index.php" class="btn btn-secondary">Back to Home</a>
    </div>
    
    <div class="support-info">
        <p>Need help with your order? <a href="../contact.php">Contact our support team</a></p>
    </div>
</div>

<style>
.thankyou-page {
    max-width: 800px;
    margin: 0 auto;
    padding: 0 20px;
}

.confirmation-header {
    text-align: center;
    margin-bottom: 3rem;
    padding: 2rem;
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.success-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.confirmation-header h1 {
    color: #2E8B57;
    margin-bottom: 0.5rem;
}

.subtitle {
    color: #666;
    font-size: 1.2rem;
}

.confirmation-details {
    display: flex;
    flex-direction: column;
    gap: 2rem;
    margin-bottom: 2rem;
}

.order-info, .order-items, .shipping-info, .eco-impact-message {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.order-info h3, .order-items h3, .shipping-info h3, .eco-impact-message h3 {
    color: #2E8B57;
    margin-bottom: 1.5rem;
    border-bottom: 2px solid #e9ecef;
    padding-bottom: 0.5rem;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.info-item {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 5px;
}

.amount {
    font-weight: bold;
    color: #2E8B57;
}

.status {
    padding: 0.3rem 0.8rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: bold;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-processing {
    background: #cce7ff;
    color: #004085;
}

.status-shipped {
    background: #d1ecf1;
    color: #0c5460;
}

.status-delivered {
    background: #d4edda;
    color: #155724;
}

.order-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    border-bottom: 1px solid #e9ecef;
}

.order-item:last-child {
    border-bottom: none;
}

.item-info h4 {
    margin-bottom: 0.5rem;
    color: #333;
}

.item-total {
    font-weight: bold;
    color: #2E8B57;
}

.address-box {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 5px;
    border-left: 4px solid #2E8B57;
}

.eco-impact-message {
    background: linear-gradient(135deg, #2E8B57, #3CB371);
    color: white;
}

.eco-impact-message h3 {
    color: white;
    border-bottom-color: rgba(255,255,255,0.3);
}

.impact-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-top: 1.5rem;
}

.impact-stat {
    text-align: center;
    padding: 1rem;
    background: rgba(255,255,255,0.1);
    border-radius: 8px;
}

.impact-stat strong {
    display: block;
    margin-bottom: 0.5rem;
}

.action-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-bottom: 2rem;
    flex-wrap: wrap;
}

.support-info {
    text-align: center;
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 8px;
}

.support-info a {
    color: #2E8B57;
    text-decoration: none;
    font-weight: bold;
}

@media (max-width: 768px) {
    .action-buttons {
        flex-direction: column;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include '../includes/footer.php'; ?>