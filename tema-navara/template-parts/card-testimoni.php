<?php
$ket   = get_post_meta( get_the_ID(), '_tn_testi_ket', true );
$thumb = get_post_thumbnail_id();
$alt   = $thumb ? get_post_meta( $thumb, '_wp_attachment_image_alt', true ) : '';
if ( ! $alt ) {
    $alt = 'Testimoni WhatsApp dari ' . get_the_title();
}
$ada_teks = '' !== trim( wp_strip_all_tags( get_the_content() ) );
?>
<article class="testi-card">
    <?php if ( $thumb ) : ?>
        <button type="button" class="testi-shot"
                data-full="<?php echo esc_url( get_the_post_thumbnail_url( null, 'full' ) ); ?>"
                aria-label="Lihat testimoni <?php echo esc_attr( get_the_title() ); ?> lebih besar">
            <?php the_post_thumbnail( 'large', [ 'alt' => $alt, 'loading' => 'lazy' ] ); ?>
            <span class="testi-more">Lihat selengkapnya</span>
        </button>
    <?php endif; ?>

    <div class="testi-body">
        <?php if ( $ada_teks ) : ?>
            <div class="testi-text"><?php the_content(); ?></div>
        <?php endif; ?>
        <p class="testi-name"><?php the_title(); ?></p>
        <?php if ( $ket ) : ?>
            <p class="testi-ket"><?php echo esc_html( $ket ); ?></p>
        <?php endif; ?>
    </div>
</article>