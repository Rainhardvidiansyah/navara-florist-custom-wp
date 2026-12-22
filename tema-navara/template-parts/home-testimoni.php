<?php
$testi = new WP_Query( [
    'post_type'      => 'testimoni',
    'posts_per_page' => 3,
    'orderby'        => [ 'menu_order' => 'ASC', 'date' => 'DESC' ],
    'no_found_rows'  => true,
] );

if ( $testi->have_posts() ) :
?>
<section class="section">
    <div class="container">
        <header class="section-head">
            <h2>Kata mereka tentang Navara</h2>
            <p>Cerita dari pelanggan yang sudah mempercayakan bunganya kepada kami.</p>
        </header>
        <div class="testi-grid">
            <?php
            while ( $testi->have_posts() ) : $testi->the_post();
                get_template_part( 'template-parts/card', 'testimoni' );
            endwhile;
            wp_reset_postdata();
            ?>
        </div>
        <p class="center"><a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/testimoni/' ) ); ?>">Lihat Semua Testimoni</a></p>
    </div>
</section>
<?php endif; ?>