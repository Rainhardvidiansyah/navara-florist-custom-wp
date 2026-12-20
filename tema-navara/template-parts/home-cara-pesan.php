<?php
$langkah = [
    [ 'Pilih produk',  'Lihat katalog dan tentukan jenis rangkaian yang Anda butuhkan.' ],
    [ 'Chat WhatsApp', 'Kirim produk pilihan, tulisan ucapan, alamat tujuan, dan jadwal kirim.' ],
    [ 'Konfirmasi',    'Kami konfirmasi harga, ketersediaan, dan jadwal pengiriman.' ],
    [ 'Bunga dikirim', 'Rangkaian dikirim ke alamat tujuan sesuai jadwal yang disepakati.' ],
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
