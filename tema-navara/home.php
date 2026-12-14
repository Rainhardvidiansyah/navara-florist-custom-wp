<?php get_header(); ?>

<section class="section">
    <div class="container">
        <header class="section-head">
            <h1><?php single_post_title(); ?></h1>
            <p>Tips merawat bunga, ide hadiah, dan inspirasi rangkaian dari Navara Florist.</p>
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
            <p class="center">Artikel belum tersedia.</p>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>