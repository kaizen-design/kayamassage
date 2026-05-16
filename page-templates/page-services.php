<?php
/**
 * Template Name: Services
 *
 * ACF Page Fields:
 *   page_hero_title     (text)       — e.g. "Services"
 *   page_hero_subtitle  (text)       — e.g. "Revitalize Your Body Today"
 *   services_list       (repeater)
 *     → service_title       (text)
 *     → service_description (wysiwyg)
 *     → service_anchor      (text)   — used as id="..." for deep-linking
 *
 * Falls back to kaya_service CPT if repeater is empty.
 */

get_header();

$appointments_url = kaya_appointments_url();
$hero_title       = get_field( 'page_hero_title' )    ?: 'Services';
$hero_subtitle    = get_field( 'page_hero_subtitle' ) ?: 'Revitalize Your Body Today';
$services_list    = get_field( 'services_list' );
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

<section class="services-page">
    <div class="wrap">

        <?php if ( $services_list ) :
            foreach ( $services_list as $i => $svc ) :
                $anchor = $svc['service_anchor'] ?: sanitize_title( $svc['service_title'] );
        ?>
            <div class="service-block reveal" id="<?php echo esc_attr( $anchor ); ?>">
                <div>
                    <h2><?php echo esc_html( $svc['service_title'] ); ?></h2>
                    <?php echo wp_kses_post( $svc['service_description'] ); ?>
                </div>
                <div class="service-block__cta">
                    <a href="<?php echo esc_url( $appointments_url ); ?>" class="btn btn-sm">
                        Book now
                    </a>
                </div>
            </div>
        <?php endforeach;

        else :
            // Fallback: render from CPT
            $posts = get_posts( [
                'post_type'      => 'kaya_service',
                'posts_per_page' => -1,
                'orderby'        => 'menu_order',
                'order'          => 'ASC',
            ] );
            foreach ( $posts as $post ) :
                setup_postdata( $post );
        ?>
            <div class="service-block reveal" id="<?php echo esc_attr( sanitize_title( get_the_title() ) ); ?>">
                <div>
                    <h2><?php the_title(); ?></h2>
                    <?php the_content(); ?>
                </div>
                <div class="service-block__cta">
                    <a href="<?php echo esc_url( $appointments_url ); ?>" class="btn btn-sm">
                        Book now
                    </a>
                </div>
            </div>
        <?php endforeach;
            wp_reset_postdata();
        endif; ?>

    </div>
</section>

<?php get_footer(); ?>
