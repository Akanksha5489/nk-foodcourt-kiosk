<?php
/**
 * Delete Menu Item - Admin Panel
 * Safely deletes menu posts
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

if ($post_id <= 0) {
    die("<h3 style='text-align:center;margin-top:2rem;'>⚠️ Invalid menu item selected.</h3>");
}

try {
    $conn = getDBConnection();

    // Check if post exists
    $stmt = $conn->prepare("SELECT image_path FROM posts WHERE post_id = :post_id");
    $stmt->bindParam(':post_id', $post_id);
    $stmt->execute();
    $post = $stmt->fetch();

    if (!$post) {
        die("<h3 style='text-align:center;margin-top:2rem;'>❌ Menu item not found or already deleted.</h3>");
    }

    // Delete associated image
    if (!empty($post['image_path']) && file_exists("../" . $post['image_path'])) {
        unlink("../" . $post['image_path']);
    }

    // Delete post record
    $stmt = $conn->prepare("DELETE FROM posts WHERE post_id = :post_id");
    $stmt->bindParam(':post_id', $post_id);
    $stmt->execute();

    header("Location: index.php?success=deleted");
    exit();
} catch (Exception $e) {
    echo "<div style='margin: 2rem auto; max-width: 600px; color:#721c24; background:#f8d7da; padding:1rem; border-radius:6px;'>";
    echo "❌ Error deleting menu item: " . htmlspecialchars($e->getMessage());
    echo "</div>";
}
?>
