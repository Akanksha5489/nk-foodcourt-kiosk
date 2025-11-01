<?php
/**
 * Search Menu Page - NK Food Court Kiosk
 * Search functionality with error handling
 */

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config/database.php';

$search_query = isset($_GET['q']) ? trim($_GET['q']) : '';
$results = [];
$error = '';

if ($search_query) {
    try {
        $conn = getDBConnection();
        
        $stmt = $conn->prepare("
            SELECT p.*, c.category_name 
            FROM posts p 
            LEFT JOIN categories c ON p.category_id = c.category_id 
            WHERE (p.title LIKE :search OR p.content LIKE :search) 
            AND p.is_available = 1 
            ORDER BY p.title
        ");
        
        $search_param = '%' . $search_query . '%';
        $stmt->bindParam(':search', $search_param);
        $stmt->execute();
        $results = $stmt->fetchAll();
    } catch (Exception $e) {
        $error = "Search error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Menu - NK Food Court</title>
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
                <a href="search.php" class="active">Search</a>
                <a href="admin/login.php">Admin</a>
            </nav>
        </div>
    </header>

    <!-- Search Section -->
    <section class="search-section">
        <div class="container" >
            <h1 style="text-align: center; margin-bottom: 1rem;">🔍 Search Our Menu</h1>
            
            <form method="GET" action="search.php" class="search-form">
                <input type="text" name="q" placeholder="Search for dishes, items, or categories..." 
                       value="<?php echo htmlspecialchars($search_query); ?>" required>
                <button type="submit">Search</button>
            </form>

            <?php if ($error): ?>
                <div class="error-message">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($search_query): ?>
                <div class="search-results" style="margin-top: 2rem;">
                    <h2 style="text-align: center; margin-bottom: 0.5rem;">
                        Search Results for "<?php echo htmlspecialchars($search_query); ?>"
                    </h2>
                    <p class="results-count" style="text-align: center; margin-bottom: 2rem;">
                        Found <?php echo count($results); ?> item<?php echo count($results) !== 1 ? 's' : ''; ?>
                    </p>

                    <?php if (count($results) > 0): ?>
                        <div class="menu-grid">
                            <?php foreach ($results as $item): ?>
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
                                    <p class="category-tag"><?php echo htmlspecialchars($item['category_name']); ?></p>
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
                            <p style="font-size: 1.4rem; margin-bottom: 1rem;">😔 No items found</p>
                            <p style="font-size: 1rem; color: #666; margin-bottom: 1rem;">
                                We couldn't find any dishes matching "<?php echo htmlspecialchars($search_query); ?>"
                            </p>
                            <p style="font-size: 0.95rem; color: #999;">Try searching with different keywords</p>
                            <a href="menu.php" style="display: inline-block; margin-top: 2rem; background: #ff6b35; color: white; padding: 0.8rem 2rem; border-radius: 8px; font-weight: 600;">Browse Full Menu</a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; margin-top: 3rem;">
                    <p style="font-size: 1.1rem; color: #666;">Enter a search term to find your favorite dishes</p>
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
