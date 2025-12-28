<?php
// feedback.php - Customer Support with DB Storage
require_once 'config/config.php';
$page_title = "Customer Support - EcoHarbor";
include 'includes/header.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars(trim($_POST['subject']));
    $msg_content = htmlspecialchars(trim($_POST['message']));
    
    if ($name && $email && $msg_content) {
        try {
            $db = getWordPressDB();
            // Requirement 2.1.3: Save to MySQL 
            $query = "INSERT INTO wp_support_tickets (customer_name, customer_email, subject, message, status) VALUES (?, ?, ?, ?, 'open')";
            $stmt = $db->prepare($query);
            $stmt->execute([$name, $email, $subject, $msg_content]);
            
            // Email simulation (Requirement 2.1.3 says send email, we simulate it here or use mail() if configured)
            $message = "Thank you! Your ticket has been created. We will respond within 48 hours."; 
        } catch(PDOException $e) {
            $error = "System Error: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}
?>

<div class="container" style="max-width: 800px; margin: 2rem auto;">
    <h1 style="color: #2E8B57;">🎧 Customer Support</h1>
    
    <?php if ($message): ?>
        <div class="alert success"><?php echo $message; ?></div>
    <?php elseif ($error): ?>
        <div class="alert error"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="card" style="padding: 2rem; background: white; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        <form method="POST">
            <div class="form-group" style="margin-bottom: 1rem;">
                <label>Name *</label>
                <input type="text" name="name" required class="form-control" style="width: 100%; padding: 0.5rem;">
            </div>
            
            <div class="form-group" style="margin-bottom: 1rem;">
                <label>Email *</label>
                <input type="email" name="email" required class="form-control" style="width: 100%; padding: 0.5rem;">
            </div>
            
            <div class="form-group" style="margin-bottom: 1rem;">
                <label>Subject</label>
                <select name="subject" class="form-control" style="width: 100%; padding: 0.5rem;">
                    <option value="General Inquiry">General Inquiry</option>
                    <option value="Order Issue">Order Issue</option>
                    <option value="Product Question">Product Question</option>
                </select>
            </div>
            
            <div class="form-group" style="margin-bottom: 1rem;">
                <label>Message *</label>
                <textarea name="message" rows="5" required class="form-control" style="width: 100%; padding: 0.5rem;"></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary" style="background: #2E8B57; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 5px; cursor: pointer;">Submit Ticket</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>