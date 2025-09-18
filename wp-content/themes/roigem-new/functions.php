<?php
/**
 * Enqueue Font Awesome
 */
if (!function_exists('roigem_enqueue_font_awesome')) {
    function roigem_enqueue_font_awesome() {
        wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
    }
    add_action('wp_enqueue_scripts', 'roigem_enqueue_font_awesome');
}

