<?php
session_start();
require_once 'db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        try {
            // Check by username OR email
            $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = :username OR email = :email");
            $stmt->execute(['username' => $username, 'email' => $username]);
            
            if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                if (password_verify($password, $row['password'])) {
                    // Password is correct, start session
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['username'] = $row['username'];
                    header("Location: dashboard.php");
                    exit;
                } else {
                    $error = 'Invalid password.';
                }
            } else {
                $error = 'No account found with that username or email.';
            }
        } catch(PDOException $e) {
            $error = 'An error occurred during authentication.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SWU Information Study</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand"><a href="index.php" style="color:white; text-decoration:none;">SWU<span>Study</span></a></div>
    </nav>
    
    <div class="form-container">
        <div class="glass-panel">
            <div class="form-header">
                <h2>Welcome Back</h2>
                <p>Please log in to your account</p>
            </div>
            
            <?php if(!empty($error)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="username">Username or Email</label>
                    <input type="text" id="username" name="username" class="form-control" required placeholder="admin">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
                </div>
                
                <button type="submit" class="btn-primary btn-block">Log In</button>
            </form>
            
            <div style="text-align:center; margin-top:1.5rem; font-size:0.9rem;">
                <p style="color:var(--text-muted)">Default Admin: <strong style="color:var(--text-color)">admin</strong> / <strong style="color:var(--text-color)">password123</strong></p>
            </div>
        </div>
    </div>
</body>
</html>
