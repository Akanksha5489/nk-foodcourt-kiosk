<?php
/**
 * Manage Categories - Admin Panel
 * NK Food Court - Category Management
 */

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';

$categories = [];
$error = '';

try {
    $conn = getDBConnection();

    $stmt = $conn->query("
        SELECT c.*, COUNT(p.post_id) as item_count 
        FROM categories c 
        LEFT JOIN posts p ON c.category_id = p.category_id 
        GROUP BY c.category_id 
        ORDER BY c.display_order, c.category_name
    ");
    $categories = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Error loading categories: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - NK Food Court</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-container">
        <header class="admin-header">
            <div class="container">
                <h1>📂 Manage Categories</h1>
                <nav class="admin-nav">
                    <a href="index.php">← Dashboard</a>
                    <a href="add_post.php">➕ Add Menu Item</a>
                    <a href="../index.php" target="_blank">🌐 View Site</a>
                    <a href="logout.php" class="logout-btn">🚪 Logout</a>
                </nav>
                <div class="user-info">
                    Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                </div>
            </div>
        </header>

        <div class="container">
            <?php if ($error): ?>
                <div class="error-message" style="margin: 2rem 0;">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div class="content-section">
                <h2>📋 All Categories</h2>
                <p style="color: #666; margin-bottom: 2rem;">
                    Total Categories: <strong><?php echo count($categories); ?></strong>
                </p>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 60px;">ID</th>
                                <th>Category Name</th>
                                <th>Description</th>
                                <th style="width: 100px;">Order</th>
                                <th style="width: 100px;">Items</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($categories) > 0): ?>
                                <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td><?php echo $category['category_id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($category['category_name']); ?></strong></td>
                                    <td style="color: #666;"><?php echo htmlspecialchars($category['description']); ?></td>
                                    <td><?php echo $category['display_order']; ?></td>
                                    <td>
                                        <span class="badge badge-available">
                                            🍽️ <?php echo $category['item_count']; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 2rem; color: #999;">
                                        📋 No categories found
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div style="margin-top: 2rem; padding: 1.5rem; background: #f8f9fa; border-radius: 8px; border-left: 4px solid #ff6b35;">
                    <h3 style="margin-bottom: 1rem;">📊 Category Statistics</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <?php 
                        $total_items = 0;
                        foreach ($categories as $cat) {
                            $total_items += $cat['item_count'];
                        }
                        ?>
                        <div style="background: white; padding: 1rem; border-radius: 6px; text-align: center;">
                            <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.5rem;">Total Categories</p>
                            <p style="font-size: 1.8rem; font-weight: 700; color: #ff6b35;"><?php echo count($categories); ?></p>
                        </div>
                        <div style="background: white; padding: 1rem; border-radius: 6px; text-align: center;">
                            <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.5rem;">Total Items</p>
                            <p style="font-size: 1.8rem; font-weight: 700; color: #ff6b35;"><?php echo $total_items; ?></p>
                        </div>
                        <div style="background: white; padding: 1rem; border-radius: 6px; text-align: center;">
                            <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.5rem;">Average Items/Category</p>
                            <p style="font-size: 1.8rem; font-weight: 700; color: #ff6b35;">
                                <?php echo count($categories) > 0 ? round($total_items / count($categories), 1) : 0; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 2rem; padding: 1.5rem; background: #e8f4f8; border-radius: 8px;">
                    <h3 style="margin-bottom: 1rem;">ℹ️ Category Information</h3>
                    <ul style="color: #666; line-height: 1.8;">
                        <li>📂 Categories help organize menu items for easy browsing</li>
                        <li>🔢 Display Order determines category position on the homepage</li>
                        <li>🍽️ Items count shows how many dishes are in each category</li>
                        <li>✏️ To modify categories, contact your administrator</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>