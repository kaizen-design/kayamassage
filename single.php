<?php
/**
 * single.php
 * Single blog post template.
 */

get_header();

$thumb = get_the_post_thumbnail_url( null, 'kaya-landscape' );
?>

<div class="page-hero">
    <div class="wrap">
        <h1><?php the_title(); ?></h1>
        <p class="sub"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></p>
    </div>
</div>
<hr class="divider">

<article class="single-post">
    <div class="wrap">
        <div class="single-post__grid">

            <div class="single-post__body">
                <?php if ( $thumb ) : ?>
                    <div class="single-post__hero-img">
                        <img src="<?php echo esc_url( $thumb ); ?>"
                             alt="<?php the_title_attribute(); ?>"
                             loading="eager">
                    </div>
                <?php endif; ?>

                <div class="single-post__content">
                    <?php
                    while ( have_posts() ) :
                        the_post();
                        the_content();
                    endwhile;
                    ?>
                </div>

                <div class="single-post__back">
                    <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'blog' ) ) ?: home_url( '/blog/' ) ); ?>"
                       class="btn-outline">
                        ← Back to Blog
                    </a>
                </div>
            </div>

            <aside class="single-post__sidebar">
                <div class="single-post__sidebar-block">
                    <h4>Book a Session</h4>
                    <p>Ready to experience the healing? Schedule your session today.</p>
                    <a href="<?php echo esc_url( kaya_appointments_url() ); ?>" class="btn">
                        Book Now
                    </a>
                </div>

                <?php
                // Recent posts
                $recent = get_posts( [
                    'posts_per_page' => 3,
                    'exclude'        => [ get_the_ID() ],
                ] );
                if ( $recent ) : ?>
                    <div class="single-post__sidebar-block">
                        <h4>Recent Posts</h4>
                        <ul class="single-post__recent">
                            <?php foreach ( $recent as $rp ) : ?>
                                <li>
                                    <a href="<?php echo esc_url( get_permalink( $rp ) ); ?>">
                                        <?php echo esc_html( get_the_title( $rp ) ); ?>
                                    </a>
                                    <span><?php echo esc_html( get_the_date( 'F Y', $rp ) ); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </aside>

        </div>
    </div>
</article>

<?php get_footer(); ?>
