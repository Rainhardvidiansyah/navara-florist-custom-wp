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
?>

<section class="section">
    <div class="container">
        <header class="section-head">
            <h1>Produk</h1>
            <p>Pilih rangkaian favorit Anda, lalu pesan lewat WhatsApp.</p>
        </header>

        <?php if ( ! is_wp_error( $cats ) && $cats ) : ?>
            <nav class="filter" aria-label="Kategori produk">
                <a class="chip<?php echo $jenis ? '' : ' is-active'; ?>" href="<?php echo esc_url( get_permalink() ); ?>">Semua</a>
                <?php foreach ( $cats as $c ) : ?>
                    <a class="chip<?php echo ( $jenis === $c->slug ) ? ' is-active' : ''; ?>"
                       href="<?php echo esc_url( add_query_arg( 'jenis', $c->slug, get_permalink() ) ); ?>">
                        <?php echo esc_html( $c->name ); ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>

        <?php if ( $q->have_posts() ) : ?>
            <div class="grid grid-3">
                <?php
                while ( $q->have_posts() ) : $q->the_post();
                    get_template_part( 'template-parts/card', 'produk' );
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
            <?php
            echo '<div class="navigation pagination">';
            echo wp_kses_post( paginate_links( [
                'total'     => $q->max_num_pages,
                'current'   => $paged,
                'prev_text' => '‹',
                'next_text' => '›',
                'add_args'  => $jenis ? [ 'jenis' => $jenis ] : [],
            ] ) );
            echo '</div>';
            ?>
        <?php else : ?>
            <p class="center">Produk belum tersedia.</p>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>