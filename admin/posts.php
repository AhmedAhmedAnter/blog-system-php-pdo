<?php
require '../config/database.php';
include 'includes/header.php';

// Handle Delete
if (isset($_POST['delete_id'])) {
    // First, get the post to check if it has an image
    $stmt = $pdo->prepare("SELECT image FROM posts WHERE id = ?");
    $stmt->execute([$_POST['delete_id']]);
    $post = $stmt->fetch();
    
    // Delete the image file if it exists
    if ($post && $post['image']) {
        $image_path = "../uploads/" . $post['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    // Delete the post
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$_POST['delete_id']]);
    echo "<div class='alert alert-success'>Post and associated image deleted successfully!</div>";
}

// Fetch Posts
$stmt = $pdo->query("SELECT posts.*, users.username, categories.name as category_name 
                     FROM posts 
                     LEFT JOIN users ON posts.user_id = users.id 
                     LEFT JOIN categories ON posts.category_id = categories.id 
                     ORDER BY posts.created_at DESC");
$posts = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Posts</h2>
    <a href="post_create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Post</a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Author</th>
                        <th>Views</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><?php echo $post['id']; ?></td>
                        <td>
                            <?php echo htmlspecialchars(substr($post['title'], 0, 50)) . (strlen($post['title']) > 50 ? '...' : ''); ?>
                        </td>
                        <td><?php echo htmlspecialchars($post['category_name'] ?? 'Uncategorized'); ?></td>
                        <td><?php echo htmlspecialchars($post['username']); ?></td>
                        <td><?php echo $post['views']; ?></td>
                        <td>
                            <?php if ($post['published']): ?>
                                <span class="badge bg-success">Published</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($post['created_at'])); ?></td>
                        <td>
                            <a href="../post.php?slug=<?php echo $post['slug']; ?>" class="btn btn-sm btn-info" target="_blank" title="View Post">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="post_edit.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-warning" title="Edit Post">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                <input type="hidden" name="delete_id" value="<?php echo $post['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete Post">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
