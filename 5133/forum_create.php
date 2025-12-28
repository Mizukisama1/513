<?php
// forum_create.php - 创建新主题
require_once 'config/config.php';
require_once 'includes/auth-check.php';

// 强制用户登录才能发帖
requireLogin();

$page_title = "Create New Topic - EcoHarbor";
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    
    // 使用 session 中的用户名，如果没有则用 User
    $user_name = $_SESSION['first_name'] ?? 'User';
    if (isset($_SESSION['last_name'])) {
        $user_name .= ' ' . $_SESSION['last_name'];
    }
    
    if ($title && $content) {
        try {
            $db = getWordPressDB();
            $db->beginTransaction();
            
            // 1. 插入主题
            $stmt = $db->prepare("INSERT INTO forum_topics (title, user_name) VALUES (?, ?)");
            $stmt->execute([$title, $user_name]);
            $topic_id = $db->lastInsertId();
            
            // 2. 插入第一条内容作为回复
            $stmt = $db->prepare("INSERT INTO forum_replies (topic_id, user_name, content) VALUES (?, ?, ?)");
            $stmt->execute([$topic_id, $user_name, $content]);
            
            $db->commit();
            
            header("Location: forum_view.php?id=" . $topic_id);
            exit;
            
        } catch(PDOException $e) {
            $db->rollBack();
            $error = "Failed to create topic: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<div class="container" style="max-width: 800px; margin-top: 2rem;">
    <a href="forum.php" class="btn btn-secondary" style="margin-bottom: 1rem;">← Back to Forum</a>
    
    <div class="card">
        <div class="card-header">
            <h2>📝 Create New Discussion</h2>
        </div>
        <div class="card-body">
            <?php if (isset($error)): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label style="display:block; margin-bottom:0.5rem; font-weight:bold;">Topic Title *</label>
                    <input type="text" name="title" class="form-control" required placeholder="What's on your mind?">
                </div>
                
                <div class="form-group">
                    <label style="display:block; margin-bottom:0.5rem; font-weight:bold;">Message *</label>
                    <textarea name="content" class="form-control" rows="8" required placeholder="Share your thoughts..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Post Topic</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>