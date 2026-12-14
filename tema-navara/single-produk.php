<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>
<section class="section">
    <div class="container product-single">
        <div class="product-single-media">
            <?php
            if ( has_post_thumbnail() ) {
                the_post_thumbnail( 'large' );
            } else {
                echo '<div class="img-placeholder" role="img" aria-label="Foto belum tersedia"></div>';
            }
            ?>
        </div>
        <div class="product-single-info">
            <p class="post-meta"><?php echo wp_kses_post( get_the_term_list( get_the_ID(), 'kategori-produk', '', ', ' ) ); ?></p>
            <h1><?php the_title(); ?></h1>
            <p class="price price--lg"><?php echo esc_html( tn_harga_tampil() ); ?></p>
            <div class="entry-content"><?php the_content(); ?></div>
            <p>
                <a class="btn" href="<?php echo esc_url( tn_wa_link( 'Halo Navara Florist, saya ingin memesan ' . get_the_title() . '.' ) ); ?>" target="_blank" rel="noopener">Pesan via WhatsApp</a>
                <a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/produk/' ) ); ?>">Semua Produk</a>
            </p>
        </div>
    </div>
</section>
<?php endwhile; ?>

<?php get_footer(); ?>