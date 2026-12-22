<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_image_size( 'produk', 600, 750, true );

function tn_register_produk() {
    register_post_type( 'produk', [
        'labels' => [
            'name'          => 'Produk',
            'singular_name' => 'Produk',
            'add_new'       => 'Tambah Produk',
            'add_new_item'  => 'Tambah Produk Baru',
            'edit_item'     => 'Edit Produk',
            'all_items'     => 'Semua Produk',
            'menu_name'     => 'Produk',
        ],
        'public'        => true,
        'has_archive'   => false,
        'rewrite'       => [ 'slug' => 'produk', 'with_front' => false ],
        'menu_icon'     => 'dashicons-heart',
        'menu_position' => 5,
        'supports'      => [ 'title', 'editor', 'thumbnail', 'excerpt' ],
        'show_in_rest'  => true,
    ] );

    register_taxonomy( 'kategori-produk', 'produk', [
        'labels' => [
            'name'          => 'Kategori Produk',
            'singular_name' => 'Kategori Produk',
        ],
        'hierarchical'      => true,
        'public'            => true,
        'rewrite'           => [ 'slug' => 'kategori', 'with_front' => false ],
        'show_admin_column' => true,
        'show_in_rest'      => true,
    ] );
}
add_action( 'init', 'tn_register_produk' );

// Kotak isian harga di editor produk
function tn_produk_metabox() {
    add_meta_box( 'tn_harga', 'Harga', 'tn_harga_render', 'produk', 'side' );
}
add_action( 'add_meta_boxes', 'tn_produk_metabox' );

function tn_harga_render( $post ) {
    wp_nonce_field( 'tn_harga_save', 'tn_harga_nonce' );
    $harga = get_post_meta( $post->ID, '_tn_harga', true );
    echo '<p><label for="tn_harga">Harga mulai dari (Rp, angka saja)</label></p>';
    echo '<input type="number" min="0" step="1000" id="tn_harga" name="tn_harga" value="' . esc_attr( $harga ) . '" style="width:100%">';
}

function tn_harga_save( $post_id ) {
    if ( ! isset( $_POST['tn_harga_nonce'] ) ||
         ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tn_harga_nonce'] ) ), 'tn_harga_save' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $harga = isset( $_POST['tn_harga'] ) ? absint( $_POST['tn_harga'] ) : 0;
    if ( $harga ) {
        update_post_meta( $post_id, '_tn_harga', $harga );
    } else {
        delete_post_meta( $post_id, '_tn_harga' );
    }
}
add_action( 'save_post_produk', 'tn_harga_save' );

// Teks harga untuk ditampilkan
function tn_harga_tampil( $post_id = null ) {
    $harga = get_post_meta( $post_id ? $post_id : get_the_ID(), '_tn_harga', true );
    return $harga ? 'Mulai Rp ' . number_format( (int) $harga, 0, ',', '.' ) : 'Tanya harga via WhatsApp';
}

// Urutan kategori sesuai arahan klien (bunga papan paling depan)
function tn_kategori_berurutan() {
    $urutan = [ 'bunga-papan', 'bunga-meja', 'standing-flower', 'bloom-box', 'papan-akrilik', 'bouquet' ];

    $cats = get_terms( [ 'taxonomy' => 'kategori-produk', 'hide_empty' => false ] );
    if ( is_wp_error( $cats ) ) {
        return [];
    }

    usort( $cats, function ( $a, $b ) use ( $urutan ) {
        $pa = array_search( $a->slug, $urutan, true );
        $pb = array_search( $b->slug, $urutan, true );
        $pa = ( false === $pa ) ? 99 : $pa;
        $pb = ( false === $pb ) ? 99 : $pb;
        return $pa <=> $pb;
    } );

    return $cats;
}

// Gambar kategori: 1) file di assets/img, 2) foto produk terbaru, 3) placeholder
function tn_gambar_kategori( $term_id, $alt = '' ) {
    $term = get_term( $term_id, 'kategori-produk' );

    // 1) Foto pilihan di assets/img
    if ( $term && ! is_wp_error( $term ) ) {
        foreach ( [ 'webp', 'jpg', 'jpeg', 'png' ] as $ext ) {
            $nama = 'kategori-' . $term->slug . '.' . $ext;
            if ( file_exists( get_template_directory() . '/assets/img/' . $nama ) ) {
                return '<img src="' . esc_url( get_template_directory_uri() . '/assets/img/' . $nama ) . '" alt="' . esc_attr( $alt ) . '" width="800" height="800" loading="lazy">';
            }
        }
    }

    // 2) Cadangan: foto produk terbaru di kategori itu
    $q = new WP_Query( [
        'post_type'      => 'produk',
        'posts_per_page' => 1,
        'no_found_rows'  => true,
        'meta_query'     => [ [ 'key' => '_thumbnail_id', 'compare' => 'EXISTS' ] ],
        'tax_query'      => [ [
            'taxonomy' => 'kategori-produk',
            'field'    => 'term_id',
            'terms'    => $term_id,
        ] ],
    ] );

    $html = '';
    if ( $q->have_posts() ) {
        $q->the_post();
        $html = get_the_post_thumbnail( get_the_ID(), 'produk', [
            'alt'     => $alt,
            'loading' => 'lazy',
        ] );
    }
    wp_reset_postdata();

    return $html; // kosong = home-kategori.php memakai placeholder
}


// Halaman kategori: 12 produk per halaman
add_action( 'pre_get_posts', function ( $q ) {
    if ( ! is_admin() && $q->is_main_query() && $q->is_tax( 'kategori-produk' ) ) {
        $q->set( 'posts_per_page', 12 );
    }
} );

// Kategori kosong jangan diindeks Google (konten tipis)
add_filter( 'wp_robots', function ( $robots ) {
    global $wp_query;
    if ( is_tax( 'kategori-produk' ) && 0 === (int) $wp_query->found_posts ) {
        $robots['noindex'] = true;
    }
    return $robots;
} );

// Dropdown: kategori otomatis jadi submenu "Produk" di Menu Utama
add_filter( 'wp_nav_menu_objects', function ( $items, $args ) {
    if ( empty( $args->theme_location ) || 'utama' !== $args->theme_location ) {
        return $items;
    }

    $induk = null;
    foreach ( $items as $item ) {
        if ( 'page' === $item->object && 'produk' === get_post_field( 'post_name', $item->object_id ) ) {
            $induk = $item;
            break;
        }
    }
    if ( ! $induk ) {
        return $items;
    }

    $anak = 0;
    foreach ( tn_kategori_berurutan() as $i => $c ) {
        if ( (int) $c->count < 1 ) {
            continue; // lewati kategori yang belum punya produk
        }
        $url = get_term_link( $c );
        if ( is_wp_error( $url ) ) {
            continue;
        }

        $child                    = new stdClass();
        $child->ID                = 900000 + (int) $c->term_id;
        $child->db_id             = $child->ID;
        $child->menu_item_parent  = $induk->ID;
        $child->menu_order        = 1000 + $i;
        $child->title             = $c->name;
        $child->url               = $url;
        $child->type              = 'taxonomy';
        $child->object            = 'kategori-produk';
        $child->object_id         = $c->term_id;
        $child->target            = '';
        $child->attr_title        = '';
        $child->description       = '';
        $child->xfn               = '';
        $child->classes           = [ 'menu-item', 'menu-item-type-taxonomy' ];
        $child->current           = is_tax( 'kategori-produk', $c->term_id );
        $child->current_item_parent   = false;
        $child->current_item_ancestor = false;
        $items[] = $child;
        $anak++;
    }

    if ( $anak ) {
        $induk->classes[] = 'menu-item-has-children';
    }
    return $items;
}, 10, 2 );