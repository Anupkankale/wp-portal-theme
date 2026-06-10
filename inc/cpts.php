<?php
/**
 * Register Custom Post Types.
 */

function anup_theme_register_cpts() {
    // Project CPT
    register_post_type( 'wpf_project', array(
        'labels' => array(
            'name' => 'Projects',
            'singular_name' => 'Project',
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-portfolio',
    ) );

    // Milestone CPT
    register_post_type( 'wpf_milestone', array(
        'labels' => array(
            'name' => 'Milestones',
            'singular_name' => 'Milestone',
        ),
        'public' => false,
        'show_ui' => true,
        'supports' => array( 'title', 'editor', 'custom-fields' ),
        'menu_icon' => 'dashicons-yes',
    ) );
    
    // Stock Call CPT
    register_post_type( 'wpf_stock_call', array(
        'labels' => array(
            'name' => 'Stock Calls',
            'singular_name' => 'Stock Call',
        ),
        'public' => true,
        'supports' => array( 'title', 'editor', 'custom-fields' ),
        'menu_icon' => 'dashicons-chart-line',
        'capability_type' => 'wpf_stock_call',
        'map_meta_cap'    => true,
    ) );

    // Client Stock Portfolio CPT
    register_post_type( 'wpf_client_stock', array(
        'labels' => array(
            'name' => 'Client Stocks',
            'singular_name' => 'Client Stock',
        ),
        'public' => false,
        'show_ui' => true,
        'supports' => array( 'title', 'custom-fields' ),
        'menu_icon' => 'dashicons-chart-bar',
        'show_in_rest' => true,
        'capability_type' => 'wpf_client_stock',
        'map_meta_cap'    => true,
    ) );
}
add_action( 'init', 'anup_theme_register_cpts' );
