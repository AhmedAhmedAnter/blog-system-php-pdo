<?php
// Fetch Categories for Sidebar
$sidebar_categories = $pdo->query("SELECT * FROM categories LIMIT 10")->fetchAll();
// Fetch Tags for Sidebar
$sidebar_tags = $pdo->query("SELECT * FROM tags LIMIT 20")->fetchAll();
?>
<div class="col-md-4 mt-4">
    <!-- Search Widget -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-search me-2"></i>Search Posts
        </div>
        <div class="card-body">
            <form action="index.php" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search for posts..." required style="border-radius: 10px 0 0 10px;">
                    <button class="btn btn-primary" type="submit" style="border-radius: 0 10px 10px 0;">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Categories Widget -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-folder me-2"></i>Categories
        </div>
        <div class="card-body">
            <div class="list-group list-group-flush">
                <?php foreach ($sidebar_categories as $cat): ?>
                    <a href="index.php?category=<?php echo $cat['slug']; ?>" 
                       class="list-group-item list-group-item-action" 
                       style="border: none; border-left: 3px solid transparent; padding: 0.75rem 1rem; transition: all 0.3s ease; border-radius: 8px; margin-bottom: 0.5rem;">
                        <i class="fas fa-chevron-right me-2" style="color: #6366f1; font-size: 0.8rem;"></i>
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Tags Widget -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-tags me-2"></i>Popular Tags
        </div>
        <div class="card-body">
            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                <?php foreach ($sidebar_tags as $tag): ?>
                    <a href="index.php?tag=<?php echo $tag['slug']; ?>" 
                       class="badge" 
                       style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); 
                              color: #fff; 
                              text-decoration: none; 
                              padding: 0.5rem 1rem;
                              border-radius: 20px;
                              font-weight: 500;
                              font-size: 0.85rem;
                              transition: all 0.3s ease;
                              box-shadow: 0 2px 8px rgba(99, 102, 241, 0.3);"
                       onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(99, 102, 241, 0.4)'"
                       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(99, 102, 241, 0.3)'">
                        <i class="fas fa-hashtag me-1" style="font-size: 0.7rem;"></i>
                        <?php echo htmlspecialchars($tag['name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<style>
.list-group-item-action:hover {
    background-color: #f3f4f6 !important;
    border-left-color: #6366f1 !important;
    transform: translateX(5px);
}
</style>

