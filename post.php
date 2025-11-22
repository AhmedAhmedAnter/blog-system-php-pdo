<?php
session_start();
require 'config/database.php';
if (!isset($_GET['slug'])) {
    header('Location: index.php');
    exit;
}

$slug = $_GET['slug'];

// Fetch Post
$stmt = $pdo->prepare("SELECT posts.*, users.username, categories.name as category_name, categories.slug as category_slug 
                       FROM posts 
                       LEFT JOIN users ON posts.user_id = users.id 
                       LEFT JOIN categories ON posts.category_id = categories.id 
                       WHERE posts.slug = ? AND published = 1");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    // We can't show header here yet if we want to be strict, but for 404 it's fine to include header then exit
    include 'includes/header.php';
    echo "<div class='container mt-5'><div class='alert alert-danger'>Post not found.</div></div>";
    include 'includes/footer.php';
    exit;
}

// Handle Like/Dislike FIRST (before header output)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && in_array($_POST['action'], ['like', 'dislike'])) {
    if (isset($_SESSION['user_id'])) {
        $type = $_POST['action']; // 'like' or 'dislike'
        $user_id = $_SESSION['user_id'];
        $post_id = $post['id'];

        // Check existing like
        $check = $pdo->prepare("SELECT * FROM likes WHERE post_id = ? AND user_id = ?");
        $check->execute([$post_id, $user_id]);
        $existing = $check->fetch();

        if ($existing) {
            if ($existing['type'] == $type) {
                // Remove like/dislike (toggle off)
                $pdo->prepare("DELETE FROM likes WHERE id = ?")->execute([$existing['id']]);
            } else {
                // Change type
                $pdo->prepare("UPDATE likes SET type = ? WHERE id = ?")->execute([$type, $existing['id']]);
            }
        } else {
            // Add new
            $pdo->prepare("INSERT INTO likes (post_id, user_id, type) VALUES (?, ?, ?)")->execute([$post_id, $user_id, $type]);
        }
        // Refresh to show updated counts
        header("Location: post.php?slug=" . urlencode($slug));
        exit;
    }
}

// Handle Comment Submission (before header output)
$comment_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
    if (!isset($_SESSION['user_id'])) {
        $comment_msg = "<div class='alert alert-warning'>You must be logged in to comment.</div>";
    } else {
        $content = trim($_POST['comment_content']);
        if (!empty($content)) {
            $stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, content, status) VALUES (?, ?, ?, 'pending')");
            $stmt->execute([$post['id'], $_SESSION['user_id'], $content]);
            $comment_msg = "<div class='alert alert-success'>Comment submitted for approval!</div>";
        }
    }
}

include 'includes/header.php';

// Increment Views
$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post['id']]);

// Fetch Comments
$comments_stmt = $pdo->prepare("SELECT comments.*, users.username FROM comments JOIN users ON comments.user_id = users.id WHERE post_id = ? AND status = 'approved' ORDER BY created_at DESC");
$comments_stmt->execute([$post['id']]);
$comments = $comments_stmt->fetchAll();

// Fetch Likes/Dislikes Counts
$likes_count = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ? AND type = 'like'");
$likes_count->execute([$post['id']]);
$likes = $likes_count->fetchColumn();

$dislikes_count = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ? AND type = 'dislike'");
$dislikes_count->execute([$post['id']]);
$dislikes = $dislikes_count->fetchColumn();

// Check user's action
$user_action = null;
if (isset($_SESSION['user_id'])) {
    $ua_stmt = $pdo->prepare("SELECT type FROM likes WHERE post_id = ? AND user_id = ?");
    $ua_stmt->execute([$post['id'], $_SESSION['user_id']]);
    $user_action = $ua_stmt->fetchColumn();
}
?>

<div class="post-detail-header">
    <div class="container">
        <h1><?php echo htmlspecialchars($post['title']); ?></h1>
        <div class="post-meta">
            <span>
                <i class="fas fa-user"></i>
                <?php echo htmlspecialchars($post['username']); ?>
            </span>
            <span>
                <i class="fas fa-calendar"></i>
                <?php echo date('M d, Y', strtotime($post['created_at'])); ?>
            </span>
            <span>
                <i class="fas fa-eye"></i>
                <?php echo $post['views']; ?> views
            </span>
            <?php if ($post['category_name']): ?>
                <span>
                    <i class="fas fa-folder"></i>
                    <?php echo htmlspecialchars($post['category_name']); ?>
                </span>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-8">
            <?php if ($post['image'] && file_exists('uploads/' . $post['image'])): ?>
                <div style="margin: 2rem 0;">
                    <img class="img-fluid" src="uploads/<?php echo $post['image']; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" style="width: 100%; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                </div>
            <?php endif; ?>
            
            <div class="post-content">
                <?php echo nl2br(htmlspecialchars($post['content'])); ?>
            </div>

            <!-- Like/Dislike Section -->
            <div class="mb-5" style="display: flex; gap: 1rem; padding: 2rem; background: #f9fafb; border-radius: 16px;">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <form method="POST" class="d-inline">
                        <button type="submit" name="action" value="like" class="btn btn-like <?php echo $user_action === 'like' ? 'btn-success' : 'btn-outline-success'; ?>" style="min-width: 120px;">
                            <i class="fas fa-thumbs-up me-2"></i>Like
                            <span class="badge" style="background: rgba(255,255,255,0.3); color: inherit; margin-left: 0.5rem;">
                                <?php echo $likes; ?>
                            </span>
                        </button>
                    </form>
                    <form method="POST" class="d-inline">
                        <button type="submit" name="action" value="dislike" class="btn btn-dislike <?php echo $user_action === 'dislike' ? 'btn-danger' : 'btn-outline-danger'; ?>" style="min-width: 120px;">
                            <i class="fas fa-thumbs-down me-2"></i>Dislike
                            <span class="badge" style="background: rgba(255,255,255,0.3); color: inherit; margin-left: 0.5rem;">
                                <?php echo $dislikes; ?>
                            </span>
                        </button>
                    </form>
                <?php else: ?>
                    <button class="btn btn-outline-success btn-like" disabled style="min-width: 120px;">
                        <i class="fas fa-thumbs-up me-2"></i>Like <?php echo $likes; ?>
                    </button>
                    <button class="btn btn-outline-danger btn-dislike" disabled style="min-width: 120px;">
                        <i class="fas fa-thumbs-down me-2"></i>Dislike <?php echo $dislikes; ?>
                    </button>
                    <span class="text-muted d-flex align-items-center ms-2">
                        <i class="fas fa-info-circle me-1"></i>Login to rate
                    </span>
                <?php endif; ?>
            </div>

            <!-- Comments Form -->
            <div class="card my-4" style="border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <div class="card-header" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: #fff; border-radius: 16px 16px 0 0 !important;">
                    <i class="fas fa-comment me-2"></i>Leave a Comment
                </div>
                <div class="card-body" style="padding: 2rem;">
                    <?php echo $comment_msg; ?>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <form method="POST">
                            <div class="form-group mb-3">
                                <textarea class="form-control" name="comment_content" rows="4" placeholder="Share your thoughts..." required></textarea>
                            </div>
                            <button type="submit" name="submit_comment" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Post Comment
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-info" style="border-radius: 12px; border-left: 4px solid #06b6d4;">
                            <i class="fas fa-info-circle me-2"></i>
                            Please <a href="login.php" style="color: #6366f1; font-weight: 600;">login</a> to leave a comment.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Comments List -->
            <h3 style="margin: 2rem 0 1.5rem 0; font-weight: 700;">
                <i class="fas fa-comments me-2" style="color: #6366f1;"></i>
                Comments (<?php echo count($comments); ?>)
            </h3>
            <?php if (count($comments) > 0): ?>
                <?php foreach ($comments as $comment): ?>
                    <div class="card comment-card mb-3">
                        <div class="card-body" style="padding: 1.5rem;">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <span class="comment-author">
                                        <i class="fas fa-user-circle me-1"></i>
                                        <?php echo htmlspecialchars($comment['username']); ?>
                                    </span>
                                </div>
                                <span class="comment-date">
                                    <i class="fas fa-clock me-1"></i>
                                    <?php echo date('M d, Y g:i A', strtotime($comment['created_at'])); ?>
                                </span>
                            </div>
                            <div class="comment-body">
                                <?php echo nl2br(htmlspecialchars($comment['content'])); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-info" style="border-radius: 12px; text-align: center; padding: 2rem;">
                    <i class="fas fa-inbox" style="font-size: 3rem; display: block; margin-bottom: 1rem; opacity: 0.3;"></i>
                    <h5>No comments yet</h5>
                    <p class="mb-0" style="color: #6b7280;">Be the first to share your thoughts!</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar Widgets Column -->
        <?php include 'includes/sidebar.php'; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
