<?php
// Sementara: kartu contoh. Nanti diganti data asli dari katalog.
$contoh = [
    [ 'Buket Mawar Klasik',  'Mulai Rp xxx.000' ],
    [ 'Buket Pastel',        'Mulai Rp xxx.000' ],
    [ 'Papan Bunga Ucapan',  'Mulai Rp xxx.000' ],
    [ 'Standing Flower',     'Mulai Rp xxx.000' ],
    [ 'Bunga Meja',          'Mulai Rp xxx.000' ],
    [ 'Bloom Box',           'Mulai Rp xxx.000' ],
];
?>
<section class="section" id="produk">
    <div class="container">
        <header class="section-head">
            <h2>Produk unggulan</h2>
            <p>Beberapa pilihan favorit pelanggan kami.</p>
        </header>
        <div class="grid grid-3">
            <?php foreach ( $contoh as $p ) : ?>
                <article class="product">
                    <div class="img-placeholder" role="img" aria-label="Foto <?php echo esc_attr( $p[0] ); ?>"></div>
                    <h3><?php echo esc_html( $p[0] ); ?></h3>
                    <p class="price"><?php echo esc_html( $p[1] ); ?></p>
                    <a class="btn btn--ghost btn--sm" href="<?php echo esc_url( tn_wa_link( 'Halo Navara Florist, saya tertarik dengan ' . $p[0] . '.' ) ); ?>" target="_blank" rel="noopener">Pesan</a>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="center"><a class="btn" href="<?php echo esc_url( home_url( '/produk/' ) ); ?>">Lihat Semua Produk</a></p>
    </div>
</section>