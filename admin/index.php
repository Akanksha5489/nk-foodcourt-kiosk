<?php
/**
 * Admin Dashboard
 * Main control panel for managing menu items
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

$posts = [];
$total_items = 0;
$total_categories = 0;
$available_items = 0;
$error = '';

try {
    $conn = getDBConnection();

    // Fetch all posts with category names
    $stmt = $conn->prepare("
        SELECT p.*, c.category_name 
        FROM posts p 
        LEFT JOIN categories c ON p.category_id = c.category_id 
        ORDER BY p.created_at DESC
    ");
    $stmt->execute();
    $posts = $stmt->fetchAll();

    // Get statistics
    $total_items = $conn->query("SELECT COUNT(*) FROM posts")->fetchColumn();
    $total_categories = $conn->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $available_items = $conn->query("SELECT COUNT(*) FROM posts WHERE is_available = 1")->fetchColumn();
} catch (Exception $e) {
    $error = "Error loading dashboard: " . $e->getMessage();
}

$success = isset($_GET['success']) ? $_GET['success'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NK Food Court</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-container">
        <header class="admin-header">
            <div class="container">
                <h1>🍽️ NK Food Court - Admin Dashboard</h1>
                <nav class="admin-nav">
                    <a href="index.php" class="active">Dashboard</a>
                    <a href="add_post.php">➕ Add Menu Item</a>
                    <a href="manage_categories.php">📂 Categories</a>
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

            <?php if ($success === 'added'): ?>
                <div class="success-message" style="margin: 2rem 0;">✅ Menu item added successfully!</div>
            <?php elseif ($success === 'updated'): ?>
                <div class="success-message" style="margin: 2rem 0;">✅ Menu item updated successfully!</div>
            <?php elseif ($success === 'deleted'): ?>
                <div class="success-message" style="margin: 2rem 0;">✅ Menu item deleted successfully!</div>
            <?php endif; ?>

            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-icon">📊</div>
                    <h3><?php echo $total_items; ?></h3>
                    <p>Total Menu Items</p>
                </div>
                <div class="stat-box">
                    <div class="stat-icon">📂</div>
                    <h3><?php echo $total_categories; ?></h3>
                    <p>Categories</p>
                </div>
                <div class="stat-box">
                    <div class="stat-icon">✅</div>
                    <h3><?php echo $available_items; ?></h3>
                    <p>Available Items</p>
                </div>
                <div class="stat-box">
                    <div class="stat-icon">❌</div>
                    <h3><?php echo ($total_items - $available_items); ?></h3>
                    <p>Unavailable Items</p>
                </div>
            </div>

            <div class="content-section">
                <h2>All Menu Items</h2>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 50px;">ID</th>
                                <th style="width: 80px;">Image</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th style="width: 100px;">Price (₹)</th>
                                <th style="width: 80px;">Type</th>
                                <th style="width: 100px;">Status</th>
                                <th style="width: 150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($posts) > 0): ?>
                                <?php foreach ($posts as $post): ?>
                                <tr>
                                    <td><?php echo $post['post_id']; ?></td>
                                    <td>
                                        <?php if ($post['image_path']): ?>
                                            <img src="../<?php echo htmlspecialchars($post['image_path']); ?>" 
                                                 width="50" height="50" style="object-fit: cover; border-radius: 5px;">
                                        <?php else: ?>
                                            <div class="no-image" style="width: 50px; height: 50px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; border-radius: 5px;">📷</div>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?php echo htmlspecialchars($post['title']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($post['category_name'] ?? 'N/A'); ?></td>
                                    <td><strong>₹<?php echo number_format($post['price'], 2); ?></strong></td>
                                    <td>
                                        <?php if ($post['is_vegetarian']): ?>
                                            <span class="badge badge-veg">🟢 Veg</span>
                                        <?php else: ?>
                                            <span class="badge badge-nonveg">🔴 Non-Veg</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($post['is_available']): ?>
                                            <span class="badge badge-available">Available</span>
                                        <?php else: ?>
                                            <span class="badge badge-unavailable">Unavailable</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="actions">
                                        <a href="edit_post.php?id=<?php echo $post['post_id']; ?>" 
                                           class="btn-edit" title="Edit">✏️ Edit</a>
                                        <a href="delete_post.php?id=<?php echo $post['post_id']; ?>" 
                                           class="btn-delete" 
                                           onclick="return confirm('Are you sure you want to delete this item?')"
                                           title="Delete">🗑️ Delete</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 2rem; color: #999;">
                                        📋 No menu items found. <a href="add_post.php">Add your first item</a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>