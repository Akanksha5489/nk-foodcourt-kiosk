<?php
/**
 * Category Page - NK Food Court Kiosk
 * Display items from a specific category
 * Fixed version with proper error handling
 */

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config/database.php';

$category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$category = null;
$items = [];
$error = '';

try {
    $conn = getDBConnection();

    // Fetch category details
    $stmt = $conn->prepare("SELECT * FROM categories WHERE category_id = :category_id");
    $stmt->bindParam(':category_id', $category_id);
    $stmt->execute();
    $category = $stmt->fetch();

    if (!$category) {
        $error = "Category not found";
    } else {
        // Fetch items in this category
        $stmt = $conn->prepare("
            SELECT p.*, c.category_name 
            FROM posts p 
            LEFT JOIN categories c ON p.category_id = c.category_id 
            WHERE p.category_id = :category_id AND p.is_available = 1 
            ORDER BY p.title
        ");
        $stmt->bindParam(':category_id', $category_id);
        $stmt->execute();
        $items = $stmt->fetchAll();
    }
} catch (Exception $e) {
    $error = "Error loading category: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $category ? htmlspecialchars($category['category_name']) . ' - NK Food Court' : 'Category - NK Food Court'; ?></title>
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
                <a href="index.php">Home</a>
                <a href="menu.php">Full Menu</a>
                <a href="search.php">Search</a>
                <a href="admin/login.php">Admin</a>
            </nav>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <?php if ($category): ?>
                <h1><?php echo htmlspecialchars($category['category_name']); ?></h1>
                <p><?php echo htmlspecialchars($category['description']); ?></p>
                <p class="results-count"><?php echo count($items); ?> item<?php echo count($items) !== 1 ? 's' : ''; ?> available</p>
            <?php else: ?>
                <h1>📂 Category</h1>
                <p>Browse our menu categories</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="menu-section">
        <div class="container">
            <?php if ($error): ?>
                <div class="error-message" style="margin-bottom: 2rem;">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
                <div class="no-results" style="text-align: center;">
                    <p style="font-size: 1.2rem; margin-bottom: 1rem;">😔 Unable to load category</p>
                    <a href="index.php" style="display: inline-block; background: #ff6b35; color: white; padding: 0.8rem 2rem; border-radius: 8px; font-weight: 600;">← Back to Home</a>
                </div>
            <?php elseif (count($items) > 0): ?>
                <div class="menu-grid">
                    <?php foreach ($items as $item): ?>
                    <div class="menu-card">
                        <?php if ($item['image_path']): ?>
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
            <?php else: ?>
                <div class="no-results">
                    <p style="font-size: 1.4rem; margin-bottom: 1rem;">📋 No items in this category</p>
                    <p style="font-size: 1rem; color: #666;">This category doesn't have any available items at the moment.</p>
                    <a href="menu.php" style="display: inline-block; margin-top: 2rem; background: #ff6b35; color: white; padding: 0.8rem 2rem; border-radius: 8px; font-weight: 600;">Browse Full Menu</a>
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