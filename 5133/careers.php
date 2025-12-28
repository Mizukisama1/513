<?php
// careers.php - 招聘页面（卡片式布局 + 自动滚动）
require_once 'config/config.php';
$page_title = "Join Our Team - EcoHarbor Careers";
include 'includes/header.php';

// === 1. 定义职位数据 (带高清配图) ===
$jobs = [
    [
        'title' => 'Sustainability Consultant',
        'type' => 'Full-time',
        'location' => 'Remote / Hybrid',
        'salary' => '$65k - $85k',
        'description' => 'Guide our partners in reducing their carbon footprint and implementing eco-friendly supply chains.',
        'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=500'
    ],
    [
        'title' => 'Web Developer',
        'type' => 'Full-time',
        'location' => 'Eco City Office',
        'salary' => '$70k - $95k',
        'description' => 'Maintain and improve our e-commerce platform using PHP, MySQL, and modern web technologies.',
        'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&q=80&w=500'
    ],
    [
        'title' => 'Green Logistics Manager',
        'type' => 'Full-time',
        'location' => 'Warehouse',
        'salary' => '$55k - $75k',
        'description' => 'Optimize our shipping routes to minimize emissions and manage plastic-free packaging inventory.',
        'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&q=80&w=500'
    ],
    [
        'title' => 'Customer Success Specialist',
        'type' => 'Part-time',
        'location' => 'Remote',
        'salary' => '$25 - $30 / hr',
        'description' => 'Help our customers choose the right sustainable products and handle inquiries with care.',
        'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=500'
    ]
];

// === 2. 处理表单提交 ===
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = htmlspecialchars(trim($_POST['full_name'] ?? ''));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $position = htmlspecialchars(trim($_POST['position'] ?? ''));
    $cover_letter = htmlspecialchars(trim($_POST['cover_letter'] ?? ''));
    
    // 文件上传处理
    if (isset($_FILES['cv_file']) && $_FILES['cv_file']['error'] == 0) {
        $allowed = ['pdf', 'doc', 'docx'];
        $filename = $_FILES['cv_file']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            $error = "Error: Only PDF, DOC, and DOCX files are allowed.";
        } else {
            // 确保上传目录存在
            $upload_dir = 'wp-content/uploads/cv_uploads/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            // 安全文件名
            $safe_name = preg_replace('/[^a-z0-9]/', '_', strtolower($full_name)) . '_cv_' . time() . '.' . $ext;
            $dest = $upload_dir . $safe_name;
            
            if (move_uploaded_file($_FILES['cv_file']['tmp_name'], $dest)) {
                // 存入数据库
                try {
                    $db = getWordPressDB(); // 使用 WP 数据库
                    $stmt = $db->prepare("INSERT INTO wp_job_applications (full_name, email, phone, position, cover_letter, cv_file_path) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$full_name, $email, $phone, $position, $cover_letter, $dest]);
                    $message = "✅ Application submitted successfully! We will contact you soon.";
                } catch(PDOException $e) {
                    $error = "Database Error: " . $e->getMessage();
                }
            } else {
                $error = "Failed to upload file.";
            }
        }
    } else {
        $error = "Please upload your CV.";
    }
}
?>

<div class="careers-hero" style="background: linear-gradient(135deg, #2E8B57, #3CB371); color: white; padding: 4rem 0; text-align: center; margin-bottom: 3rem;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 1rem;">Join Our Mission</h1>
        <p style="font-size: 1.2rem; opacity: 0.9;">Help us build a sustainable future for everyone.</p>
    </div>
</div>

<div class="container">
    
    <?php if ($message): ?>
        <div class="alert success" style="background: #d4edda; color: #155724; padding: 1rem; margin-bottom: 2rem; border-radius: 5px; border: 1px solid #c3e6cb;">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert error" style="background: #f8d7da; color: #721c24; padding: 1rem; margin-bottom: 2rem; border-radius: 5px; border: 1px solid #f5c6cb;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <h2 style="color: #333; margin-bottom: 2rem; text-align: center;">Open Positions</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem; margin-bottom: 4rem;">
        <?php foreach($jobs as $job): ?>
            <div class="card job-card" style="border: 1px solid #ddd; border-radius: 10px; overflow: hidden; background: white; transition: transform 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <div style="height: 180px; overflow: hidden;">
                    <img src="<?php echo $job['image']; ?>" alt="<?php echo $job['title']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                
                <div class="card-body" style="padding: 1.5rem;">
                    <h3 style="margin: 0 0 0.5rem 0; color: #2E8B57;"><?php echo $job['title']; ?></h3>
                    
                    <div style="margin-bottom: 1rem;">
                        <span style="background: #e8f5e9; color: #2E8B57; padding: 3px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold;"><?php echo $job['type']; ?></span>
                        <span style="background: #f8f9fa; color: #666; padding: 3px 8px; border-radius: 4px; font-size: 0.8rem; margin-left: 5px;"><?php echo $job['location']; ?></span>
                    </div>

                    <p style="color: #555; font-size: 0.95rem; line-height: 1.5; margin-bottom: 1rem; height: 4.5em; overflow: hidden;">
                        <?php echo $job['description']; ?>
                    </p>
                    
                    <p style="font-weight: bold; color: #333; margin-bottom: 1.5rem;">
                        Salary: <span style="font-weight: normal; color: #666;"><?php echo $job['salary']; ?></span>
                    </p>

                    <button onclick="applyForJob('<?php echo $job['title']; ?>')" class="btn btn-primary" style="width: 100%; padding: 0.75rem; background: #2E8B57; border: none; color: white; border-radius: 5px; cursor: pointer; font-weight: bold;">
                        Apply Now
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div id="application-section" style="background: #f9f9f9; padding: 3rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); max-width: 800px; margin: 0 auto;">
        <h2 style="text-align: center; color: #2E8B57; margin-bottom: 0.5rem;">Apply for a Position</h2>
        <p style="text-align: center; color: #666; margin-bottom: 2rem;">Please fill out the form below and attach your CV.</p>

        <form method="POST" enctype="multipart/form-data" id="apply-form">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Full Name *</label>
                    <input type="text" name="full_name" required class="form-control" style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Email Address *</label>
                    <input type="email" name="email" required class="form-control" style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Phone Number *</label>
                    <input type="text" name="phone" required class="form-control" style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Position *</label>
                    <select name="position" id="position-select" required class="form-control" style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px;">
                        <option value="">-- Select a Position --</option>
                        <?php foreach($jobs as $job): ?>
                            <option value="<?php echo $job['title']; ?>"><?php echo $job['title']; ?></option>
                        <?php endforeach; ?>
                        <option value="General Application">General Application</option>
                    </select>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Cover Letter</label>
                <textarea name="cover_letter" rows="5" class="form-control" style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px;" placeholder="Tell us why you're a great fit..."></textarea>
            </div>

            <div class="form-group" style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Upload CV (PDF, DOC, DOCX) *</label>
                <input type="file" name="cv_file" required accept=".pdf,.doc,.docx" class="form-control" style="width: 100%; padding: 0.5rem; background: white; border: 1px solid #ddd; border-radius: 5px;">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; background: #2E8B57; color: white; border: none; border-radius: 5px; font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: background 0.3s;">
                Submit Application
            </button>
        </form>
    </div>
</div>

<script>
// 简单的交互脚本：点击 "Apply Now" 自动滚动到底部并选中对应职位
function applyForJob(jobTitle) {
    const select = document.getElementById('position-select');
    const formSection = document.getElementById('application-section');
    
    // 设置下拉菜单的值
    select.value = jobTitle;
    
    // 平滑滚动到表单
    formSection.scrollIntoView({ behavior: 'smooth' });
}

// 简单的悬停效果
const cards = document.querySelectorAll('.job-card');
cards.forEach(card => {
    card.addEventListener('mouseenter', () => {
        card.style.transform = 'translateY(-5px)';
        card.style.boxShadow = '0 10px 20px rgba(0,0,0,0.1)';
    });
    card.addEventListener('mouseleave', () => {
        card.style.transform = 'translateY(0)';
        card.style.boxShadow = '0 4px 6px rgba(0,0,0,0.05)';
    });
});
</script>

<?php include 'includes/footer.php'; ?>