<?php
// Deskripsi singkat per kategori (kunci = slug)
$deskripsi = [
    'bunga-papan'     => 'Ucapan selamat, grand opening, pelantikan, dan duka cita.',
    'bunga-meja'      => 'Rangkaian untuk meja resepsionis, ruang rapat, dan acara.',
    'standing-flower' => 'Rangkaian berdiri untuk pembukaan dan perayaan.',
    'bloom-box'       => 'Bunga dalam kotak, praktis dan elegan sebagai hadiah.',
    'papan-akrilik'   => 'Papan akrilik dengan ucapan, tampil rapi dan modern.',
    'bouquet'         => 'Buket tangan untuk ulang tahun, wisuda, dan momen personal.',
];

$kategori = tn_kategori_berurutan();
if ( $kategori ) :
?>
<section class="section section--alt">
    <div class="container">
        <header class="section-head">
            <h2>Pilih jenis rangkaian</h2>
            <p>Dari bunga papan untuk perusahaan sampai buket untuk orang tersayang.</p>
        </header>
        <div class="grid grid-3">
            <?php foreach ( $kategori as $i => $c ) : ?>
                <a class="card card--link card--kategori" href="<?php echo esc_url( home_url( '/produk/#' . $c->slug ) ); ?>">
                    <?php if ( 0 === $i ) : ?>
                        <span class="badge">Paling dicari</span>
                    <?php endif; ?>

                    <div class="kategori-img">
                        <?php
                        $img = tn_gambar_kategori( $c->term_id, $c->name );
                        if ( $img ) {
                            echo $img; // phpcs:ignore WordPress.Security.EscapeOutput -- HTML gambar dari WordPress
                        } else {
                            echo '<div class="img-placeholder" role="img" aria-label="' . esc_attr( $c->name ) . '"></div>';
                        }
                        ?>
                    </div>

                    <div class="kategori-body">
                        <h3><?php echo esc_html( $c->name ); ?></h3>
                        <p><?php echo esc_html( isset( $deskripsi[ $c->slug ] ) ? $deskripsi[ $c->slug ] : $c->description ); ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>