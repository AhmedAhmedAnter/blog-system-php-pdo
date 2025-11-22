<?php
session_start();
require 'config/database.php';
include 'includes/header.php';

// Pagination Setup
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filter Logic
$where = "WHERE published = 1";
$params = [];

if (isset($_GET['category'])) {
    $stmt = $pdo->prepare("SELECT id FROM categories WHERE slug = ?");
    $stmt->execute([$_GET['category']]);
    $cat_id = $stmt->fetchColumn();
    if ($cat_id) {
        $where .= " AND category_id = ?";
        $params[] = $cat_id;
    }
}

if (isset($_GET['tag'])) {
    $stmt = $pdo->prepare("SELECT id FROM tags WHERE slug = ?");
    $stmt->execute([$_GET['tag']]);
    $tag_id = $stmt->fetchColumn();
    if ($tag_id) {
        $where .= " AND id IN (SELECT post_id FROM post_tags WHERE tag_id = ?)";
        $params[] = $tag_id;
    }
}

if (isset($_GET['search'])) {
    $where .= " AND (title LIKE ? OR content LIKE ?)";
    $params[] = "%" . $_GET['search'] . "%";
    $params[] = "%" . $_GET['search'] . "%";
}

// Fetch Posts
$sql = "SELECT posts.*, users.username, categories.name as category_name 
        FROM posts 
        LEFT JOIN users ON posts.user_id = users.id 
        LEFT JOIN categories ON posts.category_id = categories.id 
        $where 
        ORDER BY created_at DESC 
        LIMIT $limit OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();

// Count Total Posts for Pagination
$count_sql = "SELECT COUNT(*) FROM posts $where";
if (isset($_GET['tag'])) {
     // Adjust count query for tag filter if needed, but for simplicity let's keep it basic or use subquery
     // For tag filter, the WHERE clause already has the subquery, so it should work.
}
$count_stmt = $pdo->prepare($count_sql);
$count_stmt->execute($params);
$total_posts = $count_stmt->fetchColumn();
$total_pages = ceil($total_posts / $limit);
?>


<div class="container">
    <div class="row">
        <!-- Blog Entries Column -->
        <div class="col-md-8">
            <div style="margin: 2rem 0;">
                <h1 style="font-weight: 800; font-size: 2.5rem; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    <i class="fas fa-newspaper me-3"></i>Latest Posts
                </h1>
                <p style="color: #6b7280; font-size: 1.1rem; margin-top: 0.5rem;">Discover our latest articles and insights</p>
            </div>
            
            <?php if (count($posts) > 0): ?>
                <?php foreach ($posts as $post): ?>
                    <div class="card mb-4" style="overflow: hidden;">
                        <?php if ($post['image'] && file_exists('uploads/' . $post['image'])): ?>
                            <div style="position: relative; overflow: hidden; height: 300px;">
                                <img class="card-img-top" src="uploads/<?php echo $post['image']; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" style="height: 100%; object-fit: cover; transition: transform 0.3s ease;">
                                <div style="position: absolute; top: 1rem; right: 1rem;">
                                    <span class="badge" style="background: rgba(99, 102, 241, 0.9); backdrop-filter: blur(10px); padding: 0.5rem 1rem; font-size: 0.85rem;">
                                        <i class="fas fa-eye me-1"></i><?php echo $post['views']; ?> views
                                    </span>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="card-body" style="padding: 2rem;">
                            <h2 class="card-title" style="font-weight: 700; font-size: 1.75rem; margin-bottom: 1rem; color: #111827;">
                                <?php echo htmlspecialchars($post['title']); ?>
                            </h2>
                            <p class="card-text" style="color: #6b7280; font-size: 1.05rem; line-height: 1.7; margin-bottom: 1.5rem;">
                                <?php echo htmlspecialchars(substr($post['content'], 0, 200)) . '...'; ?>
                            </p>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-top: 1rem; border-top: 1px solid #e5e7eb;">
                                <div style="display: flex; gap: 1.5rem; flex-wrap: wrap;">
                                    <span style="color: #6b7280; font-size: 0.9rem;">
                                        <i class="fas fa-calendar me-1" style="color: #6366f1;"></i>
                                        <?php echo date('M d, Y', strtotime($post['created_at'])); ?>
                                    </span>
                                    <span style="color: #6b7280; font-size: 0.9rem;">
                                        <i class="fas fa-user me-1" style="color: #6366f1;"></i>
                                        <?php echo htmlspecialchars($post['username']); ?>
                                    </span>
                                    <?php if ($post['category_name']): ?>
                                        <span style="color: #6b7280; font-size: 0.9rem;">
                                            <i class="fas fa-folder me-1" style="color: #6366f1;"></i>
                                            <?php echo htmlspecialchars($post['category_name']); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <a href="post.php?slug=<?php echo $post['slug']; ?>" class="btn btn-primary">
                                Read More <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <?php
                    // Build query string for pagination links, preserving existing filters
                    $query_params = $_GET;
                    unset($query_params['page']); // Remove current page parameter
                    $base_query = http_build_query($query_params);
                    $link_prefix = '?' . ($base_query ? $base_query . '&' : '') . 'page=';
                    ?>
                    <nav aria-label="Page navigation" class="mt-4">
                        <ul class="pagination justify-content-center" style="gap: 0.5rem;">
                            <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                <a class="page-link" href="<?php echo $link_prefix . ($page - 1); ?>" 
                                   style="border-radius: 10px; border: 2px solid #e5e7eb; padding: 0.5rem 1rem; font-weight: 600; color: #6366f1;">
                                    <i class="fas fa-chevron-left me-1"></i>Previous
                                </a>
                            </li>
                            <?php 
                            $start_page = max(1, $page - 2);
                            $end_page = min($total_pages, $page + 2);
                            for($i = $start_page; $i <= $end_page; $i++): 
                            ?>
                                <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                                    <a class="page-link" href="<?php echo $link_prefix . $i; ?>" 
                                       style="border-radius: 10px; border: 2px solid <?php echo $page == $i ? '#6366f1' : '#e5e7eb'; ?>; 
                                              background: <?php echo $page == $i ? 'linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%)' : '#fff'; ?>; 
                                              color: <?php echo $page == $i ? '#fff' : '#6366f1'; ?>; 
                                              padding: 0.5rem 1rem; font-weight: 600; min-width: 45px; text-align: center;">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                <a class="page-link" href="<?php echo $link_prefix . ($page + 1); ?>" 
                                   style="border-radius: 10px; border: 2px solid #e5e7eb; padding: 0.5rem 1rem; font-weight: 600; color: #6366f1;">
                                    Next<i class="fas fa-chevron-right ms-1"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div class="alert alert-info" style="border-radius: 12px; padding: 2rem; text-align: center;">
                    <i class="fas fa-info-circle me-2" style="font-size: 1.5rem;"></i>
                    <h4 style="margin: 1rem 0 0.5rem 0;">No posts found</h4>
                    <p style="margin: 0; color: #6b7280;">Try adjusting your search or filter criteria</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar Widgets Column -->
        <?php include 'includes/sidebar.php'; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
