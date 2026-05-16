<?php
/**
 * Template Name: Blog
 *
 * ACF Page Fields:
 *   page_hero_title    (text)
 *   page_hero_subtitle (text)
 *
 * Uses standard WP posts (post_type = post).
 * Each post uses standard featured image + excerpt.
 */

get_header();

$hero_title    = get_field( 'page_hero_title' )    ?: 'Blog';
$hero_subtitle = get_field( 'page_hero_subtitle' ) ?: 'Wellness, healing & mindful living';
?>

<div class="page-hero">
    <div class="wrap">
        <h1><?php echo esc_html( $hero_title ); ?></h1>
        <?php if ( $hero_subtitle ) : ?>
            <p class="sub"><?php echo esc_html( $hero_subtitle ); ?></p>
        <?php endif; ?>
    </div>
</div>
<hr class="divider">

<section class="blog-page">
    <div class="wrap">
        <div class="blog-grid">
            <?php
            $blog_query = new WP_Query( [
                'post_type'      => 'post',
                'posts_per_page' => 9,
                'paged'          => get_query_var( 'paged', 1 ),
            ] );

            if ( $blog_query->have_posts() ) :
                while ( $blog_query->have_posts() ) :
                    $blog_query->the_post();
                    $thumb = get_the_post_thumbnail_url( null, 'kaya-landscape' );
            ?>
                <article class="blog-card reveal">
                    <?php if ( $thumb ) : ?>
                        <div class="blog-card__img">
                            <a href="<?php the_permalink(); ?>">
                                <img src="<?php echo esc_url( $thumb ); ?>"
                                     alt="<?php the_title_attribute(); ?>"
                                     loading="lazy">
                            </a>
                        </div>
                    <?php endif; ?>
                    <div class="blog-card__body">
                        <span class="blog-card__date">
                            <?php echo esc_html( get_the_date( 'F Y' ) ); ?>
                        </span>
                        <h3>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h3>
                        <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p>
                        <a href="<?php the_permalink(); ?>" class="blog-card__link">Read More →</a>
                    </div>
                </article>
            <?php
                endwhile;
                wp_reset_postdata();
            else : ?>
                <p>No posts found.</p>
            <?php endif; ?>
        </div>

        <?php
        // Pagination
        echo paginate_links( [
            'total'   => $blog_query->max_num_pages,
            'current' => get_query_var( 'paged', 1 ),
        ] );
        ?>
    </div>
</section>

<?php get_footer(); ?>
