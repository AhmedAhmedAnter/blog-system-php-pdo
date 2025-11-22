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
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }
        
        .sidebar-header h3 {
            color: #fff;
            font-weight: 800;
            margin: 0;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-header p {
            color: rgba(255,255,255,0.9);
            margin: 0.5rem 0 0 0;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .sidebar a {
            padding: 1rem 1.5rem;
            text-decoration: none;
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            margin: 0.25rem 0.75rem;
            border-radius: 0 10px 10px 0;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }
        
        .sidebar a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.2) 0%, transparent 100%);
            transition: width 0.3s ease;
            z-index: 0;
        }
        
        .sidebar a:hover::before {
            width: 100%;
        }
        
        .sidebar a:hover {
            color: #fff;
            background: rgba(99, 102, 241, 0.15);
            border-left-color: #6366f1;
            transform: translateX(5px);
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.2);
        }
        
        .sidebar a.active {
            color: #fff;
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.3) 0%, rgba(99, 102, 241, 0.1) 100%);
            border-left-color: #fff;
            font-weight: 600;
            box-shadow: 0 2px 10px rgba(99, 102, 241, 0.25);
        }
        
        .sidebar a.active::before {
            width: 100%;
        }
        
        .sidebar i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
            font-size: 1rem;
            z-index: 1;
            position: relative;
        }
        
        .sidebar a span {
            z-index: 1;
            position: relative;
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
        
        /* Mobile Sidebar Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .sidebar-overlay.active {
            display: block;
            opacity: 1;
        }
        
        /* Responsive Styles for Admin Panel */
        @media (max-width: 1200px) {
            .sidebar {
                width: 220px;
            }
            
            .main-content {
                margin-left: 220px;
                padding: 1.5rem;
            }
            
            .sidebar a {
                padding: 0.85rem 1.25rem;
                font-size: 0.9rem;
            }
            
            .sidebar-header h3 {
                font-size: 1.35rem;
            }
            
            .sidebar-header {
                padding: 1.75rem 1.25rem;
            }
        }
        
        @media (max-width: 992px) {
            .sidebar {
                width: 200px;
            }
            
            .main-content {
                margin-left: 200px;
                padding: 1.25rem;
            }
            
            .sidebar a {
                padding: 0.75rem 1rem;
                font-size: 0.85rem;
            }
            
            .sidebar i {
                margin-right: 8px;
                font-size: 0.9rem;
            }
            
            .sidebar-header h3 {
                font-size: 1.2rem;
            }
            
            .sidebar-header p {
                font-size: 0.8rem;
            }
            
            .sidebar-header {
                padding: 1.5rem 1rem;
            }
            
            .top-navbar {
                padding: 1rem 1.25rem;
            }
            
            .welcome-badge {
                font-size: 0.85rem;
                padding: 0.45rem 0.9rem;
            }
            
            /* Make tables more compact */
            .table {
                font-size: 0.9rem;
            }
            
            .table thead th {
                padding: 0.85rem 0.75rem;
                font-size: 0.8rem;
            }
            
            .table tbody td {
                padding: 0.85rem 0.75rem;
            }
            
            .btn-sm {
                padding: 0.4rem 0.65rem !important;
                font-size: 0.8rem !important;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 260px;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding: 1.5rem;
            }
            
            .top-navbar {
                padding: 1rem;
            }
        }
        
        @media (max-width: 576px) {
            .sidebar {
                width: 280px;
                max-width: 85vw;
            }
            
            .main-content {
                padding: 1rem;
            }
            
            .top-navbar {
                padding: 0.75rem;
                flex-direction: column;
                align-items: flex-start !important;
                gap: 0.75rem;
            }
            
            .top-navbar > div:first-child {
                width: 100%;
                display: flex;
                align-items: center;
            }
            
            .welcome-badge {
                font-size: 0.85rem;
                padding: 0.4rem 0.85rem;
            }
            
            .sidebar-header h3 {
                font-size: 1.25rem;
            }
            
            .sidebar-header p {
                font-size: 0.8rem;
            }
            
            .sidebar a {
                padding: 0.85rem 1.25rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

<!-- Mobile Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-blog" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
        <h3><?php echo htmlspecialchars($blog_name); ?></h3>
        <p>Admin Dashboard</p>
    </div>
    <div style="padding: 1rem 0;">
        <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i><span>Dashboard</span>
        </a>
        <a href="posts.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'posts.php' || basename($_SERVER['PHP_SELF']) == 'post_create.php' || basename($_SERVER['PHP_SELF']) == 'post_edit.php') ? 'active' : ''; ?>">
            <i class="fas fa-newspaper"></i><span>Posts</span>
        </a>
        <a href="categories.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>">
            <i class="fas fa-list"></i><span>Categories</span>
        </a>
        <a href="tags.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'tags.php' ? 'active' : ''; ?>">
            <i class="fas fa-tags"></i><span>Tags</span>
        </a>
        <a href="users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i><span>Users</span>
        </a>
        <a href="comments.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'comments.php' ? 'active' : ''; ?>">
            <i class="fas fa-comments"></i><span>Comments</span>
        </a>
        <a href="settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
            <i class="fas fa-cog"></i><span>Settings</span>
        </a>
        <a href="../index.php" target="_blank">
            <i class="fas fa-external-link-alt"></i><span>View Site</span>
        </a>
    </div>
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
        <div class="d-flex align-items-center gap-3">
            <div class="welcome-badge">
                <i class="fas fa-user-shield me-2"></i>
                <?php echo htmlspecialchars($_SESSION['username']); ?>
            </div>
            <a href="../logout.php" class="btn btn-danger btn-sm" style="border-radius: 10px; font-weight: 600;">
                <i class="fas fa-sign-out-alt me-1"></i>Logout
            </a>
        </div>
    </nav>
