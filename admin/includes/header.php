<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
// Only require database if not already loaded
if (!isset($pdo)) {
    require_once __DIR__ . '/../../config/database.php';
}
require_once __DIR__ . '/../../includes/functions.php';
$blog_name = get_blog_name($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo htmlspecialchars($blog_name); ?></title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            overflow-x: hidden;
        }
        
        .sidebar {
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            background: linear-gradient(180deg, #1f2937 0%, #111827 100%);
            padding-top: 0;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }
        
        .sidebar-header {
            padding: 2rem 1.5rem;
            text-align: center;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            border-bottom: 3px solid #4f46e5;
        }
        
        .sidebar-header h3 {
            color: #fff;
            font-weight: 800;
            margin: 0;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }
        
        .sidebar-header p {
            color: rgba(255,255,255,0.8);
            margin: 0.5rem 0 0 0;
            font-size: 0.85rem;
        }
        
        .sidebar a {
            padding: 1rem 1.5rem;
            text-decoration: none;
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.8);
            display: block;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            margin: 0.25rem 0;
            font-weight: 500;
        }
        
        .sidebar a:hover {
            color: #fff;
            background: rgba(99, 102, 241, 0.15);
            border-left-color: #6366f1;
            transform: translateX(5px);
        }
        
        .sidebar a.active {
            color: #fff;
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.3) 0%, transparent 100%);
            border-left-color: #fff;
            font-weight: 600;
        }
        
        .sidebar i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }
        
        .sidebar .logout-link {
            position: absolute;
            bottom: 2rem;
            left: 0;
            right: 0;
            margin: 0 1rem;
            border: 2px solid rgba(239, 68, 68, 0.3);
            border-radius: 10px;
            color: #ef4444 !important;
            text-align: center;
        }
        
        .sidebar .logout-link:hover {
            background: rgba(239, 68, 68, 0.1);
            border-color: #ef4444;
            transform: translateX(0);
        }
        
        .main-content {
            margin-left: 260px;
            padding: 2rem;
            transition: all 0.3s ease;
            min-height: 100vh;
        }
        
        .top-navbar {
            background: #fff;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border-radius: 16px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 2rem;
        }
        
        .top-navbar .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .welcome-badge {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -260px;
            }
            .sidebar.active {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-blog" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
        <h3><?php echo htmlspecialchars($blog_name); ?></h3>
        <p>Admin Dashboard</p>
    </div>
    <div style="padding: 1rem 0;">
        <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i>Dashboard
        </a>
        <a href="posts.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'posts.php' || basename($_SERVER['PHP_SELF']) == 'post_create.php' || basename($_SERVER['PHP_SELF']) == 'post_edit.php') ? 'active' : ''; ?>">
            <i class="fas fa-newspaper"></i>Posts
        </a>
        <a href="categories.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>">
            <i class="fas fa-list"></i>Categories
        </a>
        <a href="tags.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'tags.php' ? 'active' : ''; ?>">
            <i class="fas fa-tags"></i>Tags
        </a>
        <a href="users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>Users
        </a>
        <a href="comments.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'comments.php' ? 'active' : ''; ?>">
            <i class="fas fa-comments"></i>Comments
        </a>
        <a href="settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
            <i class="fas fa-cog"></i>Settings
        </a>
        <a href="../index.php" target="_blank">
            <i class="fas fa-external-link-alt"></i>View Site
        </a>
    </div>
    <a href="../logout.php" class="logout-link">
        <i class="fas fa-sign-out-alt"></i>Logout
    </a>
</div>

<div class="main-content">
    <nav class="top-navbar d-flex justify-content-between align-items-center">
        <div>
            <button class="btn btn-dark d-md-none me-3" id="sidebarToggle" style="border-radius: 10px;">
                <i class="fas fa-bars"></i>
            </button>
            <span class="navbar-brand mb-0">
                <i class="fas fa-cog me-2"></i>Admin Panel
            </span>
        </div>
        <div class="welcome-badge">
            <i class="fas fa-user-shield me-2"></i>
            <?php echo htmlspecialchars($_SESSION['username']); ?>
        </div>
    </nav>
