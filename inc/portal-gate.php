<?php
/**
 * Portal access control.
 */

function anup_theme_gate_client() {
    if ( ! is_user_logged_in() ) {
        wp_redirect( home_url( '/index.php?pagename=client-login' ) );
        exit;
    }
    
    if ( ! current_user_can( 'client' ) && ! current_user_can( 'administrator' ) ) {
        wp_redirect( home_url( '/' ) );
        exit;
    }
}

function anup_theme_gate_stock() {
    if ( ! is_user_logged_in() ) {
        wp_redirect( home_url( '/index.php?pagename=join' ) );
        exit;
    }

    if ( ! current_user_can( 'stock_member' ) && ! current_user_can( 'administrator' ) ) {
        wp_redirect( home_url( '/index.php?pagename=join' ) );
        exit;
    }
}

function anup_theme_login_redirect( $redirect_to, $request, $user ) {
    if ( isset( $user->roles ) && is_array( $user->roles ) ) {
        if ( in_array( 'stock_advisor', $user->roles ) ) {
            return home_url( '/index.php?pagename=advisor-dashboard' );
        } elseif ( in_array( 'client', $user->roles ) ) {
            return home_url( '/index.php?pagename=client-portal' );
        } elseif ( in_array( 'stock_member', $user->roles ) ) {
            return home_url( '/index.php?pagename=stock-members' );
        } elseif ( in_array( 'administrator', $user->roles ) ) {
            return admin_url();
        }
    }
    return $redirect_to;
}
add_filter( 'login_redirect', 'anup_theme_login_redirect', 10, 3 );

/**
 * Handle auto-redirect if already logged in.
 */
function anup_theme_check_logged_in() {
    if ( is_page_template( 'page-templates/client-login.php' ) && is_user_logged_in() ) {
        $user = wp_get_current_user();
        if ( in_array( 'stock_advisor', $user->roles ) ) {
            wp_redirect( home_url( '/index.php?pagename=advisor-dashboard' ) );
            exit;
        } elseif ( in_array( 'client', $user->roles ) || current_user_can( 'administrator' ) ) {
            wp_redirect( home_url( '/index.php?pagename=client-portal' ) );
            exit;
        } elseif ( in_array( 'stock_member', $user->roles ) ) {
            wp_redirect( home_url( '/index.php?pagename=stock-members' ) );
            exit;
        }
    }
}
add_action( 'template_redirect', 'anup_theme_check_logged_in' );

/**
 * Redirect failed logins back to custom login page.
 */
function anup_theme_login_failed() {
    $referrer = wp_get_referer();
    if ( $referrer && ! is_wp_error( $referrer ) && strpos( $referrer, 'client-login' ) !== false ) {
        wp_redirect( add_query_arg( 'login', 'failed', home_url( '/index.php?pagename=client-login' ) ) );
        exit;
    }
}
add_action( 'wp_login_failed', 'anup_theme_login_failed' );

/**
 * Handle empty username/password.
 */
function anup_theme_authenticate_check( $user, $username, $password ) {
    if ( isset( $_POST['log'] ) && ( empty( $username ) || empty( $password ) ) ) {
        $referrer = wp_get_referer();
        if ( $referrer && ! is_wp_error( $referrer ) && strpos( $referrer, 'client-login' ) !== false ) {
            wp_redirect( add_query_arg( 'login', 'failed', home_url( '/index.php?pagename=client-login' ) ) );
            exit;
        }
    }
    return $user;
}
add_filter( 'authenticate', 'anup_theme_authenticate_check', 1, 3 );
