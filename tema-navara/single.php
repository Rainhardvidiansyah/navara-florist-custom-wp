<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>
<article <?php post_class( 'section' ); ?>>
    <div class="container container--narrow">
        <header class="article-head">
            <p class="post-meta">
                <?php the_category( ', ' ); ?> ·
                <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
            </p>
            <h1><?php the_title(); ?></h1>
        </header>

        <?php if ( has_post_thumbnail() ) : ?>
            <div class="article-cover"><?php the_post_thumbnail( 'large' ); ?></div>
        <?php endif; ?>

        <div class="entry-content">
            <?php the_content(); ?>
        </div>

        <aside class="article-cta">
            <h2>Butuh rangkaian bunga?</h2>
            <p>Konsultasikan kebutuhan Anda, kami bantu dari memilih sampai mengirim.</p>
            <a class="btn" href="<?php echo esc_url( tn_wa_link( 'Halo Navara Florist, saya membaca artikel "' . get_the_title() . '" dan ingin bertanya.' ) ); ?>" target="_blank" rel="noopener">Chat via WhatsApp</a>
        </aside>
    </div>
</article>
<?php endwhile; ?>

<?php get_footer(); ?>