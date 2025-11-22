<?php
session_start();
require 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header('Location: admin/index.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Anter Blog</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body>

<div class="login-container">
    <div class="login-card">
        <div class="text-center mb-4">
            <i class="fas fa-blog" style="font-size: 3rem; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
        </div>
        <h2><i class="fas fa-sign-in-alt me-2"></i>Welcome Back</h2>
        <p class="text-center text-muted mb-4">Sign in to your account</p>
        
        <?php if ($error): ?>
            <div class="alert alert-danger" style="border-radius: 12px; border-left: 4px solid #ef4444;">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope me-1" style="color: #6366f1;"></i>Email address
                </label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">
                    <i class="fas fa-lock me-1" style="color: #6366f1;"></i>Password
                </label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-sign-in-alt me-2"></i>Sign In
            </button>
        </form>

        <hr class="my-4" style="border-color: #e5e7eb;">
        
        <div class="text-center mb-3">
            <p class="text-muted" style="font-size: 0.9rem; margin: 0;">
                <i class="fas fa-info-circle me-1"></i>Test Accounts
            </p>
        </div>
        <div class="d-grid gap-2">
            <button class="btn btn-outline-secondary btn-sm" onclick="fillLogin('admin@example.com', 'password')" style="border-radius: 10px; border-width: 2px;">
                <i class="fas fa-user-shield me-2"></i>Login as Admin
            </button>
            <button class="btn btn-outline-secondary btn-sm" onclick="fillLogin('user@example.com', 'password')" style="border-radius: 10px; border-width: 2px;">
                <i class="fas fa-user me-2"></i>Login as User
            </button>
        </div>
        
        <div class="text-center mt-4">
            <a href="index.php" class="text-decoration-none" style="color: #6366f1; font-weight: 600;">
                <i class="fas fa-arrow-left me-1"></i>Back to Blog
            </a>
        </div>
    </div>
</div>

<script>
    function fillLogin(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
