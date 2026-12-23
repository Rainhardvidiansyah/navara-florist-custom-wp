<?php
$a = 'viewBox="0 0 48 48" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"';

$alasan = [
    [
        'judul' => 'Desain bisa disesuaikan',
        'teks'  => 'Warna, jenis bunga, dan tulisan ucapan dibicarakan dulu sebelum dikerjakan.',
        'ikon'  => '<svg ' . $a . '><path d="M12 36l2-8L32 10a4 4 0 0 1 6 6L20 34z"/><path d="M28 14l6 6"/></svg>',
    ],
    [
        'judul' => 'Pesan lewat WhatsApp',
        'teks'  => 'Kirim produk pilihan Anda, admin langsung membantu dari percakapan yang sama.',
        'ikon'  => '<svg ' . $a . '><path d="M8 12h32v20H20l-8 7v-7H8z"/><path d="M16 20h16M16 26h10"/></svg>',
    ],
    [
        'judul' => 'Buka 24 jam',
        'teks'  => 'Mau bertanya atau memesan kapan saja, kami siap melayani setiap hari.',
        'ikon'  => '<svg ' . $a . '><circle cx="24" cy="24" r="16"/><path d="M24 14v10l7 4"/></svg>',
    ],
    [
        'judul' => 'Testimoni pelanggan',
        'teks'  => 'Baca cerita pelanggan yang sudah memesan bunga bersama kami.',
        'ikon'  => '<svg ' . $a . '><path d="M24 8l5 11 12 1-9 8 3 12-11-6-11 6 3-12-9-8 12-1z"/></svg>',
    ],
];
?>
<section class="section alasan">
    <div class="container alasan-grid">

        <div class="alasan-intro">
            <h2>Kenapa harus Navara?</h2>
            <p>Memesan bunga seharusnya tidak merepotkan. Pilih rangkaian, ceritakan kebutuhan Anda, dan kami urus sisanya lewat WhatsApp.</p>
        </div>

        <div class="alasan-box">
            <?php foreach ( $alasan as $x ) : ?>
                <div class="alasan-item">
                    <span class="alasan-icon"><?php echo $x['ikon']; // phpcs:ignore WordPress.Security.EscapeOutput -- SVG statis dari tema ?></span>
                    <h3><?php echo esc_html( $x['judul'] ); ?></h3>
                    <p><?php echo esc_html( $x['teks'] ); ?></p>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>