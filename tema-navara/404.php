<?php get_header(); ?>

<section class="section">
    <div class="container container--narrow center">
        <h1>Halaman tidak ditemukan</h1>
        <p>Maaf, halaman yang Anda cari tidak ada atau sudah dipindahkan.</p>
        <p>
            <a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Kembali ke Beranda</a>
            <a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/produk/' ) ); ?>">Lihat Produk</a>
        </p>
    </div>
</section>

<?php get_footer(); ?>