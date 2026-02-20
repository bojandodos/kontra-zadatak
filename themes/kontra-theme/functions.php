<?php


// ------------------------
// Frontend styles
// ------------------------
function kontra_enqueue_styles() {
    wp_enqueue_style(
        'kontra-style',
        get_stylesheet_uri(),
        array(),
        filemtime( get_stylesheet_directory() . '/style.css' )
    );
}
add_action( 'wp_enqueue_scripts', 'kontra_enqueue_styles' );


// ------------------------
// Backend (Gutenberg) styles
// ------------------------
add_action( 'after_setup_theme', function() {
    add_theme_support( 'editor-styles' );
    add_editor_style( 'style.css' ); 
});


// ------------------------
// Jokes Block Scripts (Frontend + Editor)
// ------------------------
function enqueue_jokes_block_scripts() {
    $js_file_path = get_template_directory() . '/src/jokes-block/view.js';
    $js_file_url  = get_template_directory_uri() . '/src/jokes-block/view.js';

    if ( file_exists( $js_file_path ) ) {
        wp_enqueue_script(
            'jokes-block-view',
            $js_file_url,
            array(),
            filemtime( $js_file_path ), // cache-busting
            true
        );

        wp_localize_script( 'jokes-block-view', 'jokesBlock', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('jokes_ajax_nonce'),
        ));
    }
}
add_action( 'enqueue_block_assets', 'enqueue_jokes_block_scripts' );


// ------------------------
// AJAX endpoint for jokes
// ------------------------
add_action('wp_ajax_fetch_jokes', 'fetch_jokes_callback');
add_action('wp_ajax_nopriv_fetch_jokes', 'fetch_jokes_callback');

function fetch_jokes_callback() {
    check_ajax_referer('jokes_ajax_nonce', 'nonce');

    $response = wp_remote_get('https://official-joke-api.appspot.com/random_ten');

    if ( is_wp_error($response) ) {
        wp_send_json_error('Error fetching jokes');
    }

    $body = wp_remote_retrieve_body($response);
    $jokes = json_decode($body, true);

    if ( !$jokes ) {
        wp_send_json_error('Invalid response from API');
    }

    wp_send_json_success($jokes);
}