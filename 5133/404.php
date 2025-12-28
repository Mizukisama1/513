<?php
http_response_code(404);
$page_title = "Page Not Found";
include 'includes/header.php';
?>

<div style="text-align: center; padding: 4rem 0;">
    <h1 style="font-size: 4rem; color: #2E8B57; margin-bottom: 1rem;">404</h1>
    <h2 style="color: #333; margin-bottom: 1rem;">Page Not Found</h2>
    <p style="color: #666; margin-bottom: 2rem; font-size: 1.1rem;">
        The page you're looking for doesn't exist or has been moved.
    </p>
    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
        <a href="index.php" class="btn" style="display: inline-block; padding: 1rem 2rem; background: #2E8B57; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;">
            Go Back Home
        </a>
        <a href="javascript:history.back()" class="btn" style="display: inline-block; padding: 1rem 2rem; background: #6c757d; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;">
            Go Back
        </a>
    </div>
</div>

<style>
.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
</style>

<?php include 'includes/footer.php'; ?>