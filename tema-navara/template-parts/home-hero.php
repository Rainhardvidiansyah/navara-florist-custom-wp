<?php
$hero_file = get_template_directory() . '/assets/img/hero.jpg';
$hero_url  = get_template_directory_uri() . '/assets/img/hero.jpg';
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-text">
            <p class="eyebrow">Florist · Dirangkai dengan sepenuh hati</p>
            <h1>Bunga segar untuk setiap cerita Anda.</h1>
            <p class="lead">Buket, papan bunga, dan rangkaian pilihan yang dikerjakan satu per satu. Pilih desainnya, ceritakan momennya, kami yang merangkai.</p>
            <div class="hero-actions">
                <a class="btn" href="<?php echo esc_url( home_url( '/produk/' ) ); ?>">Lihat Produk</a>
                <a class="btn btn--ghost" href="<?php echo esc_url( tn_wa_link() ); ?>" target="_blank" rel="noopener">Konsultasi Gratis</a>
            </div>
        </div>
        <div class="hero-media">
            <?php if ( file_exists( $hero_file ) ) : ?>
                <img src="<?php echo esc_url( $hero_url ); ?>" alt="Rangkaian bunga segar dari Navara Florist" width="640" height="720" fetchpriority="high">
            <?php else : ?>
                <div class="img-placeholder" role="img" aria-label="Foto rangkaian bunga (belum diunggah)"></div>
            <?php endif; ?>
        </div>
    </div>
</section>