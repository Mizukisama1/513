<?php
// customer_login.php - 修复版本
// 注意：这必须是文件的第一行代码

// 启动会话
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

// 处理重定向逻辑
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    $errors = [];
    
    if (empty($email)) $errors[] = "Email is required.";
    if (empty($phone)) $errors[] = "Phone number is required.";
    
    if (empty($errors)) {
        // 模拟登录成功
        $_SESSION['user_id'] = 1;
        $_SESSION['email'] = $email;
        $_SESSION['first_name'] = 'Demo';
        $_SESSION['last_name'] = 'User';
        $_SESSION['phone'] = $phone;
        
        $_SESSION['success'] = "Welcome back, Demo!";
        
        // 重定向 - 必须在任何输出之前
        header('Location: index.php');
        exit;
    }
}

// 只有在没有重定向的情况下才继续
require_once 'config/config.php';
$page_title = "Login - EcoHarbor";
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>🔐 Customer Login</h1>
            <p>Access your EcoHarbor account</p>
        </div>
        
        <?php if (isset($errors) && !empty($errors)): ?>
            <div class="alert error">
                <?php foreach($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" class="auth-form">
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" required 
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number *</label>
                <input type="tel" id="phone" name="phone" required 
                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
            </div>
            
            <button type="submit" class="btn btn-primary btn-large">Login to Account</button>
        </form>
        
        <div class="auth-footer">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </div>
        
        <div class="demo-info">
            <p><strong>Demo Credentials:</strong><br>
            Email: john.green@email.com<br>
            Phone: +1234567890</p>
        </div>
    </div>
</div>

<style>
.auth-container {
    max-width: 400px;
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
    background: #2E8B57;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.btn-large:hover {
    background: #1f6b4a;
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
    text-align: center;
}
</style>

<?php include 'includes/footer.php'; ?>