<?php
/**
 * Edit Menu Item - Admin Panel
 * Edit existing menu items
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

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$post = null;
$categories = [];
$error = '';

try {
    $conn = getDBConnection();
    
    // Fetch post
    $stmt = $conn->prepare("SELECT * FROM posts WHERE post_id = :post_id");
    $stmt->bindParam(':post_id', $post_id);
    $stmt->execute();
    $post = $stmt->fetch();
    
    if (!$post) {
        $error = "Menu item not found";
    }
    
    // Fetch categories
    $stmt = $conn->query("SELECT * FROM categories ORDER BY category_name");
    $categories = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Error loading data: " . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$error) {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $content = isset($_POST['content']) ? trim($_POST['content']) : '';
    $category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
    $price = isset($_POST['price']) ? (float)$_POST['price'] : 0;
    $is_vegetarian = isset($_POST['is_vegetarian']) ? 1 : 0;
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    
    if (empty($title) || empty($category_id) || $price <= 0) {
        $error = "Title, Category, and Price are required";
    } else {
        try {
            $conn = getDBConnection();
            $image_path = $post['image_path'];
            
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                $max_size = 5 * 1024 * 1024;
                
                if (!in_array($_FILES['image']['type'], $allowed_types)) {
                    $error = "Only JPG, PNG, GIF, and WebP images allowed";
                } elseif ($_FILES['image']['size'] > $max_size) {
                    $error = "Image size must be less than 5MB";
                } else {
                    $target_dir = "../uploads/";
                    $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $new_filename = uniqid('menu_') . '.' . $file_extension;
                    $target_file = $target_dir . $new_filename;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                        if ($image_path && file_exists("../" . $image_path)) {
                            unlink("../" . $image_path);
                        }
                        $image_path = "uploads/" . $new_filename;
                    }
                }
            }
            
            if (empty($error)) {
                $stmt = $conn->prepare("
                    UPDATE posts 
                    SET title = :title, content = :content, category_id = :category_id, 
                        price = :price, image_path = :image_path, is_vegetarian = :is_vegetarian, 
                        is_available = :is_available 
                    WHERE post_id = :post_id
                ");
                $stmt->bindParam(':title', $title);
                $stmt->bindParam(':content', $content);
                $stmt->bindParam(':category_id', $category_id);
                $stmt->bindParam(':price', $price);
                $stmt->bindParam(':image_path', $image_path);
                $stmt->bindParam(':is_vegetarian', $is_vegetarian);
                $stmt->bindParam(':is_available', $is_available);
                $stmt->bindParam(':post_id', $post_id);
                $stmt->execute();
                
                header("Location: index.php?success=updated");
                exit();
            }
        } catch (Exception $e) {
            $error = "Update error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu Item - NK Food Court</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-container">
        <header class="admin-header">
            <div class="container">
                <h1>✏️ Edit Menu Item</h1>
                <nav class="admin-nav">
                    <a href="index.php">← Back to Dashboard</a>
                    <a href="logout.php" class="logout-btn">🚪 Logout</a>
                </nav>
            </div>
        </header>

        <div class="container">
            <?php if ($error): ?>
                <div class="error-message" style="margin: 2rem 0;">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($post && !$error): ?>
            <div class="form-container">
                <form method="POST" action="" enctype="multipart/form-data" class="login-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="title">Item Name: <span class="required">*</span></label>
                            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="category_id">Category: <span class="required">*</span></label>
                            <select id="category_id" name="category_id" required>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['category_id']; ?>" 
                                        <?php echo $category['category_id'] == $post['category_id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['category_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="content">Description:</label>
                        <textarea id="content" name="content" rows="4"><?php echo htmlspecialchars($post['content']); ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="price">Price (₹): <span class="required">*</span></label>
                            <input type="number" id="price" name="price" step="0.01" value="<?php echo $post['price']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Current Image:</label>
                            <?php if ($post['image_path']): ?>
                                <img src="../<?php echo htmlspecialchars($post['image_path']); ?>" width="100" style="border-radius: 5px;">
                            <?php else: ?>
                                <p style="color: #999;">No image</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="image">New Image (optional):</label>
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
                    </div>

                    <div class="form-row">
                        <div class="form-group checkbox-group">
                            <label>
                                <input type="checkbox" name="is_vegetarian" <?php echo $post['is_vegetarian'] ? 'checked' : ''; ?>>
                                <span>🟢 Vegetarian</span>
                            </label>
                        </div>

                        <div class="form-group checkbox-group">
                            <label>
                                <input type="checkbox" name="is_available" <?php echo $post['is_available'] ? 'checked' : ''; ?>>
                                <span>✅ Available</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">💾 Update Menu Item</button>
                        <a href="index.php" class="btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
            <?php else: ?>
                <div class="no-results" style="margin: 2rem 0; text-align: center;">
                    <p>Menu item not found</p>
                    <a href="index.php" class="btn-primary" style="display: inline-block; margin-top: 1rem;">← Back to Dashboard</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>