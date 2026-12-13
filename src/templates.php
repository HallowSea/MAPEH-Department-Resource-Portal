<?php
$favicon_path = "assets/icons/logos/";


function pageFooter() {
    ?>
    <footer class="site-footer">
        <div class="footer-brand">
            <a href="index.php" class="footer-logo">
                <span class="icon-25 brand-icon"></span>
                <span>MAPEH Resource Portal</span>
            </a>
            <p>Learning materials for Music, Arts, PE and Health.</p>
            <img src="assets/icons/logos/LHS_Logo.png" alt="School logo" class="school-logo" width="48" height="48">
        </div>

        <div class="footer-explore">
            <h2>Explore</h2>
            <ul>
                <li><a href="index.php">Login</a></li>
                <li><a href="views/about.php">About</a></li>
                <li><a href="views/faq.php">FAQ</a></li>
            </ul>
        </div>

        <div class="footer-resources">
            <h2>Your Resources</h2>
        </div>

        <p class="footer-copy">&copy; <?php echo date('Y'); ?> MAPEH Resource Portal. All rights reserved.</p>
    </footer>
    <?php
}
