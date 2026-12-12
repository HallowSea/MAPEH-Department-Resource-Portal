<?php

include __DIR__ . "templates.php";
?>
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
    <?php pageFooter() ?>
</body>
</html>