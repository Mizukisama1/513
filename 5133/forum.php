<?php
// forum.php - 论坛首页
require_once 'config/config.php';
$page_title = "Community Forum - EcoHarbor";
include 'includes/header.php';

try {
    $db = getWordPressDB();
    // 获取所有主题，按最新发布的排序
    $query = "SELECT t.*, 
              (SELECT COUNT(*) FROM forum_replies WHERE topic_id = t.id) as reply_count,
              (SELECT created_at FROM forum_replies WHERE topic_id = t.id ORDER BY created_at DESC LIMIT 1) as last_reply_date
              FROM forum_topics t 
              ORDER BY t.created_at DESC";
    $stmt = $db->query($query);
    $topics = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $topics = [];
    $error = "Unable to load forum topics.";
}
?>

<div class="container" style="margin-top: 2rem;">
    <div class="forum-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="color: #2E8B57;">💬 Community Forum</h1>
            <p style="color: #666;">Join the discussion on sustainable living</p>
        </div>
        <a href="forum_create.php" class="btn btn-primary">➕ New Topic</a>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert error"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="forum-list">
        <?php if (empty($topics)): ?>
            <p>No topics found. Be the first to start a discussion!</p>
        <?php else: ?>
            <div style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8f9fa; text-align: left;">
                            <th style="padding: 1rem; border-bottom: 2px solid #e9ecef;">Topic</th>
                            <th style="padding: 1rem; border-bottom: 2px solid #e9ecef;">Author</th>
                            <th style="padding: 1rem; border-bottom: 2px solid #e9ecef;">Replies</th>
                            <th style="padding: 1rem; border-bottom: 2px solid #e9ecef;">Last Activity</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($topics as $topic): ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 1rem;">
                                    <a href="forum_view.php?id=<?php echo $topic['id']; ?>" style="color: #2E8B57; font-weight: bold; text-decoration: none; font-size: 1.1rem;">
                                        <?php echo htmlspecialchars($topic['title']); ?>
                                    </a>
                                </td>
                                <td style="padding: 1rem;">
                                    👤 <?php echo htmlspecialchars($topic['user_name']); ?>
                                </td>
                                <td style="padding: 1rem;">
                                    <?php echo $topic['reply_count'] - 1; // 减1是因为第一条作为主贴 ?>
                                </td>
                                <td style="padding: 1rem; color: #666; font-size: 0.9rem;">
                                    <?php echo date('M j, Y', strtotime($topic['last_reply_date'] ?? $topic['created_at'])); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>