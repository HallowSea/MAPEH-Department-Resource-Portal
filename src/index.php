<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAPEH Department</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <!-- Logo area -->
        <div class="logo">
            <a href="index.php" aria-label="MAPEH Resource Portal home">
                <img src="assets/images/logo.png" alt="MAPEH Resource Portal logo" width="48" height="48">
            </a>
        </div>

        <!-- Navigation bar -->
        <nav class="main-nav" aria-label="Main navigation">
            <ul>
                <li><a href="index.php" aria-current="page">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="faq.php">FAQ</a></li>
            </ul>
        </nav>

        <!-- Login button -->
        <div class="header-actions">
            <a href="login.php" class="btn-login">Login</a>
        </div>
    </header>
    <main>

    </main>
    <footer class="site-footer">
        <div class="footer-brand">
            <a href="index.php" class="footer-logo">
                <img src="assets/images/logo.png" alt="" width="48" height="48">
                <span>MAPEH Resource Portal</span>
            </a>
            <p>Learning materials for Music, Arts, PE and Health.</p>
            <img src="assets/icons/LHS_Logo.png" alt="School logo" class="school-logo" width="48" height="48">
        </div>

        <div class="footer-explore">
            <h2>Explore</h2>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="faq.php">FAQ</a></li>
            </ul>
        </div>

        <div class="footer-resources">
            <h2>Your Resources</h2>
        </div>

        <p class="footer-copy">&copy; <?php echo date('Y'); ?> MAPEH Resource Portal. All rights reserved.</p>
    </footer>
</body>
</html>