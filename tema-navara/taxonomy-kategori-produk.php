<?php
get_header();
$term  = get_queried_object();
$semua = tn_kategori_berurutan();
?>

<section class="section">
    <div class="container">

        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a> ›
            <a href="<?php echo esc_url( home_url( '/produk/' ) ); ?>">Produk</a> ›
            <span><?php echo esc_html( $term->name ); ?></span>
        </nav>

        <header class="section-head">
            <h1><?php echo esc_html( $term->name ); ?></h1>
            <?php if ( $term->description ) : ?>
                <div class="kategori-intro"><?php echo wp_kses_post( wpautop( $term->description ) ); ?></div>
            <?php endif; ?>
        </header>

        <nav class="filter" aria-label="Kategori produk">
            <?php foreach ( $semua as $c ) :
                if ( (int) $c->count < 1 && (int) $c->term_id !== (int) $term->term_id ) {
                    continue;
                }
                $url = get_term_link( $c );
                if ( is_wp_error( $url ) ) {
                    continue;
                }
                ?>
                <a class="chip<?php echo ( (int) $c->term_id === (int) $term->term_id ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( $url ); ?>">
                    <?php echo esc_html( $c->name ); ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <?php if ( have_posts() ) : ?>
            <div class="grid grid-4">
                <?php
                while ( have_posts() ) : the_post();
                    get_template_part( 'template-parts/card', 'produk' );
                endwhile;
                ?>
            </div>
            <?php the_posts_pagination( [ 'prev_text' => '‹ Sebelumnya', 'next_text' => 'Berikutnya ›' ] ); ?>
        <?php else : ?>
            <p class="center">Produk di kategori ini belum tersedia. Hubungi kami lewat WhatsApp untuk pilihan terbaru.</p>
        <?php endif; ?>

        <aside class="article-cta">
            <h2>Tidak menemukan yang Anda cari?</h2>
            <p>Kami bisa merangkai desain khusus sesuai kebutuhan Anda.</p>
            <a class="btn" href="<?php echo esc_url( tn_wa_link( 'Halo Navara Florist, saya ingin bertanya tentang ' . $term->name . '.' ) ); ?>" target="_blank" rel="noopener">Konsultasi via WhatsApp</a>
        </aside>

    </div>
</section>

<?php get_footer(); ?>