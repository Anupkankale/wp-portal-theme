<?php
/**
 * Template Name: Blog
 *
 * @package anup-theme
 */

get_header();
?>

<main id="primary" class="site-main">
    <section class="hero-section">
        <div class="container">
            <h1>Writing</h1>
            <p>Thoughts on WordPress development, trading psychology, and the intersection of AI and modern engineering.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid-2">
                <?php
                if ( have_posts() ) :
                    while ( have_posts() ) :
                        the_post();
                        ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'card flex flex-col p-0 overflow-hidden shadow-sm' ); ?>>
                            <?php if ( has_post_thumbnail() ) : ?>
                                <div class="h-48 overflow-hidden">
                                    <?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-full object-cover' ) ); ?>
                                </div>
                            <?php else : ?>
                                <div class="h-48 bg-slate-50 flex items-center justify-center text-4xl border-b border-color">📝</div>
                            <?php endif; ?>
                            
                            <div class="p-6 flex-grow flex flex-col">
                                <div class="text-xs text-muted font-bold uppercase tracking-wide mb-4">
                                    <?php echo get_the_date(); ?> • <?php the_category(', '); ?>
                                </div>
                                <h2 class="text-xl mb-4">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                                <div class="text-muted text-sm flex-grow mb-6">
                                    <?php the_excerpt(); ?>
                                </div>
                                <a href="<?php the_permalink(); ?>" class="font-bold text-primary flex items-center gap-2">Read Full Article <span aria-hidden="true">&rarr;</span></a>
                            </div>
                        </article>
                        <?php
                    endwhile;
                else :
                    ?>
                    <div class="bg-white p-12 text-center rounded-lg border border-dashed border-color col-span-2">
                        <p class="text-lg text-muted">No articles found yet. Check back soon!</p>
                    </div>
                    <?php
                endif;
                ?>
            </div>
            
            <div class="mt-12 flex justify-center">
                <?php the_posts_pagination(); ?>
            </div>
        </div>
    </section>
</main>

<style>
.h-48 { height: 12rem; }
.w-full { width: 100%; }
.h-full { height: 100%; }
.object-cover { object-fit: cover; }
.overflow-hidden { overflow: hidden; }
.col-span-2 { grid-column: span 2 / span 2; }
</style>

<?php
get_footer();
