<?php
$momen = [
    [ 'Ulang Tahun',  'Rangkaian hangat dengan warna cerah untuk orang terdekat.' ],
    [ 'Wisuda',       'Buket ringkas yang mudah dibawa saat foto kelulusan.' ],
    [ 'Pernikahan',   'Papan ucapan, standing flower, atau hand bouquet bernuansa lembut.' ],
    [ 'Ucapan Duka',  'Papan bunga dan standing flower bernuansa tenang untuk turut berbelasungkawa.' ],
];
?>
<section class="section" id="momen">
    <div class="container split-layout">
        <div class="section-intro">
            <h2>Pilih berdasarkan acara</h2>
            <p>Belum yakin model yang cocok? Pilih jenis acara di samping untuk langsung berdiskusi tentang warna dan anggaran lewat WhatsApp.</p>
        </div>
        <ul class="momen-list">
            <?php foreach ( $momen as $m ) : ?>
                <li class="momen-item">
                    <a class="momen-link" href="<?php echo esc_url( tn_wa_link( 'Halo Navara Florist, saya mencari rangkaian bunga untuk acara ' . $m[0] . '.' ) ); ?>" target="_blank" rel="noopener">
                        <span>
                            <span class="momen-title"><?php echo esc_html( $m[0] ); ?></span>
                            <span class="momen-note"><?php echo esc_html( $m[1] ); ?></span>
                        </span>
                        <span class="momen-action">Tanya pilihan</span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
