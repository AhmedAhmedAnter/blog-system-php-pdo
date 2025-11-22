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

// Sorting and Filtering
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : 'created_at';
$sort_order = isset($_GET['order']) ? $_GET['order'] : 'DESC';
$filter_category = isset($_GET['category']) ? $_GET['category'] : '';
$filter_author = isset($_GET['author']) ? $_GET['author'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

// Validate sort column
$allowed_sorts = ['title', 'views', 'created_at'];
if (!in_array($sort_by, $allowed_sorts)) {
    $sort_by = 'created_at';
}

// Validate sort order
$sort_order = ($sort_order === 'ASC') ? 'ASC' : 'DESC';

// Build WHERE clause
$where_conditions = [];
$params = [];

if ($filter_category !== '') {
    $where_conditions[] = "posts.category_id = ?";
    $params[] = $filter_category;
}

if ($filter_author !== '') {
    $where_conditions[] = "posts.user_id = ?";
    $params[] = $filter_author;
}

if ($filter_status !== '') {
    $where_conditions[] = "posts.published = ?";
    $params[] = ($filter_status === 'published') ? 1 : 0;
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Fetch Posts
$sql = "SELECT posts.*, users.username, categories.name as category_name 
        FROM posts 
        LEFT JOIN users ON posts.user_id = users.id 
        LEFT JOIN categories ON posts.category_id = categories.id 
        $where_clause
        ORDER BY posts.$sort_by $sort_order";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();

// Fetch categories for filter dropdown
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

// Fetch authors for filter dropdown
$authors = $pdo->query("SELECT id, username FROM users ORDER BY username")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Posts</h2>
    <a href="post_create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Post</a>
</div>

<!-- Sorting and Filtering Controls -->
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="posts.php" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-bold">Sort By</label>
                <select name="sort" class="form-select">
                    <option value="created_at" <?php echo $sort_by === 'created_at' ? 'selected' : ''; ?>>Date</option>
                    <option value="title" <?php echo $sort_by === 'title' ? 'selected' : ''; ?>>Title</option>
                    <option value="views" <?php echo $sort_by === 'views' ? 'selected' : ''; ?>>Views</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Order</label>
                <select name="order" class="form-select">
                    <option value="DESC" <?php echo $sort_order === 'DESC' ? 'selected' : ''; ?>>Descending</option>
                    <option value="ASC" <?php echo $sort_order === 'ASC' ? 'selected' : ''; ?>>Ascending</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Category</label>
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $filter_category == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Author</label>
                <select name="author" class="form-select">
                    <option value="">All Authors</option>
                    <?php foreach ($authors as $author): ?>
                        <option value="<?php echo $author['id']; ?>" <?php echo $filter_author == $author['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($author['username']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="published" <?php echo $filter_status === 'published' ? 'selected' : ''; ?>>Published</option>
                    <option value="draft" <?php echo $filter_status === 'draft' ? 'selected' : ''; ?>>Draft</option>
                </select>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter"></i></button>
            </div>
        </form>
    </div>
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
                    <?php $count = 1; foreach ($posts as $post): ?>
                    <tr>
                        <td><?php echo $count++; ?></td>
                        <td title="<?php echo htmlspecialchars($post['title']); ?>">
                            <?php echo htmlspecialchars(substr($post['title'], 0, 10)) . (strlen($post['title']) > 10 ? '...' : ''); ?>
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
