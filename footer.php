<footer id="colophon" class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-widget">
                <h3><?php bloginfo( 'name' ); ?></h3>
                <p class="text-muted">Building modern web experiences and providing data-driven market analysis.</p>
            </div>
            <div class="footer-widget">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="<?php echo esc_url( home_url( '/index.php?pagename=work' ) ); ?>">Work</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/index.php?pagename=about' ) ); ?>">About</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/index.php?pagename=blog' ) ); ?>">Blog</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/index.php?pagename=contact' ) ); ?>">Contact</a></li>
                </ul>
            </div>
            <div class="footer-widget">
                <h3>Connect</h3>
                <ul>
                    <li><a href="#">Twitter / X</a></li>
                    <li><a href="#">GitHub</a></li>
                    <li><a href="#">LinkedIn</a></li>
                </ul>
            </div>
        </div>
        <div class="site-info">
            <span>&copy; <?php echo date('Y'); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</span>
            <span>Designed by Anup Kankale</span>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
