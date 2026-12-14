<article <?php post_class( 'post-card' ); ?>>
    <?php if ( has_post_thumbnail() ) : ?>
        <a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
            <?php the_post_thumbnail( 'kartu' ); ?>
        </a>
    <?php endif; ?>
    <div class="post-card-body">
        <p class="post-meta">
            <?php the_category( ', ' ); ?> ·
            <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
        </p>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <p><?php echo esc_html( get_the_excerpt() ); ?></p>
    </div>
</article>