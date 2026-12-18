<?php
$hero_candidates = [
    '/assets/img/ini-baru.jpeg',
    '/assets/img/ini-baru.jpeg',
];
$hero_file = '';
$hero_url  = '';
foreach ( $hero_candidates as $rel_path ) {
    if ( file_exists( get_template_directory() . $rel_path ) ) {
        $hero_file = get_template_directory() . $rel_path;
        $hero_url  = get_template_directory_uri() . $rel_path;
        break;
    }
}

$produk_page = get_page_by_path( 'produk' );
$produk_url  = $produk_page ? get_permalink( $produk_page ) : '#produk';
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-text">
            <h1>Bunga segar, dirangkai satu per satu untuk momen Anda.</h1>
            <p class="lead">Kami menyiapkan buket, papan bunga, dan bunga meja sesuai permintaan. Setiap rangkaian dibuat baru ketika pesanan masuk.</p>
            <div class="hero-actions">
                <a class="btn" href="<?php echo esc_url( $produk_url ); ?>">Lihat Pilihan Rangkaian</a>
                <a class="btn btn--ghost" href="<?php echo esc_url( tn_wa_link() ); ?>" target="_blank" rel="noopener">Tanya via WhatsApp</a>
            </div>
        </div>
        <div class="hero-media">
            <?php if ( $hero_file ) : ?>
                <img src="<?php echo esc_url( $hero_url ); ?>" alt="Rangkaian bunga segar dari Navara Florist" width="640" height="800" fetchpriority="high">
            <?php else : ?>
                <div class="media-placeholder" role="img" aria-label="Foto utama rangkaian bunga belum diunggah">
                    <span>[Foto utama rangkaian bunga belum diunggah]</span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
