<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SWU Information Study - Home</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">SWU<span>Study</span></div>
        <div class="nav-links">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="logout.php" class="nav-link">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn-primary">Login</a>
            <?php endif; ?>
        </div>
    </nav>
    
    <main class="hero">
        <div class="hero-content">
            <h1>Welcome to the SWU<br>Information Study</h1>
            <p>Advancing knowledge through detailed demographic and informational data collection. Join us in shaping the educational landscape.</p>
            <div class="hero-actions">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn-primary">Go to Dashboard</a>
                <?php else: ?>
                    <a href="login.php" class="btn-primary">Get Started</a>
                    <a href="#" class="btn-outline" onclick="alert('Registration is currently closed for new participants.')">Learn More</a>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Srinakharinwirot University Information Study. All rights reserved.</p>
    </footer>
</body>
</html>
