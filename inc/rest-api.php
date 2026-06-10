<?php
/**
 * Custom REST API endpoints.
 */

function anup_theme_register_rest_routes() {
    register_rest_route( 'anup/v1', '/performance', array(
        'methods' => 'GET',
        'callback' => 'anup_theme_get_performance_stats',
        'permission_callback' => '__return_true',
    ) );
}
add_action( 'rest_api_init', 'anup_theme_register_rest_routes' );

function anup_theme_get_performance_stats() {
    return array(
        'win_rate' => '68%',
        'total_calls' => 18,
        'avg_profit' => '+₹1,240',
    );
}
