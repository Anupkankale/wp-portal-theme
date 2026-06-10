<?php
/**
 * Register custom roles for the theme.
 */
function anup_theme_register_roles() {
    // 1. Client Role
    add_role( 'client', 'Client', array(
        'read' => true,
    ) );

    // 2. Stock Member Role
    add_role( 'stock_member', 'Stock Member', array(
        'read' => true,
    ) );

    // 3. Stock Advisor Role - FULL MANAGEMENT CAPS
    add_role( 'stock_advisor', 'Stock Advisor', array(
        'read' => true,
        'edit_posts' => true,
        'upload_files' => true,
        
        // Stock Call Permissions
        'edit_wpf_stock_calls' => true,
        'edit_others_wpf_stock_calls' => true,
        'edit_published_wpf_stock_calls' => true,
        'publish_wpf_stock_calls' => true,
        'read_wpf_stock_calls' => true,
        'delete_wpf_stock_calls' => true,
        'delete_others_wpf_stock_calls' => true,
        'delete_published_wpf_stock_calls' => true,
        
        // Client Stock Permissions
        'edit_wpf_client_stocks' => true,
        'edit_others_wpf_client_stocks' => true,
        'edit_published_wpf_client_stocks' => true,
        'publish_wpf_client_stocks' => true,
        'read_wpf_client_stocks' => true,
        'delete_wpf_client_stocks' => true,
        'delete_others_wpf_client_stocks' => true,
        'delete_published_wpf_client_stocks' => true,
    ) );
}
add_action( 'init', 'anup_theme_register_roles' );

/**
 * Filter admin menu for Stock Advisor
 */
function anup_theme_restrict_advisor_menu() {
    if ( current_user_can( 'stock_advisor' ) && ! current_user_can( 'administrator' ) ) {
        remove_menu_page( 'index.php' );                  // Dashboard
        remove_menu_page( 'edit.php' );                   // Posts
        remove_menu_page( 'edit.php?post_type=page' );    // Pages
        remove_menu_page( 'edit-comments.php' );          // Comments
        remove_menu_page( 'themes.php' );                 // Appearance
        remove_menu_page( 'plugins.php' );                // Plugins
        remove_menu_page( 'users.php' );                  // Users
        remove_menu_page( 'tools.php' );                  // Tools
        remove_menu_page( 'options-general.php' );        // Settings
        remove_menu_page( 'edit.php?post_type=wpf_project' ); // Client Projects
    }
}
add_action( 'admin_menu', 'anup_theme_restrict_advisor_menu', 999 );
