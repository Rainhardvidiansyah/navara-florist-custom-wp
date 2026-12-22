<?php
get_header();

$testi = new WP_Query( [
    'post_type'      => 'testimoni',
    'posts_per_page' => 30,
    'orderby'        => [ 'menu_order' => 'ASC', 'date' => 'DESC' ],
    'no_found_rows'  => true,
] );
?>

<section class="section">
    <div class="container">
        <header class="section-head">
            <h1>Testimoni</h1>
            <p>Terima kasih untuk kepercayaan para pelanggan kami.</p>
        </header>

        <?php if ( $testi->have_posts() ) : ?>
            <div class="testi-grid">
                <?php
                while ( $testi->have_posts() ) : $testi->the_post();
                    get_template_part( 'template-parts/card', 'testimoni' );
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
        <?php else : ?>
            <p class="center">Testimoni belum tersedia.</p>
        <?php endif; ?>

        <p class="center">
            <a class="btn" href="<?php echo esc_url( tn_wa_link() ); ?>" target="_blank" rel="noopener">Pesan via WhatsApp</a>
        </p>
    </div>
</section>

<?php get_footer(); ?>