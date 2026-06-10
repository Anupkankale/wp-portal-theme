<nav class="portal-nav-horizontal">
    <div class="container">
        <ul class="flex items-center gap-2 py-2">
            <?php if ( current_user_can( 'stock_advisor' ) || current_user_can( 'administrator' ) ) : ?>
                <li>
                    <a href="<?php echo esc_url( home_url( '/index.php?pagename=advisor-dashboard' ) ); ?>" class="nav-item">
                        <span>👔</span> Advisor Terminal
                    </a>
                </li>
            <?php endif; ?>
            
            <?php if ( current_user_can( 'client' ) || current_user_can( 'administrator' ) ) : ?>
                <li>
                    <a href="<?php echo esc_url( home_url( '/index.php?pagename=client-portal' ) ); ?>" class="nav-item">
                        <span>📊</span> Dashboard
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-item">
                        <span>💼</span> My Projects
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-item">
                        <span>💳</span> Payments
                    </a>
                </li>
            <?php endif; ?>

            <?php if ( current_user_can( 'stock_member' ) || current_user_can( 'administrator' ) ) : ?>
                <li>
                    <a href="<?php echo esc_url( home_url( '/index.php?pagename=stock-members' ) ); ?>" class="nav-item">
                        <span>📈</span> Live Calls
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-item">
                        <span>📜</span> Call History
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-item">
                        <span>🏆</span> Performance
                    </a>
                </li>
            <?php endif; ?>
            
            <li class="ml-auto">
                <a href="<?php echo wp_logout_url( home_url() ); ?>" class="nav-item text-danger hover:bg-red-50">
                    <span>🚪</span> Logout
                </a>
            </li>
        </ul>
    </div>
</nav>

<style>
.portal-nav-horizontal {
    background: #fff;
    border-bottom: 1px solid var(--border-color);
    position: sticky;
    top: 73px; /* Stays below the main header (header is approx 73px) */
    z-index: 40;
    box-shadow: 0 1px 2px 0 rgba(0,0,0,0.05);
}

.portal-nav-horizontal .nav-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1rem;
    border-radius: var(--radius-md);
    color: var(--slate-700);
    font-size: 0.875rem;
    font-weight: 600;
    transition: all 0.2s ease;
}

.portal-nav-horizontal .nav-item:hover {
    background-color: var(--slate-50);
    color: var(--primary);
}

.portal-nav-horizontal .ml-auto {
    margin-left: auto;
}

.py-2 { padding-top: 0.5rem; padding-bottom: 0.5rem; }
</style>
