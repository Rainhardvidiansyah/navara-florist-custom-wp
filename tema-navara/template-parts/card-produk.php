<article class="product">
    <a href="<?php the_permalink(); ?>">
        <?php
        if ( has_post_thumbnail() ) {
            the_post_thumbnail( 'produk' );
        } else {
            echo '<div class="img-placeholder" role="img" aria-label="Foto belum tersedia"></div>';
        }
        ?>
    </a>
    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
    <p class="price"><?php echo esc_html( tn_harga_tampil() ); ?></p>
    <a class="btn btn--ghost btn--sm" href="<?php echo esc_url( tn_wa_link( 'Halo Navara Florist, saya tertarik dengan ' . get_the_title() . '.' ) ); ?>" target="_blank" rel="noopener">Pesan</a>
</article>