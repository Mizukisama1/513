<?php
// includes/footer.php - 统一页脚
?>
    </div>
    </main>

    <!-- 页脚 -->
    <footer class="site-footer" style="background: #2c3e50; color: white; padding: 3rem 0 1rem; margin-top: 3rem;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            <div class="footer-content" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
                
                <div class="footer-section">
                    <h3 style="color: #3CB371; margin-bottom: 1rem; font-size: 1.5rem;">🌿 EcoHarbor</h3>
                    <p style="color: #bdc3c7; line-height: 1.6;">Your trusted partner in sustainable living. Discover eco-friendly products that make a difference for our planet.</p>
                </div>
                
                <div class="footer-section">
                    <h4 style="color: white; margin-bottom: 1rem; font-size: 1.2rem;">Quick Links</h4>
                    <ul class="footer-links" style="list-style: none;">
                        <li style="margin-bottom: 0.5rem;">
                            <a href="<?php echo url(''); ?>" style="color: #bdc3c7; text-decoration: none; transition: color 0.3s;">Home</a>
                        </li>
                        <li style="margin-bottom: 0.5rem;">
                            <a href="<?php echo url('products/'); ?>" style="color: #bdc3c7; text-decoration: none; transition: color 0.3s;">Products</a>
                        </li>
                        <li style="margin-bottom: 0.5rem;">
                            <a href="<?php echo url('about.php'); ?>" style="color: #bdc3c7; text-decoration: none; transition: color 0.3s;">About Us</a>
                        </li>
                        <li style="margin-bottom: 0.5rem;">
                            <a href="<?php echo url('contact.php'); ?>" style="color: #bdc3c7; text-decoration: none; transition: color 0.3s;">Contact</a>
                        </li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4 style="color: white; margin-bottom: 1rem; font-size: 1.2rem;">Customer Service</h4>
                    <ul class="footer-links" style="list-style: none;">
                        <li style="margin-bottom: 0.5rem;">
                            <a href="<?php echo url('feedback.php'); ?>" style="color: #bdc3c7; text-decoration: none; transition: color 0.3s;">Feedback</a>
                        </li>
                        <li style="margin-bottom: 0.5rem;">
                            <a href="<?php echo url('list_customers.php'); ?>" style="color: #bdc3c7; text-decoration: none; transition: color 0.3s;">Customer List</a>
                        </li>
                        <li style="margin-bottom: 0.5rem;">
                            <a href="<?php echo url('register.php'); ?>" style="color: #bdc3c7; text-decoration: none; transition: color 0.3s;">Register</a>
                        </li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4 style="color: white; margin-bottom: 1rem; font-size: 1.2rem;">Contact Info</h4>
                    <div class="contact-info">
                        <p style="color: #bdc3c7; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span>📧</span> Email: info@ecoharbor.com
                        </p>
                        <p style="color: #bdc3c7; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span>📞</span> Phone: +1 234 567 8900
                        </p>
                        <p style="color: #bdc3c7; display: flex; align-items: center; gap: 0.5rem;">
                            <span>📍</span> Address: 123 Green Street, Eco City
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom" style="text-align: center; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1);">
                <p style="color: #95a5a6; margin: 0;">
                    &copy; 2024 EcoHarbor. All rights reserved. | 
                    Created by Zhang San | Student ID: 123456789
                </p>
            </div>
        </div>
    </footer>

    <script>
        // 交互增强脚本
        document.addEventListener('DOMContentLoaded', function() {
            // 页脚链接悬停效果
            const footerLinks = document.querySelectorAll('.footer-links a');
            footerLinks.forEach(link => {
                link.addEventListener('mouseenter', function() {
                    this.style.color = '#3CB371';
                });
                link.addEventListener('mouseleave', function() {
                    this.style.color = '#bdc3c7';
                });
            });
            
            // 按钮点击效果
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    if (this.getAttribute('disabled')) {
                        e.preventDefault();
                        return;
                    }
                    // 添加点击反馈
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });
            });
            
            // 购物车数量更新
            const quantityInputs = document.querySelectorAll('.quantity-input');
            quantityInputs.forEach(input => {
                input.addEventListener('change', function() {
                    if (this.value < 1) this.value = 1;
                    if (this.value > 10) this.value = 10;
                });
            });
        });
    </script>
</body>
</html>