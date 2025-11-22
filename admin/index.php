<?php
require '../config/database.php';
include 'includes/header.php';

// Fetch stats
$posts_count = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$comments_count = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
$users_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$categories_count = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
?>

<div class="container-fluid">
    <div style="margin-bottom: 2rem;">
        <h2 style="font-weight: 800; font-size: 2rem; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
            <i class="fas fa-chart-line me-3"></i>Dashboard Overview
        </h2>
        <p style="color: #6b7280; font-size: 1rem; margin-top: 0.5rem;">Welcome back! Here's a quick overview of your blog.</p>
    </div>
    
    <div class="row">
        <!-- Posts Card -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="stat-card" style="position: relative; overflow: hidden; border-left-color: #6366f1;">
                <div style="position: relative; z-index: 2;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                        <div>
                            <p style="color: #6b7280; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin: 0;">
                                Total Posts
                            </p>
                            <h3 style="font-size: 2.5rem; font-weight: 800; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin: 0.5rem 0;">
                                <?php echo $posts_count; ?>
                            </h3>
                        </div>
                        <div style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);">
                            <i class="fas fa-newspaper" style="font-size: 1.5rem; color: #fff;"></i>
                        </div>
                    </div>
                    <a href="posts.php" style="color: #6366f1; text-decoration: none; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; transition: all 0.3s ease;">
                        <span>View All Posts</span>
                        <i class="fas fa-arrow-right ms-2" style="transition: transform 0.3s ease;"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Comments Card -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="stat-card" style="position: relative; overflow: hidden; border-left-color: #10b981;">
                <div style="position: relative; z-index: 2;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                        <div>
                            <p style="color: #6b7280; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin: 0;">
                                Total Comments
                            </p>
                            <h3 style="font-size: 2.5rem; font-weight: 800; background: linear-gradient(135deg, #10b981 0%, #059669 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin: 0.5rem 0;">
                                <?php echo $comments_count; ?>
                            </h3>
                        </div>
                        <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);">
                            <i class="fas fa-comments" style="font-size: 1.5rem; color: #fff;"></i>
                        </div>
                    </div>
                    <a href="comments.php" style="color: #10b981; text-decoration: none; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; transition: all 0.3s ease;">
                        <span>Manage Comments</span>
                        <i class="fas fa-arrow-right ms-2" style="transition: transform 0.3s ease;"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Users Card -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="stat-card" style="position: relative; overflow: hidden; border-left-color: #f59e0b;">
                <div style="position: relative; z-index: 2;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                        <div>
                            <p style="color: #6b7280; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin: 0;">
                                Total Users
                            </p>
                            <h3 style="font-size: 2.5rem; font-weight: 800; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin: 0.5rem 0;">
                                <?php echo $users_count; ?>
                            </h3>
                        </div>
                        <div style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);">
                            <i class="fas fa-users" style="font-size: 1.5rem; color: #fff;"></i>
                        </div>
                    </div>
                    <a href="users.php" style="color: #f59e0b; text-decoration: none; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; transition: all 0.3s ease;">
                        <span>Manage Users</span>
                        <i class="fas fa-arrow-right ms-2" style="transition: transform 0.3s ease;"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Categories Card -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="stat-card" style="position: relative; overflow: hidden; border-left-color: #06b6d4;">
                <div style="position: relative; z-index: 2;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                        <div>
                            <p style="color: #6b7280; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin: 0;">
                                Total Categories
                            </p>
                            <h3 style="font-size: 2.5rem; font-weight: 800; background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin: 0.5rem 0;">
                                <?php echo $categories_count; ?>
                            </h3>
                        </div>
                        <div style="background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);">
                            <i class="fas fa-folder" style="font-size: 1.5rem; color: #fff;"></i>
                        </div>
                    </div>
                    <a href="categories.php" style="color: #06b6d4; text-decoration: none; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; transition: all 0.3s ease;">
                        <span>Manage Categories</span>
                        <i class="fas fa-arrow-right ms-2" style="transition: transform 0.3s ease;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stat-card a:hover i {
    transform: translateX(5px);
}
</style>

<?php include 'includes/footer.php'; ?>
