<?php
/**
 * Register navigation menus.
 */
function anup_theme_menus() {
    register_nav_menus( array(
        'menu-1' => esc_html__( 'Primary', 'anup-theme' ),
        'footer' => esc_html__( 'Footer', 'anup-theme' ),
    ) );
}
add_action( 'after_setup_theme', 'anup_theme_menus' );
