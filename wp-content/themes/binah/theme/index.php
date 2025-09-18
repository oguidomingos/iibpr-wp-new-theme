<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no `home.php` file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package binah
 */

get_header();
?>

<?php get_template_part( 'template-parts/content/hero-section' ); ?>
<?php get_template_part( 'template-parts/content/transition-section' ); ?>
<?php get_template_part( 'template-parts/content/pain-section' ); ?>
<?php get_template_part( 'template-parts/content/solution-section' ); ?>
<?php get_template_part( 'template-parts/content/transition-section2' ); ?>
<?php get_template_part( 'template-parts/content/session-section' ); ?>
<?php get_template_part( 'template-parts/content/testimonials-section' ); ?>
<?php get_template_part( 'template-parts/content/difference-section' ); ?>
<?php get_template_part( 'template-parts/content/transition-section3' ); ?>
<?php get_template_part( 'template-parts/content/audience-section' ); ?>
<?php get_template_part('template-parts/content/urgency-section'); ?>
<?php get_template_part('template-parts/content/transition-section4'); ?>
<?php get_template_part('template-parts/content/cta-section'); ?>
<?php get_template_part('template-parts/content/epilogue-section'); ?>
<?php get_template_part('template-parts/content/microinsights-section'); ?>

<?php get_footer(); ?>
