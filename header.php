<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="masthead" class="site-header">
    <nav id="site-navigation" class="main-navigation">
        <div class="container flex justify-between items-center">
            <div class="site-branding flex items-center gap-2">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                    <span class="text-primary">●</span> <?php bloginfo( 'name' ); ?>
                </a>
            </div>
            
            <div class="header-right flex items-center gap-6">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'menu-1',
                    'menu_id'        => 'primary-menu',
                    'container'      => false,
                ) );
                ?>
                
                <?php if ( is_user_logged_in() ) : 
                    $user = wp_get_current_user();
                ?>
                    <span class="text-sm text-muted">Hey, <span class="font-semibold text-primary"><?php echo esc_html( $user->display_name ); ?></span></span>
                <?php else : ?>
                    <a href="<?php echo esc_url( home_url( '/index.php?pagename=client-login' ) ); ?>" class="btn btn-secondary">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>
