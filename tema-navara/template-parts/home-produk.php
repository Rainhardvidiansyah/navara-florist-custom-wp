<?php
// Katalog awal sebelum halaman produk khusus diisi penuh dari CMS.
$unggulan = [
    'nama'     => 'Buket Mawar Klasik',
    'kategori' => 'buket',
    'label'    => 'Pilihan utama · Buket',
    'deskripsi'=> 'Rangkaian mawar segar dengan balutan kertas pembungkus netral, cocok untuk ulang tahun maupun ucapan selamat.',
    'harga'    => 'Harga menyesuaikan jumlah tangkai dan ukuran',
    'gambar'   => 'buket-mawar.jpg',
];

$katalog = [
    [ 'Buket Pastel',        'buket',   'Harga menyesuaikan ukuran rangkaian', 'buket-pastel.jpg' ],
    [ 'Papan Bunga Ucapan',  'papan',   'Harga menyesuaikan ukuran papan',     'papan-bunga.jpg' ],
    [ 'Standing Flower',     'papan',   'Harga menyesuaikan jumlah rangkaian', 'standing-flower.jpg' ],
    [ 'Bunga Meja',          'meja',    'Harga menyesuaikan jenis vas',        'bunga-meja.jpg' ],
    [ 'Bloom Box',           'meja',    'Harga menyesuaikan ukuran kotak',     'bloom-box.jpg' ],
];

$produk_page = get_page_by_path( 'produk' );

$cari_gambar = function ( $nama_file ) {
    foreach ( [ '/assets/images/', '/assets/img/' ] as $folder ) {
        if ( file_exists( get_template_directory() . $folder . $nama_file ) ) {
            return get_template_directory_uri() . $folder . $nama_file;
        }
    }
    return '';
};
?>
<section class="section section--alt" id="produk">
    <div class="container">
        <div class="produk-header">
            <div class="section-intro">
                <h2>Pilihan rangkaian</h2>
                <p>Pilih kategori di samping untuk menyaring jenis rangkaian yang Anda cari.</p>
            </div>
            <div class="filter-bar" role="group" aria-label="Saring kategori rangkaian">
                <button type="button" class="filter-btn" data-filter="semua" aria-pressed="true">Semua</button>
                <button type="button" class="filter-btn" data-filter="buket" aria-pressed="false">Buket</button>
                <button type="button" class="filter-btn" data-filter="papan" aria-pressed="false">Papan &amp; Standing</button>
                <button type="button" class="filter-btn" data-filter="meja" aria-pressed="false">Meja &amp; Box</button>
            </div>
        </div>

        <article class="product-featured" data-category="<?php echo esc_attr( $unggulan['kategori'] ); ?>">
            <div>
                <?php $unggulan_img = $cari_gambar( $unggulan['gambar'] ); ?>
                <?php if ( $unggulan_img ) : ?>
                    <img src="<?php echo esc_url( $unggulan_img ); ?>" alt="<?php echo esc_attr( $unggulan['nama'] ); ?>" width="640" height="512" loading="lazy">
                <?php else : ?>
                    <div class="media-placeholder" role="img" aria-label="Foto <?php echo esc_attr( $unggulan['nama'] ); ?> belum diunggah">
                        <span>[Foto <?php echo esc_html( $unggulan['nama'] ); ?> belum diunggah]</span>
                    </div>
                <?php endif; ?>
            </div>
            <div>
                <p class="product-tag"><?php echo esc_html( $unggulan['label'] ); ?></p>
                <h3><?php echo esc_html( $unggulan['nama'] ); ?></h3>
                <p class="product-desc"><?php echo esc_html( $unggulan['deskripsi'] ); ?></p>
                <p class="price"><?php echo esc_html( $unggulan['harga'] ); ?></p>
                <a class="btn" href="<?php echo esc_url( tn_wa_link( 'Halo Navara Florist, saya ingin memesan ' . $unggulan['nama'] . '.' ) ); ?>" target="_blank" rel="noopener">Tanya <?php echo esc_html( $unggulan['nama'] ); ?></a>
            </div>
        </article>

        <div class="grid grid-3" id="produk-grid">
            <?php foreach ( $katalog as $p ) : ?>
                <?php $img_url = $cari_gambar( $p[3] ); ?>
                <article class="product" data-category="<?php echo esc_attr( $p[1] ); ?>">
                    <?php if ( $img_url ) : ?>
                        <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $p[0] ); ?>" width="480" height="600" loading="lazy">
                    <?php else : ?>
                        <div class="media-placeholder" role="img" aria-label="Foto <?php echo esc_attr( $p[0] ); ?> belum diunggah">
                            <span>[Foto <?php echo esc_html( $p[0] ); ?> belum diunggah]</span>
                        </div>
                    <?php endif; ?>
                    <h3><?php echo esc_html( $p[0] ); ?></h3>
                    <p class="price"><?php echo esc_html( $p[2] ); ?></p>
                    <a class="btn btn--ghost btn--sm" href="<?php echo esc_url( tn_wa_link( 'Halo Navara Florist, saya tertarik dengan ' . $p[0] . '.' ) ); ?>" target="_blank" rel="noopener">Pesan <?php echo esc_html( $p[0] ); ?></a>
                </article>
            <?php endforeach; ?>
        </div>

        <p class="produk-empty" id="produk-empty" role="status" hidden>Belum ada rangkaian pada kategori ini. Silakan pilih kategori lain atau tanyakan pesanan khusus melalui WhatsApp.</p>

        <p class="center">
            <?php if ( $produk_page ) : ?>
                <a class="btn" href="<?php echo esc_url( get_permalink( $produk_page ) ); ?>">Lihat Semua Produk</a>
            <?php else : ?>
                <a class="btn" href="<?php echo esc_url( tn_wa_link( 'Halo Navara Florist, saya ingin memesan rangkaian bunga custom.' ) ); ?>" target="_blank" rel="noopener">Pesan Rangkaian Custom</a>
            <?php endif; ?>
        </p>
    </div>
</section>
