<?php
get_header();

$jenis = isset( $_GET['jenis'] ) ? sanitize_title( wp_unslash( $_GET['jenis'] ) ) : '';
$paged = max( 1, (int) get_query_var( 'paged' ) );

$args = [
    'post_type'      => 'produk',
    'posts_per_page' => 12,
    'paged'          => $paged,
];
if ( $jenis ) {
    $args['tax_query'] = [ [
        'taxonomy' => 'kategori-produk',
        'field'    => 'slug',
        'terms'    => $jenis,
    ] ];
}
$q    = new WP_Query( $args );
$cats = get_terms( [ 'taxonomy' => 'kategori-produk', 'hide_empty' => true ] );

$nama_kategori_aktif = '';
if ( $jenis && ! is_wp_error( $cats ) && $cats ) {
    foreach ( $cats as $c ) {
        if ( $c->slug === $jenis ) {
            $nama_kategori_aktif = $c->name;
            break;
        }
    }
}
?>

<section class="section">
    <div class="container">
        <header class="produk-header">
            <div class="section-intro">
                <h1><?php the_title(); ?></h1>
                <p>Pilih rangkaian yang sesuai dengan acara Anda. Warna bunga dan kartu ucapan dapat disesuaikan lewat WhatsApp.</p>
                <?php if ( $q->have_posts() ) : ?>
                    <p class="produk-count">
                        <?php
                        printf(
                            'Menampilkan %d rangkaian%s.',
                            (int) $q->found_posts,
                            $nama_kategori_aktif ? ' pada kategori ' . esc_html( $nama_kategori_aktif ) : ''
                        );
                        ?>
                    </p>
                <?php endif; ?>
            </div>

            <?php if ( ! is_wp_error( $cats ) && $cats ) : ?>
                <nav class="filter-bar" aria-label="Saring kategori produk">
                    <a class="filter-btn<?php echo $jenis ? '' : ' is-active'; ?>"
                       href="<?php echo esc_url( get_permalink() ); ?>"
                       <?php echo $jenis ? '' : 'aria-current="page"'; ?>>Semua</a>
                    <?php foreach ( $cats as $c ) : ?>
                        <?php $aktif = ( $jenis === $c->slug ); ?>
                        <a class="filter-btn<?php echo $aktif ? ' is-active' : ''; ?>"
                           href="<?php echo esc_url( add_query_arg( 'jenis', $c->slug, get_permalink() ) ); ?>"
                           <?php echo $aktif ? 'aria-current="page"' : ''; ?>>
                            <?php echo esc_html( $c->name ); ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
        </header>

        <?php if ( $q->have_posts() ) : ?>
            <?php
            $tampilkan_unggulan = ( 1 === $paged && $q->post_count >= 2 );
            if ( $tampilkan_unggulan ) :
                $q->the_post();
                $terms = get_the_terms( get_the_ID(), 'kategori-produk' );
                $label_kategori = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Pilihan katalog';
            ?>
                <article class="product-featured product-featured--catalog">
                    <a class="product-featured-media" href="<?php the_permalink(); ?>">
                        <?php
                        if ( has_post_thumbnail() ) {
                            the_post_thumbnail( 'large', [ 'fetchpriority' => 'high' ] );
                        } else {
                            echo '<div class="media-placeholder" role="img" aria-label="Foto ' . esc_attr( get_the_title() ) . ' belum diunggah"><span>[Foto produk belum diunggah]</span></div>';
                        }
                        ?>
                    </a>
                    <div>
                        <p class="product-tag"><?php echo esc_html( $label_kategori ); ?></p>
                        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <?php if ( has_excerpt() ) : ?>
                            <p class="product-desc"><?php echo esc_html( get_the_excerpt() ); ?></p>
                        <?php endif; ?>
                        <p class="price price--lg"><?php echo esc_html( tn_harga_tampil() ); ?></p>
                        <div class="btn-group">
                            <a class="btn" href="<?php echo esc_url( tn_wa_link( 'Halo Navara Florist, saya ingin memesan ' . get_the_title() . '.' ) ); ?>" target="_blank" rel="noopener">Pesan via WhatsApp</a>
                            <a class="btn btn--ghost" href="<?php the_permalink(); ?>">Lihat Detail</a>
                        </div>
                    </div>
                </article>
            <?php endif; ?>

            <?php if ( $q->current_post + 1 < $q->post_count ) : ?>
                <div class="grid grid-3">
                    <?php
                    while ( $q->have_posts() ) : $q->the_post();
                        get_template_part( 'template-parts/card', 'produk' );
                    endwhile;
                    ?>
                </div>
            <?php endif; ?>

            <?php
            wp_reset_postdata();

            $pagination = paginate_links( [
                'total'     => $q->max_num_pages,
                'current'   => $paged,
                'prev_text' => 'Sebelumnya',
                'next_text' => 'Berikutnya',
                'add_args'  => $jenis ? [ 'jenis' => $jenis ] : [],
            ] );
            if ( $pagination ) :
            ?>
                <nav class="navigation pagination" aria-label="Navigasi halaman katalog">
                    <?php echo wp_kses_post( $pagination ); ?>
                </nav>
            <?php endif; ?>

        <?php else : ?>
            <div class="produk-empty" role="status">
                <?php if ( $jenis ) : ?>
                    <p>Belum ada produk untuk kategori yang dipilih.</p>
                    <p><a class="btn btn--ghost" href="<?php echo esc_url( get_permalink() ); ?>">Tampilkan Semua Produk</a></p>
                <?php else : ?>
                    <p>Katalog produk belum diisi. Anda tetap dapat berkonsultasi dan memesan rangkaian sesuai kebutuhan melalui WhatsApp.</p>
                    <p><a class="btn" href="<?php echo esc_url( tn_wa_link( 'Halo Navara Florist, saya ingin menanyakan pilihan rangkaian bunga.' ) ); ?>" target="_blank" rel="noopener">Tanya via WhatsApp</a></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
