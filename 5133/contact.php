<?php
// contact.php - 联系页面
require_once 'config/config.php';

$page_title = "Contact Us - EcoHarbor";
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // 这里可以添加邮件发送逻辑
    $_SESSION['success'] = 'Thank you for your message! We will get back to you soon.';
}
?>

<div class="contact-page">
    <h1 style="text-align: center; margin-bottom: 2rem; color: #2E8B57;">Contact Us</h1>
    
    <div class="contact-content" style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem;">
        <div class="contact-form" style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <h2 style="color: #2E8B57; margin-bottom: 1.5rem;">Send us a Message</h2>
            <form method="POST" action="">
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label for="name" style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">Name *</label>
                    <input type="text" id="name" name="name" required 
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                </div>
                
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">Email *</label>
                    <input type="email" id="email" name="email" required 
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                </div>
                
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label for="subject" style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">Subject</label>
                    <select id="subject" name="subject" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                        <option value="General Inquiry">General Inquiry</option>
                        <option value="Product Question">Product Question</option>
                        <option value="Order Support">Order Support</option>
                        <option value="Shipping Issue">Shipping Issue</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label for="message" style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">Message *</label>
                    <textarea id="message" name="message" rows="5" required 
                              style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem; resize: vertical;"></textarea>
                </div>
                
                <button type="submit" class="btn" style="width: 100%; padding: 1rem; background: #2E8B57; color: white; border: none; border-radius: 5px; font-size: 1.1rem; cursor: pointer; font-weight: bold; transition: all 0.3s;">
                    Send Message
                </button>
            </form>
        </div>
        
        <div class="contact-info" style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); height: fit-content;">
            <h2 style="color: #2E8B57; margin-bottom: 1.5rem;">Get in Touch</h2>
            <div class="contact-details">
                <div style="margin-bottom: 1.5rem;">
                    <h3 style="color: #333; margin-bottom: 0.5rem; font-size: 1.1rem;">📍 Address</h3>
                    <p style="color: #666; line-height: 1.6;">123 Green Street<br>Eco City, EC 12345</p>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <h3 style="color: #333; margin-bottom: 0.5rem; font-size: 1.1rem;">📞 Phone</h3>
                    <p style="color: #666;">+1 234 567 8900</p>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <h3 style="color: #333; margin-bottom: 0.5rem; font-size: 1.1rem;">📧 Email</h3>
                    <p style="color: #666;">info@ecoharbor.com</p>
                </div>
                
                <div>
                    <h3 style="color: #333; margin-bottom: 0.5rem; font-size: 1.1rem;">🕒 Business Hours</h3>
                    <p style="color: #666; line-height: 1.6;">
                        Monday - Friday: 9:00 AM - 6:00 PM<br>
                        Saturday: 10:00 AM - 4:00 PM<br>
                        Sunday: Closed
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.contact-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.btn:hover {
    background: #1f6b4a;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

@media (max-width: 768px) {
    .contact-content {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
}
</style>

<?php include 'includes/footer.php'; ?>