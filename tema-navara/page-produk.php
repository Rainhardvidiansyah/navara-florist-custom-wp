<?php
get_header();

// Kumpulkan kategori (sesuai urutan klien) yang punya produk
$blok = [];
foreach ( tn_kategori_berurutan() as $c ) {
    $q = new WP_Query( [
        'post_type'      => 'produk',
        'posts_per_page' => 12,
        'no_found_rows'  => true,
        'tax_query'      => [ [
            'taxonomy' => 'kategori-produk',
            'field'    => 'term_id',
            'terms'    => $c->term_id,
        ] ],
    ] );
    if ( $q->have_posts() ) {
        $blok[] = [ $c, $q ];
    }
}
?>

<section class="section">
    <div class="container">
        <header class="section-head">
            <h1>Produk</h1>
            <p>Pilih jenis rangkaian, lalu geser untuk melihat pilihan desainnya.</p>
        </header>

        <?php if ( $blok ) : ?>
            <nav class="filter" aria-label="Lompat ke kategori">
                <?php foreach ( $blok as $b ) : ?>
                   <a class="chip" href="<?php echo esc_url( get_term_link( $b[0] ) ); ?>"><?php echo esc_html( $b[0]->name ); ?></a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
    </div>
</section>

<?php if ( $blok ) : ?>
    <?php foreach ( $blok as $i => $b ) : $c = $b[0]; $q = $b[1]; ?>
        <section class="section kategori<?php echo ( $i % 2 ) ? ' section--alt' : ''; ?>" id="<?php echo esc_attr( $c->slug ); ?>">
            <div class="container">
                <div class="kategori-head">
                    <h2><?php echo esc_html( $c->name ); ?></h2>
                    <div class="carousel-nav">
                    <a class="kategori-all" href="<?php echo esc_url( get_term_link( $c ) ); ?>">Lihat semua →</a>
                    <button type="button" class="carousel-btn" data-dir="-1" aria-label="Geser ke kiri">‹</button>
                    <button type="button" class="carousel-btn" data-dir="1" aria-label="Geser ke kanan">›</button>
                    </div>
                </div>

                <?php if ( $c->description ) : ?>
                    <p class="kategori-desc"><?php echo esc_html( $c->description ); ?></p>
                <?php endif; ?>

                <div class="carousel" tabindex="0" aria-label="Daftar <?php echo esc_attr( $c->name ); ?>">
                    <?php
                    while ( $q->have_posts() ) : $q->the_post();
                        echo '<div class="carousel-item">';
                        get_template_part( 'template-parts/card', 'produk' );
                        echo '</div>';
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
            </div>
        </section>
    <?php endforeach; ?>
<?php else : ?>
    <section class="section">
        <div class="container"><p class="center">Produk belum tersedia.</p></div>
    </section>
<?php endif; ?>

<?php get_footer(); ?>