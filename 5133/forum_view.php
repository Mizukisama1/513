<?php
// forum_view.php - 查看主题及回复
require_once 'config/config.php';

$topic_id = $_GET['id'] ?? 0;
$db = getWordPressDB();

// 获取主题信息
$stmt = $db->prepare("SELECT * FROM forum_topics WHERE id = ?");
$stmt->execute([$topic_id]);
$topic = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$topic) {
    header("Location: forum.php");
    exit;
}

// 增加浏览量
$db->exec("UPDATE forum_topics SET views = views + 1 WHERE id = $topic_id");

// 处理新回复
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reply_content'])) {
    // 检查登录
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        header("Location: customer_login.php");
        exit;
    }
    
    $content = trim($_POST['reply_content']);
    $user_name = ($_SESSION['first_name'] ?? 'User') . ' ' . ($_SESSION['last_name'] ?? '');
    
    if ($content) {
        $stmt = $db->prepare("INSERT INTO forum_replies (topic_id, user_name, content) VALUES (?, ?, ?)");
        $stmt->execute([$topic_id, $user_name, $content]);
        
        // 刷新页面以显示新回复
        header("Location: forum_view.php?id=" . $topic_id);
        exit;
    }
}

// 获取所有回复
$stmt = $db->prepare("SELECT * FROM forum_replies WHERE topic_id = ? ORDER BY created_at ASC");
$stmt->execute([$topic_id]);
$replies = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = $topic['title'] . " - Forum";
include 'includes/header.php';
?>

<div class="container" style="margin-top: 2rem; max-width: 900px;">
    <div style="margin-bottom: 1rem;">
        <a href="forum.php" class="btn btn-outline">← Back to Topics</a>
    </div>

    <div class="topic-header" style="margin-bottom: 2rem; border-bottom: 2px solid #eee; padding-bottom: 1rem;">
        <h1 style="color: #2E8B57; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($topic['title']); ?></h1>
        <div style="color: #666; font-size: 0.9rem;">
            Started by <strong><?php echo htmlspecialchars($topic['user_name']); ?></strong> 
            on <?php echo date('F j, Y', strtotime($topic['created_at'])); ?> 
            • 👁️ <?php echo $topic['views']; ?> Views
        </div>
    </div>

    <div class="discussion-thread">
        <?php foreach($replies as $index => $reply): ?>
            <div class="post-card" style="display: flex; gap: 1rem; background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 1.5rem; border-left: 4px solid <?php echo $index === 0 ? '#2E8B57' : '#ddd'; ?>;">
                <div class="post-meta" style="min-width: 120px; border-right: 1px solid #eee; padding-right: 1rem;">
                    <div style="font-weight: bold; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($reply['user_name']); ?></div>
                    <div style="font-size: 0.8rem; color: #999;">
                        <?php echo $index === 0 ? 'Topic Author' : 'Member'; ?><br>
                        <?php echo date('M j, Y', strtotime($reply['created_at'])); ?><br>
                        <?php echo date('g:i A', strtotime($reply['created_at'])); ?>
                    </div>
                </div>
                <div class="post-content" style="flex: 1; line-height: 1.6;">
                    <?php echo nl2br(htmlspecialchars($reply['content'])); ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="reply-section" style="margin-top: 3rem; background: #f8f9fa; padding: 2rem; border-radius: 10px;">
        <h3>↩️ Leave a Reply</h3>
        <?php if (isset($_SESSION['user_id'])): ?>
            <form method="POST">
                <div class="form-group">
                    <textarea name="reply_content" class="form-control" rows="5" required placeholder="Type your reply here..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Post Reply</button>
            </form>
        <?php else: ?>
            <div style="text-align: center; padding: 2rem; background: white; border-radius: 5px;">
                <p>Please log in to join the discussion.</p>
                <a href="customer_login.php" class="btn btn-primary">Login / Register</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>