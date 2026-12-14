<?php
$langkah = [
    [ 'Pilih rangkaian',   'Tentukan model dari pilihan di atas atau sampaikan referensi warna yang Anda inginkan.' ],
    [ 'Kirim detail via WhatsApp', 'Tuliskan nama penerima, alamat tujuan, kartu ucapan, dan waktu pengiriman.' ],
    [ 'Konfirmasi pesanan', 'Kami informasikan harga final, ketersediaan bunga hari itu, dan jadwal kirim.' ],
    [ 'Dirangkai dan dikirim', 'Bunga dirangkai setelah dikonfirmasi lalu diantar langsung ke alamat tujuan.' ],
];
?>
<section class="section section--sand" id="cara-pesan">
    <div class="container split-layout">
        <div class="section-intro">
            <h2>Cara memesan</h2>
            <p>Semua pemesanan dilayani langsung melalui WhatsApp agar Anda bisa menyesuaikan warna, kartu ucapan, dan jam antar tanpa proses checkout yang panjang.</p>
        </div>
        <ol class="proses-list">
            <?php foreach ( $langkah as $i => $l ) : ?>
                <li>
                    <span class="step-no"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
                    <div>
                        <h3><?php echo esc_html( $l[0] ); ?></h3>
                        <p><?php echo esc_html( $l[1] ); ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
