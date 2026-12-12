<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAPEH Department</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/page.css">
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
    <main class="login-page">
        <section class="login-card">
            <div class="login-hero">
                <div class="hero-icons">
                    <span class="icon"></span>
                    <span class="icon"></span>
                    <span class="icon"></span>
                    <span class="icon"></span>
                </div>

                <div class="hero-text">
                    <h2 class="hero-dept">MAPEH DEPARTMENT</h2>
                    <p class="hero-subjects">Music &bull; Arts &bull; Physical Education &bull; Health</p>

                    <h1 class="hero-title">
                        <span class="light">Resources that inspire</span>
                        learning and growth
                    </h1>
                    <p class="hero-desc">A dedicated workspace for Administrators, Master teachers and Teachers.</p>
                </div>

                <p class="hero-footer">LAGRO SOURCE PORTAL</p>
            </div>

            <div class="login-form-area">
                <h2 class="form-title">Log in to your account</h2>

                <form action="login.php" method="post" class="login-form">
                    <div class="form-group">
                        <label for="email">Staff Email</label>
                        <div class="input-wrap">
                            <span class="icon"></span>
                            <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                        </div>
                        <a href="forgot-password.php" class="forgot-link">Forgot your password?</a>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrap">
                            <span class="icon"></span>
                            <input type="password" id="password" name="password" placeholder="Enter your password" required>
                            <button type="button" class="toggle-password" aria-label="Show password">
                                <span class="icon"></span>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">Log In</button>
                </form>

                <p class="help-text">
                    <span class="icon"></span>
                    Need a staff account? <strong>Contact your school Administrator</strong>
                </p>
            </div>
        </section>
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