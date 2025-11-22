<?php
require '../config/database.php';
include 'includes/header.php';

$message = '';

// Handle Delete
if (isset($_POST['delete_id'])) {
    if ($_POST['delete_id'] == $_SESSION['user_id']) {
        $message = "<div class='alert alert-danger'>You cannot delete yourself!</div>";
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$_POST['delete_id']]);
        $message = "<div class='alert alert-success'>User deleted successfully!</div>";
    }
}

// Handle Role Update
if (isset($_POST['update_role_id'])) {
    $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->execute([$_POST['role'], $_POST['update_role_id']]);
    $message = "<div class='alert alert-success'>User role updated successfully!</div>";
}

// Fetch Users
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>

<h2 class="mb-4">Manage Users</h2>

<?php echo $message; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $count = 1;
                    foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $count++; ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <form method="POST" action="" class="d-flex align-items-center">
                                <input type="hidden" name="update_role_id" value="<?php echo $user['id']; ?>">
                                <select name="role" class="form-select form-select-sm me-2" onchange="this.form.submit()">
                                    <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    <option value="user" <?php echo $user['role'] === 'user' ? 'selected' : ''; ?>>User</option>
                                </select>
                            </form>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <form method="POST" action="" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                    <input type="hidden" name="delete_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            <?php else: ?>
                                <span class="badge bg-secondary">Current User</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
