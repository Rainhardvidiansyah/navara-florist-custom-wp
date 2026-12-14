<?php
$momen = [
    [ 'Ulang Tahun',  'Kejutan manis untuk orang tersayang.' ],
    [ 'Wisuda',       'Rayakan kelulusan dengan buket cantik.' ],
    [ 'Pernikahan',   'Rangkaian elegan untuk hari bahagia.' ],
    [ 'Ucapan Duka',  'Turut berbela sungkawa dengan layak.' ],
];
?>
<section class="section section--alt">
    <div class="container">
        <header class="section-head">
            <h2>Pilih sesuai momen</h2>
            <p>Bingung memilih? Mulai dari acaranya, kami bantu carikan yang pas.</p>
        </header>
        <div class="grid grid-4">
            <?php foreach ( $momen as $m ) : ?>
                <a class="card card--link" href="<?php echo esc_url( home_url( '/produk/' ) ); ?>">
                    <h3><?php echo esc_html( $m[0] ); ?></h3>
                    <p><?php echo esc_html( $m[1] ); ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>