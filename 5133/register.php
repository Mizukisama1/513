<?php
// register.php - 修复版本
// 必须在文件开头启动session，不能有任何输出

// 启动会话 - 这必须是文件的第一行代码
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/config.php';

// 处理注册逻辑
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    
    // 验证输入
    $errors = [];
    
    if (empty($first_name)) $errors[] = "First name is required.";
    if (empty($last_name)) $errors[] = "Last name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    
    if (empty($errors)) {
        try {
            $db = getWordPressDB();
            
            // 检查邮箱是否已存在
            $check_query = "SELECT id FROM wp_fc_subscribers WHERE email = ?";
            $check_stmt = $db->prepare($check_query);
            $check_stmt->execute([$email]);
            
            if ($check_stmt->rowCount() > 0) {
                $errors[] = "Email already registered. Please login instead.";
            } else {
                // 插入到 FluentCRM 订阅者表
                $query = "INSERT INTO wp_fc_subscribers 
                         (first_name, last_name, email, phone, status, created_at) 
                         VALUES (?, ?, ?, ?, 'subscribed', NOW())";
                $stmt = $db->prepare($query);
                $stmt->execute([$first_name, $last_name, $email, $phone]);
                
                $_SESSION['success'] = 'Registration successful! You can now login to your account.';
                
                // 重定向 - 必须在任何输出之前
                header('Location: customer_login.php');
                exit;
            }
            
        } catch(PDOException $e) {
            $errors[] = "Registration failed. Please try again.";
        }
    }
}

// 只有在没有重定向的情况下才设置页面标题和包含header
$page_title = "Register - EcoHarbor";
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>🌿 Join EcoHarbor</h1>
            <p>Create your account and start your sustainable shopping journey</p>
        </div>
        
        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <?php foreach($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" class="auth-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First Name *</label>
                    <input type="text" id="first_name" name="first_name" required 
                           value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="last_name">Last Name *</label>
                    <input type="text" id="last_name" name="last_name" required 
                           value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" required 
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" 
                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
            </div>
            
            <button type="submit" class="btn btn-primary btn-large">Create Account</button>
        </form>
        
        <div class="auth-footer">
            <p>Already have an account? <a href="customer_login.php">Login here</a></p>
        </div>
        
        <div class="demo-info">
            <p><strong>Demo Note:</strong> This simulates FluentCRM registration. In production, this would be handled by WordPress FluentCRM forms.</p>
        </div>
    </div>
</div>

<style>
.auth-container {
    max-width: 500px;
    margin: 2rem auto;
    padding: 0 20px;
}

.auth-card {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.auth-header {
    text-align: center;
    margin-bottom: 2rem;
}

.auth-header h1 {
    color: #2E8B57;
    margin-bottom: 0.5rem;
}

.auth-header p {
    color: #666;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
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

.form-group input {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
}

.btn-large {
    width: 100%;
    padding: 1rem;
    font-size: 1.1rem;
}

.auth-footer {
    text-align: center;
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid #eee;
}

.auth-footer a {
    color: #2E8B57;
    text-decoration: none;
}

.demo-info {
    margin-top: 1.5rem;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 5px;
    font-size: 0.9rem;
    color: #666;
}
</style>

<?php include 'includes/footer.php'; ?>