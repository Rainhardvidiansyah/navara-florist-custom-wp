<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// Foto + artikel pendek per kategori produk (tampil di bawah daftar produk)

add_action( 'admin_enqueue_scripts', function ( $hook ) {
    if ( 'term.php' !== $hook ) {
        return;
    }
    $tax = isset( $_GET['taxonomy'] ) ? sanitize_key( wp_unslash( $_GET['taxonomy'] ) ) : '';
    if ( 'kategori-produk' === $tax ) {
        wp_enqueue_media();
    }
} );

function tn_kat_konten_form( $term ) {
    $foto_id = (int) get_term_meta( $term->term_id, '_tn_foto', true );
    $artikel = get_term_meta( $term->term_id, '_tn_artikel', true );
    wp_nonce_field( 'tn_kat_konten', 'tn_kat_nonce' );
    ?>
    <tr class="form-field">
        <th scope="row"><label for="tn-foto-pilih">Foto artikel</label></th>
        <td>
            <div id="tn-foto-preview"><?php echo $foto_id ? wp_get_attachment_image( $foto_id, 'medium' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput -- HTML gambar dari WordPress ?></div>
            <input type="hidden" id="tn_foto" name="tn_foto" value="<?php echo esc_attr( $foto_id ? $foto_id : '' ); ?>">
            <button type="button" class="button" id="tn-foto-pilih">Pilih foto</button>
            <button type="button" class="button" id="tn-foto-hapus">Hapus foto</button>
            <p class="description">Isi Alternative Text foto di Media Library supaya terbaca Google.</p>
        </td>
    </tr>
    <tr class="form-field">
        <th scope="row"><label for="tn_artikel">Artikel kategori</label></th>
        <td>
            <?php
            wp_editor( $artikel, 'tn_artikel', [
                'textarea_name' => 'tn_artikel',
                'media_buttons' => false,
                'textarea_rows' => 16,
            ] );
            ?>
            <p class="description">Tampil di bawah daftar produk. Pakai Heading 2 untuk judul bagian.</p>
        </td>
    </tr>
    <script>
    jQuery(function ($) {
        var frame;
        $('#tn-foto-pilih').on('click', function (e) {
            e.preventDefault();
            if (!frame) {
                frame = wp.media({ title: 'Pilih foto', button: { text: 'Pakai foto ini' }, library: { type: 'image' }, multiple: false });
                frame.on('select', function () {
                    var f = frame.state().get('selection').first().toJSON();
                    var src = (f.sizes && f.sizes.medium) ? f.sizes.medium.url : f.url;
                    $('#tn_foto').val(f.id);
                    $('#tn-foto-preview').html('<img src="' + src + '" alt="" style="max-width:240px;height:auto;display:block;margin-bottom:8px">');
                });
            }
            frame.open();
        });
        $('#tn-foto-hapus').on('click', function (e) {
            e.preventDefault();
            $('#tn_foto').val('');
            $('#tn-foto-preview').empty();
        });
    });
    </script>
    <?php
}
add_action( 'kategori-produk_edit_form_fields', 'tn_kat_konten_form' );

function tn_kat_konten_save( $term_id ) {
    if ( ! isset( $_POST['tn_kat_nonce'] ) ||
         ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tn_kat_nonce'] ) ), 'tn_kat_konten' ) ) {
        return;
    }
    if ( ! current_user_can( 'edit_term', $term_id ) ) {
        return;
    }

    $foto = isset( $_POST['tn_foto'] ) ? absint( $_POST['tn_foto'] ) : 0;
    if ( $foto ) {
        update_term_meta( $term_id, '_tn_foto', $foto );
    } else {
        delete_term_meta( $term_id, '_tn_foto' );
    }

    $artikel = isset( $_POST['tn_artikel'] ) ? wp_kses_post( wp_unslash( $_POST['tn_artikel'] ) ) : '';
    if ( '' !== trim( wp_strip_all_tags( $artikel ) ) ) {
        update_term_meta( $term_id, '_tn_artikel', $artikel );
    } else {
        delete_term_meta( $term_id, '_tn_artikel' );
    }
}
add_action( 'edited_kategori-produk', 'tn_kat_konten_save' );