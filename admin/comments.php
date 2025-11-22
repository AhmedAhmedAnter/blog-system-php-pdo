<?php
require '../config/database.php';
include 'includes/header.php';

$message = '';

// Handle Status Update
if (isset($_GET['status']) && isset($_GET['id'])) {
    $stmt = $pdo->prepare("UPDATE comments SET status = ? WHERE id = ?");
    $stmt->execute([$_GET['status'], $_GET['id']]);
    $message = "<div class='alert alert-success'>Comment status updated!</div>";
}

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    $message = "<div class='alert alert-success'>Comment deleted successfully!</div>";
}

// Fetch Comments
$stmt = $pdo->query("SELECT comments.*, users.username, posts.title as post_title 
                     FROM comments 
                     JOIN users ON comments.user_id = users.id 
                     JOIN posts ON comments.post_id = posts.id 
                     ORDER BY comments.created_at DESC");
$comments = $stmt->fetchAll();
?>

<h2 class="mb-4">Manage Comments</h2>

<?php echo $message; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Author</th>
                        <th>Comment</th>
                        <th>In Response To</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $count = 1; foreach ($comments as $comment): ?>
                    <tr>
                        <td><?php echo $count++; ?></td>
                        <td><?php echo htmlspecialchars($comment['username']); ?></td>
                        <td title="<?php echo htmlspecialchars($comment['content']); ?>"><?php echo htmlspecialchars(substr($comment['content'], 0, 10)) . (strlen($comment['content']) > 10 ? '...' : ''); ?></td>
                        <td title="<?php echo htmlspecialchars($comment['post_title']); ?>"><?php echo htmlspecialchars(substr($comment['post_title'], 0, 10)) . (strlen($comment['post_title']) > 10 ? '...' : ''); ?></td>
                        <td>
                            <?php 
                            $badge_class = match($comment['status']) {
                                'approved' => 'bg-success',
                                'spam' => 'bg-danger',
                                default => 'bg-warning text-dark'
                            };
                            ?>
                            <span class="badge <?php echo $badge_class; ?>"><?php echo ucfirst($comment['status']); ?></span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($comment['created_at'])); ?></td>
                        <td>
                            <?php if ($comment['status'] !== 'approved'): ?>
                                <a href="comments.php?status=approved&id=<?php echo $comment['id']; ?>" class="btn btn-sm btn-success" title="Approve"><i class="fas fa-check"></i></a>
                            <?php endif; ?>
                            <?php if ($comment['status'] !== 'spam'): ?>
                                <a href="comments.php?status=spam&id=<?php echo $comment['id']; ?>" class="btn btn-sm btn-warning" title="Mark as Spam"><i class="fas fa-ban"></i></a>
                            <?php endif; ?>
                            <a href="comments.php?delete=<?php echo $comment['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');" title="Delete"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
