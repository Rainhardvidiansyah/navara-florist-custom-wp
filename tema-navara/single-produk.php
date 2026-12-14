<?php
get_header();

$produk_page = get_page_by_path( 'produk' );
$katalog_url = $produk_page ? get_permalink( $produk_page ) : home_url( '/produk/' );
?>

<?php while ( have_posts() ) : the_post(); ?>
<section class="section">
    <div class="container">
        <nav class="breadcrumb" aria-label="Navigasi produk">
            <a class="back-link" href="<?php echo esc_url( $katalog_url ); ?>">Kembali ke Semua Produk</a>
        </nav>

        <div class="product-single">
            <div class="product-single-media">
                <?php
                if ( has_post_thumbnail() ) {
                    the_post_thumbnail( 'large', [ 'fetchpriority' => 'high' ] );
                } else {
                    echo '<div class="media-placeholder" role="img" aria-label="Foto ' . esc_attr( get_the_title() ) . ' belum tersedia"><span>[Foto produk belum diunggah]</span></div>';
                }
                ?>
            </div>
            <div class="product-single-info">
                <?php $daftar_kategori = get_the_term_list( get_the_ID(), 'kategori-produk', '', ', ' ); ?>
                <?php if ( $daftar_kategori && ! is_wp_error( $daftar_kategori ) ) : ?>
                    <p class="product-tag"><?php echo wp_kses_post( $daftar_kategori ); ?></p>
                <?php endif; ?>

                <h1><?php the_title(); ?></h1>
                <p class="price price--lg"><?php echo esc_html( tn_harga_tampil() ); ?></p>

                <?php if ( trim( get_the_content() ) ) : ?>
                    <div class="entry-content"><?php the_content(); ?></div>
                <?php else : ?>
                    <p class="product-desc">Rangkaian disiapkan sesuai pesanan. Warna bunga dan kartu ucapan dapat disesuaikan saat konsultasi di WhatsApp.</p>
                <?php endif; ?>

                <div class="btn-group">
                    <a class="btn" href="<?php echo esc_url( tn_wa_link( 'Halo Navara Florist, saya ingin memesan ' . get_the_title() . '.' ) ); ?>" target="_blank" rel="noopener">Pesan via WhatsApp</a>
                    <a class="btn btn--ghost" href="<?php echo esc_url( $katalog_url ); ?>">Lihat Semua Produk</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endwhile; ?>

<?php get_footer(); ?>
