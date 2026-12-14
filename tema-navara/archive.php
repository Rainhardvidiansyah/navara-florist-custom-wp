<?php get_header(); ?>

<section class="section">
    <div class="container">
        <header class="section-head">
            <h1><?php the_archive_title(); ?></h1>
            <?php the_archive_description( '<div>', '</div>' ); ?>
        </header>

        <?php if ( have_posts() ) : ?>
            <div class="grid grid-3">
                <?php
                while ( have_posts() ) : the_post();
                    get_template_part( 'template-parts/card', 'artikel' );
                endwhile;
                ?>
            </div>
            <?php the_posts_pagination( [ 'prev_text' => '‹ Sebelumnya', 'next_text' => 'Berikutnya ›' ] ); ?>
        <?php else : ?>
            <p class="center">Belum ada artikel di kategori ini.</p>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>