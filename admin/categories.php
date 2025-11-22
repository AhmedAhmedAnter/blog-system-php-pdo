<?php
require '../config/database.php';
include 'includes/header.php';

$message = '';
$edit_category = null;

// Handle Create/Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    
    if (isset($_POST['update_id'])) {
        // Update
        $stmt = $pdo->prepare("UPDATE categories SET name = ?, slug = ? WHERE id = ?");
        try {
            $stmt->execute([$name, $slug, $_POST['update_id']]);
            $message = "<div class='alert alert-success'>Category updated successfully!</div>";
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    } else {
        // Create
        $stmt = $pdo->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
        try {
            $stmt->execute([$name, $slug]);
            $message = "<div class='alert alert-success'>Category created successfully!</div>";
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: categories.php');
    exit;
}

// Handle Edit Fetch
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_category = $stmt->fetch();
}

// Fetch All Categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();
?>

<h2 class="mb-4">Manage Categories</h2>

<?php echo $message; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <?php echo $edit_category ? 'Edit Category' : 'Add New Category'; ?>
            </div>
            <div class="card-body">
                <form method="POST" action="categories.php">
                    <?php if ($edit_category): ?>
                        <input type="hidden" name="update_id" value="<?php echo $edit_category['id']; ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo $edit_category['name'] ?? ''; ?>" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary"><?php echo $edit_category ? 'Update' : 'Add Category'; ?></button>
                        <?php if ($edit_category): ?>
                            <a href="categories.php" class="btn btn-secondary mt-2">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $count = 1; foreach ($categories as $category): ?>
                        <tr>
                            <td><?php echo $count++; ?></td>
                            <td><?php echo htmlspecialchars($category['name']); ?></td>
                            <td><?php echo htmlspecialchars($category['slug']); ?></td>
                            <td>
                                <a href="categories.php?edit=<?php echo $category['id']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                <a href="categories.php?delete=<?php echo $category['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
