<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#konten">Lewati ke konten</a>

<header class="site-header">
    <div class="container header-inner">

        <a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <?php
            if ( has_custom_logo() ) {
                echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full' );
            } else {
                bloginfo( 'name' );
            }
            ?>
        </a>

        <nav id="site-nav" class="main-nav" aria-label="Menu utama">
            <?php
            wp_nav_menu( [
                'theme_location' => 'utama',
                'container'      => false,
                'menu_class'     => 'nav-list',
                'fallback_cb'    => false,
            ] );
            ?>
        </nav>

        <div class="header-cta">
            <a class="btn" href="<?php echo esc_url( tn_wa_link() ); ?>" target="_blank" rel="noopener">Pesan via WhatsApp</a>
            <button type="button" class="nav-toggle" aria-controls="site-nav" aria-expanded="false">Menu</button>
        </div>

    </div>
</header>

<main id="konten">