<?php
/**
 * Admin Login Page
 * NK Food Court - Admin Authentication
 */

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require_once '../config/database.php';

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password";
    } else {
        try {
            $conn = getDBConnection();
            
            // Using prepared statements for security
            $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                
                // Update last login
                $update = $conn->prepare("UPDATE users SET last_login = NOW() WHERE user_id = :id");
                $update->bindParam(':id', $user['user_id']);
                $update->execute();
                
                $success = true;
                header("Location: index.php");
                exit();
            } else {
                $error = "Invalid username or password. Please try again.";
            }
        } catch (Exception $e) {
            $error = "Database connection error. Please try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - NK Food Court</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">🍽️</h1>
            <h1 style="font-size: 1.8rem; margin-bottom: 0.5rem;">NK Food Court</h1>
            <p style="font-size: 1.1rem; color: #666;">Admin Control Panel</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error-message" style="margin-bottom: 1.5rem;">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" class="login-form">
            <div class="form-group">
                <label for="username" style="font-weight: 700; margin-bottom: 0.5rem;">Username</label>
                <input type="text" 
                       id="username" 
                       name="username" 
                       placeholder="Enter your username" 
                       value="<?php echo htmlspecialchars($username ?? ''); ?>"
                       required 
                       autofocus
                       style="width: 100%;">
            </div>
            
            <div class="form-group">
                <label for="password" style="font-weight: 700; margin-bottom: 0.5rem;">Password</label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       placeholder="Enter your password" 
                       required
                       style="width: 100%;">
            </div>
            
            <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1.5rem; padding: 1rem; font-size: 1rem;">
                🔓 Login to Admin Panel
            </button>
        </form>
        
        <div class="login-footer" style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #ddd;">
            <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <p style="margin-bottom: 1rem; font-weight: 700; color: #333;">📝 Demo Credentials</p>
                <p style="margin: 0.5rem 0; font-size: 0.95rem; color: #555;">
                    <strong>Username:</strong> 
                    <code style="background: white; padding: 0.3rem 0.6rem; border-radius: 4px; font-family: monospace;">admin</code>
                </p>
                <p style="margin: 0.5rem 0; font-size: 0.95rem; color: #555;">
                    <strong>Password:</strong> 
                    <code style="background: white; padding: 0.3rem 0.6rem; border-radius: 4px; font-family: monospace;">admin123</code>
                </p>
            </div>
            <a href="../index.php" style="display: inline-block; color: #ff6b35; text-decoration: none; font-weight: 600;">
                ← Back to Website
            </a>
        </div>
    </div>
</body>
</html>
