<?php
/**
 * Enqueue scripts and styles.
 */
function anup_theme_scripts() {
    // Base styles
    wp_enqueue_style( 'anup-theme-base', get_template_directory_uri() . '/css/base.css', array(), '1.0.0' );
    
    // Components styles
    wp_enqueue_style( 'anup-theme-components', get_template_directory_uri() . '/css/components.css', array('anup-theme-base'), '1.0.0' );
    
    // Theme stylesheet
    wp_enqueue_style( 'anup-theme-style', get_stylesheet_uri(), array('anup-theme-components'), '1.0.0' );

    // Fonts from Google Fonts - Senior Standards
    wp_enqueue_style( 'anup-theme-fonts', 'https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap', array(), null );

    // Base JS
    wp_enqueue_script( 'anup-theme-nav', get_template_directory_uri() . '/js/nav.js', array(), '1.0.0', true );

    // Portal CSS
    if ( is_page_template( 'page-templates/client-portal.php' ) ) {
        wp_enqueue_style( 'anup-theme-client-portal', get_template_directory_uri() . '/css/client-portal.css', array('anup-theme-components'), '1.0.0' );
        wp_enqueue_script( 'anup-theme-client-portal-js', get_template_directory_uri() . '/js/client-portal.js', array(), '1.0.0', true );
    }

    if ( is_page_template( 'page-templates/stock-members.php' ) ) {
        wp_enqueue_style( 'anup-theme-stock-portal', get_template_directory_uri() . '/css/stock-portal.css', array('anup-theme-components'), '1.0.0' );
    }
}
add_action( 'wp_enqueue_scripts', 'anup_theme_scripts' );
