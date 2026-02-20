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


