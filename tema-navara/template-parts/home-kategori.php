<?php
// Ikon garis sederhana per kategori (kunci = slug)
$a = 'viewBox="0 0 48 48" width="34" height="34" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"';

$ikon = [
    'bunga-papan'     => '<svg ' . $a . '><rect x="9" y="7" width="30" height="21" rx="2"/><circle cx="24" cy="15" r="3.5"/><path d="M16 23h16M18 28l-4 14M30 28l4 14"/></svg>',
    'bunga-meja'      => '<svg ' . $a . '><circle cx="24" cy="12" r="4"/><circle cx="16.5" cy="18" r="3.5"/><circle cx="31.5" cy="18" r="3.5"/><path d="M19 25h10l-2 15h-6z"/></svg>',
    'standing-flower' => '<svg ' . $a . '><circle cx="24" cy="11" r="5"/><circle cx="15.5" cy="19" r="4"/><circle cx="32.5" cy="19" r="4"/><path d="M24 16v26M16 42h16"/></svg>',
    'bloom-box'       => '<svg ' . $a . '><circle cx="17.5" cy="17" r="5"/><circle cx="30.5" cy="17" r="5"/><circle cx="24" cy="12" r="4"/><rect x="9" y="25" width="30" height="16" rx="2"/><path d="M9 30h30"/></svg>',
    'papan-akrilik'   => '<svg ' . $a . '><rect x="9" y="9" width="30" height="24" rx="3"/><path d="M30 12L20 30M16 19h10M16 25h6M15 41h18M24 33v8"/></svg>',
    'bouquet'         => '<svg ' . $a . '><circle cx="24" cy="11" r="4"/><circle cx="17" cy="17" r="4"/><circle cx="31" cy="17" r="4"/><path d="M15 24l9 18 9-18M20 33h8"/></svg>',
];

$ikon_umum = '<svg ' . $a . '><circle cx="24" cy="24" r="6"/><circle cx="24" cy="12" r="4"/><circle cx="24" cy="36" r="4"/><circle cx="12" cy="24" r="4"/><circle cx="36" cy="24" r="4"/></svg>';

$kategori = tn_kategori_berurutan();
if ( $kategori ) :
?>
<section class="section section--alt">
    <div class="container">
        <header class="section-head">
            <p class="eyebrow">Koleksi kami</p>
            <h2>Temukan rangkaian yang tepat</h2>
            <p>Pilih jenis rangkaian, lalu kami bantu sesuaikan desain dan ucapannya.</p>
        </header>

        <div class="koleksi-grid">
            <?php foreach ( $kategori as $i => $c ) : ?>
                <a class="koleksi-card" href="<?php echo esc_url( home_url( '/produk/#' . $c->slug ) ); ?>">
                    <?php if ( 0 === $i ) : ?>
                        <span class="badge">Paling dicari</span>
                    <?php endif; ?>
                    <span class="koleksi-icon">
                        <?php echo isset( $ikon[ $c->slug ] ) ? $ikon[ $c->slug ] : $ikon_umum; // phpcs:ignore WordPress.Security.EscapeOutput -- SVG statis dari tema ?>
                    </span>
                    <span class="koleksi-nama"><?php echo esc_html( $c->name ); ?></span>
                    <span class="koleksi-link">Lihat produk <span aria-hidden="true">→</span></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>