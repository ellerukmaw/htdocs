<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SWU Information Study</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand"><a href="index.php" style="color:white; text-decoration:none;">SWU<span>Study</span></a></div>
        <div class="nav-links">
            <span class="nav-link" style="color: var(--primary-color);">Hello, @<?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="btn-outline">Logout</a>
        </div>
    </nav>
    
    <div class="dashboard-container">
        <div class="glass-panel dashboard-card">
            <h2>Research Dashboard</h2>
            <p>Welcome to the secure SWU Information Study portal.</p>
            <br>
            <p style="color: var(--success); font-weight: 600;">You have successfully logged in!</p>
            <br>
            <p>From here, you can manage your research data, view demographics, and access study materials.</p>
            
            <div style="margin-top: 3rem; display: flex; justify-content: center; gap: 1rem;">
                <button class="btn-primary" onclick="alert('Feature coming soon!')">View Data</button>
                <button class="btn-outline" onclick="alert('Feature coming soon!')">Account Settings</button>
            </div>
        </div>
    </div>
    
    <footer>
        <p>&copy; <?php echo date('Y'); ?> Srinakharinwirot University Information Study.</p>
    </footer>
</body>
</html>
