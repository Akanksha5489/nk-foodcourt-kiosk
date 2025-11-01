<?php
/**
 * Full Menu Page - NK Food Court Kiosk
 * Display all available menu items grouped by category
 * Fixed version with proper error handling
 */

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config/database.php';

$menu_items = [];
$grouped_items = [];
$error = '';

try {
    $conn = getDBConnection();

    $stmt = $conn->prepare("
        SELECT p.*, c.category_name 
        FROM posts p 
        LEFT JOIN categories c ON p.category_id = c.category_id 
        WHERE p.is_available = 1 
        ORDER BY c.display_order, c.category_name, p.title
    ");
    $stmt->execute();
    $menu_items = $stmt->fetchAll();

    // Group items by category
    foreach ($menu_items as $item) {
        $cat_name = $item['category_name'] ?? 'Uncategorized';
        if (!isset($grouped_items[$cat_name])) {
            $grouped_items[$cat_name] = [];
        }
        $grouped_items[$cat_name][] = $item;
    }
} catch (Exception $e) {
    $error = "Error loading menu: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Full Menu - NK Food Court</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header -->
    <header class="main-header" >
        <div class="container">
            <div class="logo">
                <h1>🍽️ NK Food Court</h1>
                <p>Neelkanth Refreshments Since 2024</p>
            </div>
            <nav class="main-nav">
                <a href="index.php">Home</a>
                <a href="menu.php" class="active">Full Menu</a>
                <a href="search.php">Search</a>
                <a href="admin/login.php">Admin</a>
            </nav>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Our Complete Menu</h1>
            <p>Explore all our delicious offerings and find your favorite dish</p>
            <p class="results-count"><?php echo count($menu_items); ?> items available</p>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="menu-section">
        <div class="container">
            <?php if ($error): ?>
                <div class="error-message">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php elseif (count($grouped_items) > 0): ?>
                <?php foreach ($grouped_items as $category_name => $items): ?>
                <div class="category-section" style="margin-bottom: 4rem;">
                    <h2 class="category-title"><?php echo htmlspecialchars($category_name); ?></h2>
                    <p style="text-align: center; color: #666; margin-bottom: 2rem; font-size: 1.1rem;">
                        <?php echo count($items); ?> item<?php echo count($items) !== 1 ? 's' : ''; ?>
                    </p>
                    
<div class="menu-grid">
    <?php foreach ($items as $item): ?>
    <div class="menu-card">
        <?php if (!empty($item['image_path'])): ?>
            <img src="<?php echo htmlspecialchars($item['image_path']); ?>" 
                 alt="<?php echo htmlspecialchars($item['title']); ?>"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
            <div class="no-image-placeholder" style="display:none;"><span>🍽️</span></div>
        <?php else: ?>
            <div class="no-image-placeholder"><span>🍽️</span></div>
        <?php endif; ?>
        <div class="menu-card-content">
            <h3><?php echo htmlspecialchars($item['title']); ?></h3>
            <?php if ($item['content']): ?>
                <p class="description"><?php echo htmlspecialchars($item['content']); ?></p>
            <?php endif; ?>
            <div class="menu-footer">
                <span class="price">₹<?php echo number_format($item['price'], 2); ?></span>
                <div>
                    <?php if ($item['is_vegetarian']): ?>
                        <span class="veg-badge">🟢 Veg</span>
                    <?php else: ?>
                        <span class="nonveg-badge">🔴 Non-Veg</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-results">
                    <p style="font-size: 1.4rem; margin-bottom: 1rem;">📋 No menu items available</p>
                    <p style="font-size: 1rem; color: #666;">Please check back later or contact us for more information.</p>
                    <a href="index.php" style="display: inline-block; margin-top: 2rem; background: #ff6b35; color: white; padding: 0.8rem 2rem; border-radius: 8px; font-weight: 600;">← Back to Home</a>
                </div>
            <?php endif; ?>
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
