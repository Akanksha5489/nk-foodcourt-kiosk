




<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config/database.php';

// Now you can use getDBConnection();
$conn = getDBConnection();

// Fetch featured items (latest 6 available items)
$stmt = $conn->prepare("
    SELECT p.*, c.category_name 
    FROM posts p 
    LEFT JOIN categories c ON p.category_id = c.category_id 
    WHERE p.is_available = 1 
    ORDER BY p.created_at DESC 
    LIMIT 6
");
$stmt->execute();
$featured_items = $stmt->fetchAll();

// Fetch all categories
$categories = $conn->query("
    SELECT * FROM categories 
    ORDER BY display_order, category_name
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NK Food Court - Neelkanth Refreshments Since 2024</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="logo">
                <h1>🍽️ NK Food Court</h1>
                <p>Neelkanth Refreshments Since 2024</p>
            </div>
            <nav class="main-nav">
                <a href="index.php" class="active">Home</a>
                <a href="menu.php">Full Menu</a>
                <a href="search.php">Search</a>
                <a href="admin/login.php">Admin</a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h2>Welcome to NK Food Court</h2>
            <p>Experience the authentic taste of Indian cuisine</p>
            <a href="menu.php" class="btn-large">View Full Menu</a>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section">
        <div class="container">
            <h2 class="section-title">Browse by Category</h2>
            <div class="category-grid">
                <?php foreach ($categories as $category): ?>
                <a href="category.php?id=<?php echo $category['category_id']; ?>" class="category-card">
                    <h3><?php echo htmlspecialchars($category['category_name']); ?></h3>
                    <p><?php echo htmlspecialchars($category['description']); ?></p>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured Items -->
    <section class="featured-section">
        <div class="container">
            <h2 class="section-title">Featured Items</h2>
            <div class="menu-grid">
                <?php foreach ($featured_items as $item): ?>
                <div class="menu-card">
                    <?php if ($item['image_path']): ?>
                        <img src="<?php echo htmlspecialchars($item['image_path']); ?>" 
                             alt="<?php echo htmlspecialchars($item['title']); ?>">
                    <?php else: ?>
                        <div class="no-image-placeholder">
                            <span>🍽️</span>
                        </div>
                    <?php endif; ?>
                    <div class="menu-card-content">
                        <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                        <p class="category-tag"><?php echo htmlspecialchars($item['category_name']); ?></p>
                        <?php if ($item['content']): ?>
                            <p class="description"><?php echo htmlspecialchars($item['content']); ?></p>
                        <?php endif; ?>
                        <div class="menu-footer">
                            <span class="price">₹<?php echo number_format($item['price'], 2); ?></span>
                            <?php if ($item['is_vegetarian']): ?>
                                <span class="veg-badge">🟢 Veg</span>
                            <?php else: ?>
                                <span class="nonveg-badge">🔴 Non-Veg</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center" style="margin-top: 2rem;">
                <a href="menu.php" class="btn-primary">View All Items →</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <p>&copy; 2024 NK Food Court - Neelkanth Refreshments. All rights reserved.</p>
            <p>CSE56D - Web Development Project | CA2 Activity</p>
        </div>
    </footer>
</body>
</html>