<?php
// order_listacy.php - 订单列表管理页面
require_once 'config/config.php';

// 管理员认证
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}

$page_title = "Order Management - EcoHarbor";
include 'includes/header.php';

try {
    $ecom_db = getEcommerceDB();
    
    // 获取所有订单
    $query = "SELECT * FROM orders ORDER BY order_date DESC";
    $stmt = $ecom_db->query($query);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    $orders = [];
    $error = "Unable to load orders.";
}

// 处理订单状态更新
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['order_status'];
    
    try {
        $query = "UPDATE orders SET order_status = ? WHERE id = ?";
        $stmt = $ecom_db->prepare($query);
        $stmt->execute([$new_status, $order_id]);
        
        $_SESSION['success'] = 'Order status updated successfully!';
        header('Location: order_listacy.php');
        exit;
        
    } catch(PDOException $e) {
        $error = "Failed to update order status.";
    }
}
?>

<div class="admin-page">
    <div class="admin-header">
        <h1>📦 Order Management</h1>
        <p>Manage customer orders and track order status</p>
        <div class="admin-actions">
            <a href="admin_products.php" class="btn btn-secondary">← Back to Products</a>
        </div>
    </div>
    
    <?php if (isset($error)): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <div class="orders-management">
        <div class="stats-overview">
            <div class="stat-card">
                <h3><?php echo count($orders); ?></h3>
                <p>Total Orders</p>
            </div>
            <div class="stat-card">
                <h3><?php echo count(array_filter($orders, fn($o) => $o['order_status'] === 'pending')); ?></h3>
                <p>Pending</p>
            </div>
            <div class="stat-card">
                <h3><?php echo count(array_filter($orders, fn($o) => $o['order_status'] === 'processing')); ?></h3>
                <p>Processing</p>
            </div>
            <div class="stat-card">
                <h3><?php echo count(array_filter($orders, fn($o) => $o['order_status'] === 'delivered')); ?></h3>
                <p>Delivered</p>
            </div>
        </div>
        
        <div class="orders-table-container">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Items</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 2rem; color: #666;">
                                No orders found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($orders as $order): 
                            $items = json_decode($order['items'], true);
                            $item_count = count($items);
                        ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong>
                                    <br><small><?php echo htmlspecialchars($order['customer_email']); ?></small>
                                </td>
                                <td><?php echo date('M j, Y', strtotime($order['order_date'])); ?></td>
                                <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $order['order_status']; ?>">
                                        <?php echo ucfirst($order['order_status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php 
                                    $item_names = array_slice(array_column($items, 'name'), 0, 2);
                                    echo htmlspecialchars(implode(', ', $item_names));
                                    if ($item_count > 2) echo ' +' . ($item_count - 2) . ' more';
                                    ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-small btn-outline" 
                                                onclick="viewOrderDetails(<?php echo $order['id']; ?>)">
                                            👁️ View
                                        </button>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <select name="order_status" onchange="this.form.submit()" style="padding: 0.3rem; border: 1px solid #ddd; border-radius: 3px;">
                                                <option value="pending" <?php echo $order['order_status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="processing" <?php echo $order['order_status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                                <option value="shipped" <?php echo $order['order_status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                                <option value="delivered" <?php echo $order['order_status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                            </select>
                                            <input type="hidden" name="update_status" value="1">
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Order Details Modal -->
<div class="modal" id="order-details-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Order Details</h3>
            <button class="close-modal" onclick="closeOrderModal()">&times;</button>
        </div>
        <div class="modal-body" id="order-details-content">
            <!-- Order details will be loaded here -->
        </div>
    </div>
</div>

<style>
.orders-management {
    background: white;
    border-radius: 10px;
    padding: 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.stats-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 8px;
    text-align: center;
    border-left: 4px solid #2E8B57;
}

.stat-card h3 {
    font-size: 2rem;
    color: #2E8B57;
    margin-bottom: 0.5rem;
}

.orders-table {
    width: 100%;
    border-collapse: collapse;
}

.orders-table th {
    background: #f8f9fa;
    padding: 1rem;
    text-align: left;
    font-weight: bold;
    color: #2c3e50;
    border-bottom: 2px solid #e9ecef;
}

.orders-table td {
    padding: 1rem;
    border-bottom: 1px solid #e9ecef;
}

.status-badge {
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

.action-buttons {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.btn-small {
    padding: 0.4rem 0.8rem;
    font-size: 0.8rem;
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
    align-items: center;
    justify-content: center;
}

.modal.active {
    display: flex;
}

.modal-content {
    background: white;
    border-radius: 10px;
    width: 90%;
    max-width: 800px;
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

.modal-header h3 {
    color: #2E8B57;
    margin: 0;
}

.close-modal {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    color: #666;
}

.modal-body {
    padding: 1.5rem;
}
</style>

<script>
function viewOrderDetails(orderId) {
    // 在实际应用中，这里应该通过AJAX加载订单详情
    const content = `
        <div class="order-details">
            <h4>Order #${orderId} Details</h4>
            <p>Order details would be loaded here via AJAX in a production environment.</p>
            <p>This is a demo view. In a real application, detailed order information would be displayed here.</p>
        </div>
    `;
    
    document.getElementById('order-details-content').innerHTML = content;
    document.getElementById('order-details-modal').classList.add('active');
}

function closeOrderModal() {
    document.getElementById('order-details-modal').classList.remove('active');
}

// 点击模态框外部关闭
document.getElementById('order-details-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeOrderModal();
    }
});

// ESC键关闭
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeOrderModal();
    }
});
</script>

<?php include 'includes/footer.php'; ?>