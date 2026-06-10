<?php
/**
 * Template Name: Home
 *
 * @package anup-theme
 */

get_header();
?>

<main id="primary" class="site-main">
    <?php get_template_part( 'template-parts/home/hero' ); ?>
    <?php get_template_part( 'template-parts/home/services' ); ?>
    <?php get_template_part( 'template-parts/home/work-preview' ); ?>
    
    <div class="bg-slate-50">
        <?php get_template_part( 'template-parts/home/trading-preview' ); ?>
    </div>
    
    <?php get_template_part( 'template-parts/home/cta' ); ?>
</main>

<?php
get_footer();
