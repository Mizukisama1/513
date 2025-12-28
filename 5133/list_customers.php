<?php
// list_customers.php - 显示 FluentCRM 客户列表
require_once 'config/config.php';

$page_title = "Customer List - EcoHarbor";
include 'includes/header.php';

try {
    $db = getWordPressDB();
    
    // 从 FluentCRM 表获取客户数据
    $query = "SELECT * FROM wp_fc_subscribers ORDER BY created_at DESC";
    $stmt = $db->query($query);
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    $customers = [];
    $error = "Failed to load customer data.";
}
?>

<div class="page-header">
    <h1>Registered Customers</h1>
    <p>All customers registered through FluentCRM system</p>
</div>

<?php if (isset($error)): ?>
    <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="customer-list-container">
    <?php if (empty($customers)): ?>
        <div class="empty-state">
            <h3>No Customers Found</h3>
            <p>No customers have registered yet.</p>
            <a href="register.php" class="btn btn-primary">Register First Customer</a>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table class="customer-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Registered Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($customers as $customer): ?>
                    <tr>
                        <td><?php echo $customer['id']; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']); ?></strong>
                        </td>
                        <td><?php echo htmlspecialchars($customer['email']); ?></td>
                        <td><?php echo htmlspecialchars($customer['phone']); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $customer['status']; ?>">
                                <?php echo ucfirst($customer['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M j, Y g:i A', strtotime($customer['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="stats-summary">
            <div class="stat-card">
                <h3><?php echo count($customers); ?></h3>
                <p>Total Customers</p>
            </div>
            <div class="stat-card">
                <h3><?php echo count(array_filter($customers, fn($c) => $c['status'] === 'subscribed')); ?></h3>
                <p>Active Subscribers</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.page-header {
    text-align: center;
    margin-bottom: 2rem;
}

.page-header h1 {
    color: #2E8B57;
    margin-bottom: 0.5rem;
}

.customer-list-container {
    background: white;
    border-radius: 10px;
    padding: 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.empty-state {
    text-align: center;
    padding: 3rem;
    color: #666;
}

.table-container {
    overflow-x: auto;
}

.customer-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 2rem;
}

.customer-table th {
    background: #f8f9fa;
    padding: 1rem;
    text-align: left;
    font-weight: bold;
    color: #2c3e50;
    border-bottom: 2px solid #e9ecef;
}

.customer-table td {
    padding: 1rem;
    border-bottom: 1px solid #e9ecef;
}

.customer-table tr:hover {
    background: #f8f9fa;
}

.status-badge {
    padding: 0.3rem 0.8rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: bold;
}

.status-subscribed {
    background: #d4edda;
    color: #155724;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-unsubscribed {
    background: #f8d7da;
    color: #721c24;
}

.stats-summary {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-top: 2rem;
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

.stat-card p {
    color: #666;
    margin: 0;
}
</style>

<?php include 'includes/footer.php'; ?>