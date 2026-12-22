<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function tn_register_testimoni() {
    register_post_type( 'testimoni', [
        'labels' => [
            'name'          => 'Testimoni',
            'singular_name' => 'Testimoni',
            'add_new'       => 'Tambah Testimoni',
            'add_new_item'  => 'Tambah Testimoni Baru',
            'edit_item'     => 'Edit Testimoni',
            'all_items'     => 'Semua Testimoni',
            'menu_name'     => 'Testimoni',
        ],
        'public'        => false,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'show_in_rest'  => true,
        'menu_icon'     => 'dashicons-format-quote',
        'menu_position' => 6,
        'supports'      => [ 'title', 'editor', 'thumbnail', 'page-attributes' ],
    ] );
}
add_action( 'init', 'tn_register_testimoni' );

function tn_testi_metabox() {
    add_meta_box( 'tn_testi_ket', 'Keterangan', 'tn_testi_ket_render', 'testimoni', 'side' );
}
add_action( 'add_meta_boxes', 'tn_testi_metabox' );

function tn_testi_ket_render( $post ) {
    wp_nonce_field( 'tn_testi_save', 'tn_testi_nonce' );
    $ket = get_post_meta( $post->ID, '_tn_testi_ket', true );
    echo '<p><label for="tn_testi_ket">Contoh: PT Maju Jaya · Bunga Papan</label></p>';
    echo '<input type="text" id="tn_testi_ket" name="tn_testi_ket" value="' . esc_attr( $ket ) . '" style="width:100%">';
}

function tn_testi_save( $post_id ) {
    if ( ! isset( $_POST['tn_testi_nonce'] ) ||
         ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tn_testi_nonce'] ) ), 'tn_testi_save' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $ket = isset( $_POST['tn_testi_ket'] ) ? sanitize_text_field( wp_unslash( $_POST['tn_testi_ket'] ) ) : '';
    if ( $ket ) {
        update_post_meta( $post_id, '_tn_testi_ket', $ket );
    } else {
        delete_post_meta( $post_id, '_tn_testi_ket' );
    }
}
add_action( 'save_post_testimoni', 'tn_testi_save' );