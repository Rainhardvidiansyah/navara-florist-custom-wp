<?php
get_header();

$produk_page = get_page_by_path( 'produk' );
$katalog_url = $produk_page ? get_permalink( $produk_page ) : home_url( '/#produk' );
?>

<section class="section">
    <div class="container container--narrow center">
        <h1>Halaman tidak ditemukan</h1>
        <p class="lead not-found-lead">Maaf, halaman yang Anda cari tidak ada atau sudah dipindahkan.</p>
        <div class="btn-group btn-group--center">
            <a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Kembali ke Beranda</a>
            <a class="btn btn--ghost" href="<?php echo esc_url( $katalog_url ); ?>">Lihat Produk</a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
