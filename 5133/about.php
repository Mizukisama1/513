<?php
// about.php - 关于我们页面 (已修复：添加嵌入地图)
require_once 'config/config.php';

$page_title = "About EcoHarbor";
include 'includes/header.php';
?>

<div class="about-hero" style="background: linear-gradient(135deg, #2E8B57, #3CB371); color: white; padding: 3rem 0; text-align: center; margin-bottom: 3rem; border-radius: 10px;">
    <div class="container">
        <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">About EcoHarbor</h1>
        <p style="font-size: 1.2rem; opacity: 0.9;">Leading the way in sustainable e-commerce since 2024</p>
    </div>
</div>

<div class="container">
    <div class="about-section" style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 2rem;">
        <h2 style="color: #2E8B57; margin-bottom: 1.5rem; font-size: 2rem; border-bottom: 3px solid #3CB371; padding-bottom: 0.5rem; display: inline-block;">Our Mission</h2>
        <p style="font-size: 1.1rem; line-height: 1.8; color: #666; margin-bottom: 1rem;">
            EcoHarbor is committed to making sustainable living accessible to everyone. We believe that eco-friendly choices should be easy, affordable, and stylish.
        </p>
        <p style="font-size: 1.1rem; line-height: 1.8; color: #666;">
            Through careful curation and rigorous environmental assessment, we bring you products that not only reduce your carbon footprint but also enhance your quality of life.
        </p>
    </div>

    <div class="about-section" style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 2rem;">
        <h2 style="color: #2E8B57; margin-bottom: 1.5rem; font-size: 2rem; border-bottom: 3px solid #3CB371; padding-bottom: 0.5rem; display: inline-block;">Why Choose EcoHarbor</h2>
        <p style="font-size: 1.1rem; line-height: 1.8; color: #666; margin-bottom: 2rem;">
            We're more than just an e-commerce platform - we're a movement towards a more sustainable future. Here's what sets us apart:
        </p>
        
        <div class="features-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
            <div class="feature-card" style="background: #f8f9fa; padding: 2rem; border-radius: 10px; text-align: center; border: 2px solid #e9ecef; transition: all 0.3s;">
                <div class="feature-icon" style="font-size: 3rem; margin-bottom: 1rem;">🌱</div>
                <h3 style="color: #2E8B57; margin-bottom: 1rem; font-size: 1.3rem;">Eco-Certified</h3>
                <p style="color: #666; line-height: 1.6;">Every product undergoes strict environmental assessment and meets our sustainability standards.</p>
            </div>
            
            <div class="feature-card" style="background: #f8f9fa; padding: 2rem; border-radius: 10px; text-align: center; border: 2px solid #e9ecef; transition: all 0.3s;">
                <div class="feature-icon" style="font-size: 3rem; margin-bottom: 1rem;">♻️</div>
                <h3 style="color: #2E8B57; margin-bottom: 1rem; font-size: 1.3rem;">Sustainable Focus</h3>
                <p style="color: #666; line-height: 1.6;">We prioritize recyclable, compostable materials to minimize environmental impact.</p>
            </div>
            
            <div class="feature-card" style="background: #f8f9fa; padding: 2rem; border-radius: 10px; text-align: center; border: 2px solid #e9ecef; transition: all 0.3s;">
                <div class="feature-icon" style="font-size: 3rem; margin-bottom: 1rem;">📍</div>
                <h3 style="color: #2E8B57; margin-bottom: 1rem; font-size: 1.3rem;">Local Support</h3>
                <p style="color: #666; line-height: 1.6;">We champion local suppliers, reducing carbon footprint while supporting communities.</p>
            </div>
            
            <div class="feature-card" style="background: #f8f9fa; padding: 2rem; border-radius: 10px; text-align: center; border: 2px solid #e9ecef; transition: all 0.3s;">
                <div class="feature-icon" style="font-size: 3rem; margin-bottom: 1rem;">💚</div>
                <h3 style="color: #2E8B57; margin-bottom: 1rem; font-size: 1.3rem;">Transparency</h3>
                <p style="color: #666; line-height: 1.6;">Clear environmental impact reporting for every product you purchase.</p>
            </div>
        </div>
    </div>

    <div class="about-section" style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 2rem;">
        <h2 style="color: #2E8B57; margin-bottom: 1.5rem; font-size: 2rem; border-bottom: 3px solid #3CB371; padding-bottom: 0.5rem; display: inline-block;">Our Location</h2>
        <p style="font-size: 1.1rem; line-height: 1.8; color: #666; margin-bottom: 1.5rem;">
            Come visit our sustainable headquarters! We are located in the heart of the Innovation District.
        </p>
        
        <div class="map-container" style="position: relative; padding-bottom: 45%; height: 0; overflow: hidden; border-radius: 10px;">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.9916256937595!2d2.292292615509614!3d48.85837007928746!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66e2964e34e2d%3A0x8ddca9ee380ef7e0!2sEiffel%20Tower!5e0!3m2!1sen!2sus!4v1646757652314!5m2!1sen!2sus" 
                width="100%" 
                height="100%" 
                style="border:0; position: absolute; top: 0; left: 0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
        <p style="margin-top: 1rem; font-size: 0.9rem; color: #888;">* Example location shown. Replace iframe src with your actual business location.</p>
    </div>

    <div class="about-section" style="background: linear-gradient(135deg, #2E8B57, #3CB371); color: white; padding: 3rem; border-radius: 10px; text-align: center;">
        <h2 style="color: white; margin-bottom: 1.5rem; font-size: 2rem;">Join Our Mission</h2>
        <p style="font-size: 1.2rem; margin-bottom: 2rem; opacity: 0.9;">
            Together, we can create a more sustainable future. Every purchase you make supports eco-friendly practices and reduces environmental impact.
        </p>
        <a href="products/index.php" class="btn" style="display: inline-block; padding: 1rem 2rem; background: white; color: #2E8B57; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 1.1rem; transition: all 0.3s;">
            Start Shopping Sustainably
        </a>
    </div>
</div>

<style>
.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

@media (max-width: 768px) {
    .features-grid {
        grid-template-columns: 1fr;
    }
    .map-container {
        padding-bottom: 75%; /* 移动端增加高度比例 */
    }
}
</style>

<?php include 'includes/footer.php'; ?>