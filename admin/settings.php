<?php
require '../config/database.php';
include 'includes/header.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $blog_name = trim($_POST['blog_name']);
    
    if (!empty($blog_name)) {
        $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'blog_name'");
        $stmt->execute([$blog_name]);
        $success_msg = 'Settings updated successfully!';
    } else {
        $error_msg = 'Blog name cannot be empty.';
    }
}

// Fetch current settings
$stmt = $pdo->query("SELECT setting_value FROM settings WHERE setting_key = 'blog_name'");
$blog_name = $stmt->fetchColumn() ?: 'Anter Blog';
?>

<div class="container-fluid">
    <div style="margin-bottom: 2rem;">
        <h2 style="font-weight: 800; font-size: 2rem; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
            <i class="fas fa-cog me-3"></i>Blog Settings
        </h2>
        <p style="color: #6b7280; font-size: 1rem; margin-top: 0.5rem;">Configure your blog's general settings</p>
    </div>

    <?php if (isset($success_msg)): ?>
        <div class="alert alert-success" style="border-radius: 12px; border-left: 4px solid #10b981;">
            <i class="fas fa-check-circle me-2"></i>
            <?php echo htmlspecialchars($success_msg); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($error_msg)): ?>
        <div class="alert alert-danger" style="border-radius: 12px; border-left: 4px solid #ef4444;">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?php echo htmlspecialchars($error_msg); ?>
        </div>
    <?php endif; ?>

    <div class="card" style="border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
        <div class="card-header" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: #fff; border-radius: 16px 16px 0 0 !important; padding: 1.5rem;">
            <h5 class="mb-0" style="font-weight: 700;">
                <i class="fas fa-sliders-h me-2"></i>General Settings
            </h5>
        </div>
        <div class="card-body" style="padding: 2rem;">
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-4">
                            <label for="blog_name" class="form-label" style="font-weight: 600; color: #374151; font-size: 1rem;">
                                <i class="fas fa-blog me-2" style="color: #6366f1;"></i>Blog Name
                            </label>
                            <input 
                                type="text" 
                                class="form-control" 
                                id="blog_name" 
                                name="blog_name" 
                                value="<?php echo htmlspecialchars($blog_name); ?>" 
                                required
                                style="border-radius: 10px; border: 2px solid #e5e7eb; padding: 0.75rem 1rem; font-size: 1rem;"
                            >
                            <small class="form-text text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                This name will appear throughout your website (header, footer, etc.)
                            </small>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div style="background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); padding: 1.5rem; border-radius: 12px; border-left: 4px solid #6366f1;">
                            <h6 style="font-weight: 700; color: #374151; margin-bottom: 1rem;">
                                <i class="fas fa-lightbulb me-2" style="color: #f59e0b;"></i>Quick Tips
                            </h6>
                            <ul style="font-size: 0.9rem; color: #6b7280; line-height: 1.8; padding-left: 1.25rem;">
                                <li>Keep your blog name concise and memorable</li>
                                <li>Changes apply instantly across the entire site</li>
                                <li>You can always change it back later</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Preview Section -->
    <div class="card mt-4" style="border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
        <div class="card-header" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: #fff; border-radius: 16px 16px 0 0 !important; padding: 1.5rem;">
            <h5 class="mb-0" style="font-weight: 700;">
                <i class="fas fa-eye me-2"></i>Current Blog Name
            </h5>
        </div>
        <div class="card-body" style="padding: 2rem; text-align: center;">
            <p style="color: #6b7280; margin-bottom: 1rem;">Your blog is currently displayed as:</p>
            <h2 style="font-weight: 800; font-size: 2.5rem; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin: 0;">
                <i class="fas fa-blog me-3"></i><?php echo htmlspecialchars($blog_name); ?>
            </h2>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
