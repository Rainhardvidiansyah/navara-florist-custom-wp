<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>
<article <?php post_class( 'section' ); ?>>
    <div class="container container--narrow">
        <header class="article-head">
            <h1><?php the_title(); ?></h1>
        </header>
        <div class="entry-content">
            <?php the_content(); ?>
        </div>
    </div>
</article>
<?php endwhile; ?>

<?php get_footer(); ?>