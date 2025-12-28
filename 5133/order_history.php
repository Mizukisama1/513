<?php
// order_history.php - 订单历史页面 (已修复管理员误入报错的问题)
require_once 'config/config.php';
require_once 'includes/auth-check.php';

// === 关键修复开始 ===
// 检查是否有客户ID (user_id)
if (!isset($_SESSION['user_id'])) {
    // 情况1: 如果是管理员，重定向到后台订单管理页
    if (isset($_SESSION['admin_logged_in'])) {
        header("Location: order_listacy.php"); 
        exit;
    }
    
    // 情况2: 如果既不是客户也不是管理员，去登录页
    $_SESSION['error'] = "Please login to view your order history.";
    header("Location: customer_login.php");
    exit;
}
// === 关键修复结束 ===

$page_title = "Order History - EcoHarbor";
include 'includes/header.php';

try {
    $ecom_db = getEcommerceDB();
    
    // 获取用户订单
    $query = "SELECT * FROM orders WHERE customer_id = ? ORDER BY order_date DESC";
    $stmt = $ecom_db->prepare($query);
    $stmt->execute([$_SESSION['user_id']]); // 现在这里很安全，因为上面已经检查过 user_id 存在了
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    $orders = [];
    $error = "Unable to load order history.";
}
?>

<div class="order-history-page">
    <h1>Order History</h1>
    <p class="page-subtitle">Your past purchases and order details</p>
    
    <?php if (isset($error)): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <?php if (empty($orders)): ?>
        <div class="empty-state">
            <h2>📦 No Orders Yet</h2>
            <p>You haven't placed any orders yet. Start shopping to see your order history here.</p>
            <a href="products/" class="btn btn-primary">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="orders-list">
            <?php foreach($orders as $order): 
                $items = json_decode($order['items'], true);
                $item_count = 0;
                if (is_array($items)) {
                    foreach($items as $item) {
                        $item_count += $item['quantity'] ?? 0;
                    }
                }
            ?>
                <div class="order-card">
                    <div class="order-header">
                        <div class="order-info">
                            <h3>Order #<?php echo $order['id']; ?></h3>
                            <p class="order-date">Placed on <?php echo date('F j, Y', strtotime($order['order_date'])); ?></p>
                        </div>
                        <div class="order-status">
                            <span class="status-badge status-<?php echo $order['order_status']; ?>">
                                <?php echo ucfirst($order['order_status']); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="order-details">
                        <div class="order-items-preview">
                            <strong>Total Items: <?php echo $item_count; ?></strong>
                        </div>
                        
                        <div class="order-total">
                            <strong>Total: $<?php echo number_format($order['total_amount'], 2); ?></strong>
                        </div>
                    </div>
                    
                    <div class="order-actions">
                        <button class="btn btn-outline btn-small view-details" 
                                data-order-id="<?php echo $order['id']; ?>">
                            View Details
                        </button>
                    </div>
                    
                    <div class="order-details-modal" id="modal-<?php echo $order['id']; ?>">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3>Order Details #<?php echo $order['id']; ?></h3>
                                <button class="close-modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <div class="detail-section">
                                    <h4>Order Information</h4>
                                    <div class="detail-grid">
                                        <div class="detail-item">
                                            <strong>Order Date:</strong>
                                            <span><?php echo date('F j, Y g:i A', strtotime($order['order_date'])); ?></span>
                                        </div>
                                        <div class="detail-item">
                                            <strong>Status:</strong>
                                            <span class="status-badge status-<?php echo $order['order_status']; ?>">
                                                <?php echo ucfirst($order['order_status']); ?>
                                            </span>
                                        </div>
                                        <div class="detail-item">
                                            <strong>Total Amount:</strong>
                                            <span>$<?php echo number_format($order['total_amount'], 2); ?></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="detail-section">
                                    <h4>Items Ordered</h4>
                                    <div class="items-list">
                                        <?php if(is_array($items)): foreach($items as $product_id => $item): ?>
                                            <div class="detail-item">
                                                <div class="item-info">
                                                    <strong><?php echo htmlspecialchars($item['name'] ?? 'Product'); ?></strong>
                                                    <span>Quantity: <?php echo $item['quantity'] ?? 1; ?></span>
                                                </div>
                                                <div class="item-price">
                                                    $<?php echo number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 2); ?>
                                                </div>
                                            </div>
                                        <?php endforeach; endif; ?>
                                    </div>
                                </div>
                                
                                <?php if (!empty($order['shipping_address'])): ?>
                                <div class="detail-section">
                                    <h4>Shipping Address</h4>
                                    <div class="address-box">
                                        <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.order-history-page {
    max-width: 800px;
    margin: 0 auto;
    padding: 0 20px;
}

.page-subtitle {
    color: #666;
    text-align: center;
    margin-bottom: 2rem;
}

.orders-list {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.order-card {
    background: white;
    border-radius: 10px;
    padding: 1.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border-left: 4px solid #2E8B57;
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.order-info h3 {
    color: #333;
    margin-bottom: 0.5rem;
}

.order-date {
    color: #666;
    font-size: 0.9rem;
}

.status-badge {
    padding: 0.4rem 0.8rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: bold;
}

.status-pending { background: #fff3cd; color: #856404; }
.status-processing { background: #cce7ff; color: #004085; }
.status-shipped { background: #d1ecf1; color: #0c5460; }
.status-delivered { background: #d4edda; color: #155724; }
.status-cancelled { background: #f8d7da; color: #721c24; }

.order-details { margin-bottom: 1rem; }
.order-total { color: #2E8B57; font-weight: bold; }

/* Modal Styles */
.order-details-modal {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
    align-items: center;
    justify-content: center;
}

.order-details-modal.active { display: flex; }

.modal-content {
    background: white;
    border-radius: 10px;
    width: 90%;
    max-width: 600px;
    max-height: 80vh;
    overflow-y: auto;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    border-bottom: 1px solid #e9ecef;
}

.close-modal {
    background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #666;
}

.modal-body { padding: 1.5rem; }
.detail-section { margin-bottom: 2rem; }
.detail-item {
    display: flex; justify-content: space-between;
    padding: 0.75rem; background: #f8f9fa; border-radius: 5px; margin-bottom: 0.5rem;
}
.address-box { background: #f8f9fa; padding: 1rem; border-radius: 5px; }

.empty-state {
    text-align: center; padding: 3rem; background: white;
    border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

@media (max-width: 768px) {
    .order-header { flex-direction: column; gap: 1rem; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const viewButtons = document.querySelectorAll('.view-details');
    const modals = document.querySelectorAll('.order-details-modal');
    const closeButtons = document.querySelectorAll('.close-modal');
    
    viewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const orderId = this.getAttribute('data-order-id');
            const modal = document.getElementById('modal-' + orderId);
            if(modal) modal.classList.add('active');
        });
    });
    
    closeButtons.forEach(button => {
        button.addEventListener('click', function() {
            this.closest('.order-details-modal').classList.remove('active');
        });
    });
    
    window.addEventListener('click', function(e) {
        if (e.target.classList.contains('order-details-modal')) {
            e.target.classList.remove('active');
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>