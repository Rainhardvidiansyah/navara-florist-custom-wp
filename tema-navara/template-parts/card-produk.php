<?php
$terms = get_the_terms( get_the_ID(), 'kategori-produk' );
$kategori = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
?>
<article <?php post_class( 'product' ); ?>>
    <a class="product-media" href="<?php the_permalink(); ?>">
        <?php
        if ( has_post_thumbnail() ) {
            the_post_thumbnail( 'produk', [ 'loading' => 'lazy' ] );
        } else {
            echo '<div class="media-placeholder" role="img" aria-label="Foto ' . esc_attr( get_the_title() ) . ' belum tersedia"><span>[Foto produk belum diunggah]</span></div>';
        }
        ?>
    </a>
    <?php if ( $kategori ) : ?>
        <p class="product-cat"><?php echo esc_html( $kategori ); ?></p>
    <?php endif; ?>
    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
    <p class="price"><?php echo esc_html( tn_harga_tampil() ); ?></p>
    <div class="product-actions">
        <a class="btn btn--ghost btn--sm" href="<?php echo esc_url( tn_wa_link( 'Halo Navara Florist, saya tertarik dengan ' . get_the_title() . '.' ) ); ?>" target="_blank" rel="noopener">Pesan via WhatsApp</a>
        <a class="product-detail-link" href="<?php the_permalink(); ?>">Detail</a>
    </div>
</article>
