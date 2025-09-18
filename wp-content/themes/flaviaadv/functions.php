<?php
/**
 * Theme functions and definitions
 */

// Setup Tailwind CSS
function flaviaadv_enqueue_styles() {
    // Enqueue Tailwind CSS
    wp_enqueue_style(
        'flaviaadv-tailwind', 
        get_template_directory_uri() . '/tailwind/tailwind-theme.css',
        array(),
        wp_get_theme()->get('Version')
    );

    // Add Google Fonts
    wp_enqueue_style(
        'flaviaadv-google-fonts',
        'https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Playfair+Display:wght@400;700&display=swap',
        array(),
        null
    );
}
add_action('wp_enqueue_scripts', 'flaviaadv_enqueue_styles');

// Theme supports
add_theme_support('title-tag');
add_theme_support('post-thumbnails');