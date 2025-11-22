<?php
require '../config/database.php';
include 'includes/header.php';

// Fetch Categories and Tags for the form
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
$tags = $pdo->query("SELECT * FROM tags")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    $content = $_POST['content'];
    $category_id = $_POST['category_id'];
    $user_id = $_SESSION['user_id'];
    $published = isset($_POST['published']) ? 1 : 0;
    $upload_error = '';

    // Handle Image Upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['image']['error'] === 0) {
            // Validate file type
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['image']['type'];
            
            // Validate file size (5MB max)
            $max_size = 5 * 1024 * 1024; // 5MB in bytes
            $file_size = $_FILES['image']['size'];
            
            if (!in_array($file_type, $allowed_types)) {
                $upload_error = 'Invalid file type. Only JPG, PNG, GIF, and WebP images are allowed.';
            } elseif ($file_size > $max_size) {
                $upload_error = 'File is too large. Maximum size is 5MB.';
            } else {
                $target_dir = "../uploads/";
                
                // Create uploads directory if it doesn't exist
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                
                // Generate unique filename
                $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
                $image_name = time() . '_' . uniqid() . '.' . $file_extension;
                $target_file = $target_dir . $image_name;
                
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $image = $image_name;
                } else {
                    $upload_error = 'Failed to upload image. Please check directory permissions.';
                }
            }
        } else {
            // Handle upload errors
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
            $stmt = $pdo->prepare("INSERT INTO posts (user_id, category_id, title, slug, content, image, published) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $category_id, $title, $slug, $content, $image, $published]);
            $post_id = $pdo->lastInsertId();

            // Handle Tags
            if (isset($_POST['tags'])) {
                $tag_stmt = $pdo->prepare("INSERT INTO post_tags (post_id, tag_id) VALUES (?, ?)");
                foreach ($_POST['tags'] as $tag_id) {
                    $tag_stmt->execute([$post_id, $tag_id]);
                }
            }

            echo "<script>window.location.href='posts.php';</script>";
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    }
}
?>

<h2 class="mb-4">Create New Post</h2>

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
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea class="form-control" id="content" name="content" rows="10" required></textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tags" class="form-label">Tags</label>
                        <select class="form-select" id="tags" name="tags[]" multiple>
                            <?php foreach ($tags as $tag): ?>
                                <option value="<?php echo $tag['id']; ?>"><?php echo htmlspecialchars($tag['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Hold Ctrl/Cmd to select multiple</small>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Featured Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                        <small class="text-muted d-block mt-1">Max size: 5MB. Formats: JPG, PNG, GIF, WebP</small>
                    </div>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="published" name="published" checked>
                        <label class="form-check-label" for="published">Publish immediately</label>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Create Post</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
