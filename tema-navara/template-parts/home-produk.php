<?php
// Produk unggulan: 6 produk terbaru dari katalog
$unggulan = new WP_Query( [
    'post_type'      => 'produk',
    'posts_per_page' => 6,
    'no_found_rows'  => true,
] );

if ( $unggulan->have_posts() ) :
?>
<section class="section" id="produk">
    <div class="container">
        <header class="section-head">
            <h2>Produk unggulan</h2>
            <p>Beberapa pilihan favorit pelanggan kami.</p>
        </header>
        <div class="grid grid-3">
            <?php
            while ( $unggulan->have_posts() ) : $unggulan->the_post();
                get_template_part( 'template-parts/card', 'produk' );
            endwhile;
            wp_reset_postdata();
            ?>
        </div>
        <p class="center"><a class="btn" href="<?php echo esc_url( home_url( '/produk/' ) ); ?>">Lihat Semua Produk</a></p>
    </div>
</section>
<?php endif; ?>