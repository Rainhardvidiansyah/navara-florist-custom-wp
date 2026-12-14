<?php
$langkah = [
    [ 'Pilih produk',   'Lihat katalog dan tentukan rangkaian yang Anda suka.' ],
    [ 'Chat WhatsApp',  'Kirim produk, nama penerima, alamat, dan ucapan.' ],
    [ 'Konfirmasi',     'Kami konfirmasi harga, ketersediaan, dan jadwal kirim.' ],
    [ 'Bunga dikirim',  'Rangkaian tiba segar di tujuan, tepat waktu.' ],
];
?>
<section class="section section--alt">
    <div class="container">
        <header class="section-head">
            <h2>Cara pesan</h2>
            <p>Sederhana, tanpa keranjang yang rumit.</p>
        </header>
        <ol class="steps">
            <?php foreach ( $langkah as $i => $l ) : ?>
                <li>
                    <span class="step-no"><?php echo (int) ( $i + 1 ); ?></span>
                    <h3><?php echo esc_html( $l[0] ); ?></h3>
                    <p><?php echo esc_html( $l[1] ); ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>