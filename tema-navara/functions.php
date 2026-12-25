<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// Nomor WhatsApp toko (ganti dengan nomor asli)
define( 'TN_WA_NUMBER', '6282337484353' );

function tn_wa_link( $pesan = 'Halo Navara Florist, saya ingin memesan bunga.' ) {
    return 'https://wa.me/' . TN_WA_NUMBER . '?text=' . rawurlencode( $pesan );
}

function tn_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', [ 'height' => 80, 'width' => 240, 'flex-width' => true ] );
    add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script' ] );
    register_nav_menus( [ 'utama' => 'Menu Utama', 'footer' => 'Menu Footer' ] );
}
add_action( 'after_setup_theme', 'tn_setup' );

function tn_assets() {
    wp_enqueue_style(
        'tn-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap',
        [],
        null
    );
    wp_enqueue_style( 'tn-style', get_stylesheet_uri(), [ 'tn-fonts' ], wp_get_theme()->get( 'Version' ) );
    wp_enqueue_script(
        'tn-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        wp_get_theme()->get( 'Version' ),
        [ 'strategy' => 'defer', 'in_footer' => true ]
    );
}
add_action( 'wp_enqueue_scripts', 'tn_assets' );

// Percepat pemuatan Google Fonts
function tn_resource_hints( $urls, $relation ) {
    if ( 'preconnect' === $relation ) {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = [ 'href' => 'https://fonts.gstatic.com', 'crossorigin' ];
    }
    return $urls;
}
add_filter( 'wp_resource_hints', 'tn_resource_hints', 10, 2 );




// Data toko (ganti dengan data asli)
// Nomor WhatsApp toko (format internasional, tanpa + dan spasi)
define( 'TN_WA_NUMBER', '6282337484353' );
define( 'TN_WA_TAMPIL', '0823-3748-4353' );
define( 'TN_JAM', 'Buka 24 jam, setiap hari' );
//akhir data toko



// Ukuran gambar kartu artikel
add_image_size( 'kartu', 640, 400, true );

// Ringkasan lebih pendek
add_filter( 'excerpt_length', function () { return 24; } );
add_filter( 'excerpt_more', function () { return '…'; } );


//inc/product.php
require_once get_template_directory() . '/inc/produk.php';


//inc/testimoni.php
require_once get_template_directory() . '/inc/testimoni.php';

function tn_footer_menu_fallback() {
    $tautan = [
        'Beranda'      => home_url( '/' ),
        'Produk'       => home_url( '/produk/' ),
        'Cara Pesan'   => home_url( '/cara-pesan/' ),
        'Tentang Kami' => home_url( '/tentang-kami/' ),
        'Testimoni'    => home_url( '/testimoni/' ),
        'Blog'         => home_url( '/blog/' ),
        'Kontak'       => home_url( '/kontak/' ),
    ];
    echo '<ul class="footer-list">';
    foreach ( $tautan as $nama => $url ) {
        echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $nama ) . '</a></li>';
    }
    echo '</ul>';
}


require_once get_template_directory() . '/inc/kategori-konten.php';


// Pengaman animasi scroll: kalau JS gagal, semua bagian ditampilkan
add_action( 'wp_head', function () {
    ?>
<script>
document.documentElement.classList.add('js');
setTimeout(function () {
    if (!document.documentElement.classList.contains('reveal-ready')) {
        document.documentElement.classList.add('reveal-off');
    }
}, 3000);
</script>
    <?php
}, 1 );