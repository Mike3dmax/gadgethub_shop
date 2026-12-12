<?php
/**
 * Front page.
 *
 * @package GadgetHub
 */

get_header();
?>
<?php get_template_part( 'template-parts/home/hero' ); ?>
<?php get_template_part( 'template-parts/home/trending' ); ?>
<?php get_template_part( 'template-parts/home/promos' ); ?>
<?php get_template_part( 'template-parts/home/categories' ); ?>
<?php get_template_part( 'template-parts/home/compact' ); ?>
<?php get_template_part( 'template-parts/home/services' ); ?>
<?php get_template_part( 'template-parts/home/testimonials' ); ?>
<?php get_template_part( 'template-parts/home/brands' ); ?>
<?php get_template_part( 'template-parts/home/journal' ); ?>
<?php
get_footer();
