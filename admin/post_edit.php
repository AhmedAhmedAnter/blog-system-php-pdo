<?php
require '../config/database.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    header('Location: posts.php');
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    header('Location: posts.php');
    exit;
}

// Fetch Categories and Tags
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
$tags = $pdo->query("SELECT * FROM tags")->fetchAll();

// Fetch current post tags
$stmt_tags = $pdo->prepare("SELECT tag_id FROM post_tags WHERE post_id = ?");
$stmt_tags->execute([$id]);
$current_tags = $stmt_tags->fetchAll(PDO::FETCH_COLUMN);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    $content = $_POST['content'];
    $category_id = $_POST['category_id'];
    $published = isset($_POST['published']) ? 1 : 0;
    $upload_error = '';

    // Handle Image Upload
    $image = $post['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['image']['error'] === 0) {
            // Validate file type
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['image']['type'];
            
            // Validate file size (5MB max)
            $max_size = 5 * 1024 * 1024;
            $file_size = $_FILES['image']['size'];
            
            if (!in_array($file_type, $allowed_types)) {
                $upload_error = 'Invalid file type. Only JPG, PNG, GIF, and WebP images are allowed.';
            } elseif ($file_size > $max_size) {
                $upload_error = 'File is too large. Maximum size is 5MB.';
            } else {
                $target_dir = "../uploads/";
                
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                
                $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
                $image_name = time() . '_' . uniqid() . '.' . $file_extension;
                $target_file = $target_dir . $image_name;
                
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    // Delete old image if exists
                    if ($post['image'] && file_exists($target_dir . $post['image'])) {
                        unlink($target_dir . $post['image']);
                    }
                    $image = $image_name;
                } else {
                    $upload_error = 'Failed to upload image. Please check directory permissions.';
                }
            }
        } else {
            switch ($_FILES['image']['error']) {
                case UPLOAD_ERR_INI_SIZE:
                case UPLOAD_ERR_FORM_SIZE:
                    $upload_error = 'File is too large.';
                    break;
                case UPLOAD_ERR_PARTIAL:
                    $upload_error = 'File was only partially uploaded.';
                    break;
                default:
                    $upload_error = 'An error occurred during upload.';
            }
        }
    }

    if (empty($upload_error)) {
        try {
            $stmt = $pdo->prepare("UPDATE posts SET category_id = ?, title = ?, slug = ?, content = ?, image = ?, published = ? WHERE id = ?");
            $stmt->execute([$category_id, $title, $slug, $content, $image, $published, $id]);

            // Update Tags
            $pdo->prepare("DELETE FROM post_tags WHERE post_id = ?")->execute([$id]);
            if (isset($_POST['tags'])) {
                $tag_stmt = $pdo->prepare("INSERT INTO post_tags (post_id, tag_id) VALUES (?, ?)");
                foreach ($_POST['tags'] as $tag_id) {
                    $tag_stmt->execute([$id, $tag_id]);
                }
            }

            echo "<script>window.location.href='posts.php';</script>";
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    }
}
?>

<h2 class="mb-4">Edit Post</h2>

<div class="card">
    <div class="card-body">
        <?php if (!empty($upload_error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Upload Error:</strong> <?php echo htmlspecialchars($upload_error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea class="form-control" id="content" name="content" rows="10" required><?php echo htmlspecialchars($post['content']); ?></textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" <?php echo $post['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tags" class="form-label">Tags</label>
                        <select class="form-select" id="tags" name="tags[]" multiple>
                            <?php foreach ($tags as $tag): ?>
                                <option value="<?php echo $tag['id']; ?>" <?php echo in_array($tag['id'], $current_tags) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($tag['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Hold Ctrl/Cmd to select multiple</small>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Featured Image</label>
                        <?php if ($post['image'] && file_exists('../uploads/' . $post['image'])): ?>
                            <div class="mb-2">
                                <img src="../uploads/<?php echo $post['image']; ?>" alt="Current Image" class="img-thumbnail" style="max-height: 100px;">
                                <small class="d-block text-muted">Current: <?php echo htmlspecialchars($post['image']); ?></small>
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-control" id="image" name="image" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                        <small class="text-muted d-block mt-1">Max size: 5MB. Formats: JPG, PNG, GIF, WebP. Leave empty to keep current image.</small>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="published" name="published" <?php echo $post['published'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="published">Publish</label>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Update Post</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
