</main>

<?php
// Logo versi terang untuk latar hijau (opsional): assets/img/logo-footer.webp atau .png
$logo_terang = '';
foreach ( [ 'webp', 'png' ] as $ext ) {
    if ( file_exists( get_template_directory() . '/assets/img/logo-footer.' . $ext ) ) {
        $logo_terang = get_template_directory_uri() . '/assets/img/logo-footer.' . $ext;
        break;
    }
}

$kategori_footer = tn_kategori_berurutan();
$privasi         = get_privacy_policy_url();
?>
<footer class="site-footer">
    <div class="container footer-grid">

        <div class="footer-col footer-brand">
            <a class="footer-logo<?php echo $logo_terang ? ' footer-logo--terang' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php
                if ( $logo_terang ) {
                    echo '<img src="' . esc_url( $logo_terang ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" height="44">';
                } elseif ( has_custom_logo() ) {
                    echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, [
                        'alt'   => get_bloginfo( 'name' ),
                        'class' => 'footer-logo-img',
                    ] );
                } else {
                    echo '<span class="footer-logo-text">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
                }
                ?>
            </a>
            <p>Bunga papan dan rangkaian untuk setiap momen penting, dipesan dengan mudah lewat WhatsApp.</p>
        </div>

        <nav class="footer-col" aria-label="Menu footer">
            <p class="footer-title">Navigasi</p>
            <?php
            wp_nav_menu( [
                'theme_location' => 'footer',
                'container'      => false,
                'menu_class'     => 'footer-list',
                'depth'          => 1,
                'fallback_cb'    => 'tn_footer_menu_fallback',
            ] );
            ?>
        </nav>

        <?php if ( $kategori_footer ) : ?>
        <nav class="footer-col" aria-label="Kategori produk">
            <p class="footer-title">Produk</p>
            <ul class="footer-list">
                <?php foreach ( $kategori_footer as $c ) :
                    if ( (int) $c->count < 1 ) {
                        continue;
                    }
                    $url = get_term_link( $c );
                    if ( is_wp_error( $url ) ) {
                        continue;
                    }
                    ?>
                    <li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $c->name ); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
        <?php endif; ?>

        <div class="footer-col footer-kontak">
    <p class="footer-title">Hubungi kami</p>
    <p class="footer-area">Melayani pesanan ke seluruh Indonesia.</p>

    <a class="footer-wa" href="<?php echo esc_url( tn_wa_link() ); ?>" target="_blank" rel="noopener">Chat via WhatsApp</a>

    <p class="footer-phone"><a href="tel:+<?php echo esc_attr( TN_WA_NUMBER ); ?>"><?php echo esc_html( TN_WA_TAMPIL ); ?></a></p>
    <p class="footer-jam"><span class="dot" aria-hidden="true"></span><?php echo esc_html( TN_JAM ); ?></p>
</div>

    </div>

    <div class="footer-bottom">
    <div class="container footer-bottom-inner">
        <p class="footer-copy">
            &copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. Hak cipta dilindungi.
            <?php if ( $privasi ) : ?>
                <span aria-hidden="true">·</span>
                <a href="<?php echo esc_url( $privasi ); ?>">Kebijakan Privasi</a>
            <?php endif; ?>
        </p>
        <p class="footer-credit">
        Made by <a href="https://virtuedigitalagency.com/" target="_blank" rel="noopener noreferrer">Virtue Digital Agency</a>
        </p>
    </div>
</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>