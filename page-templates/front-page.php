<?php
/**
 * Template Name: Home
 * The front page template.
 *
 * ACF Page Fields:
 *   hero_image          (image)
 *   hero_heading        (text)
 *   therapies_heading   (text)
 *   therapies           (repeater)
 *     → therapy_image   (image)
 *     → therapy_title   (text)
 *     → therapy_link    (page_link)
 *     → therapy_text    (textarea)
 *   schedule_heading    (text)
 *   schedule_note_1     (text)
 *   schedule_note_2     (text)
 *   philosophy_image    (image)
 *   philosophy_heading  (text)
 *   philosophy_body     (wysiwyg)
 *   philosophy_quote    (textarea)
 *   philosophy_cite     (text)
 *   social_heading      (text)
 *   social_photo_1      (image)
 *   social_photo_2      (image)
 *   contact_heading     (text)
 *   contact_intro       (textarea)
 */

get_header();

$appointments_url = kaya_appointments_url();

// ── Hero ────────────────────────────────────────────────────
$hero_image   = get_field( 'hero_image' );
$hero_heading = get_field( 'hero_heading' ) ?: 'Every Touch Has a Purpose.<br>Every Session Has a Goal.';
?>

<section class="hero">
    <div class="hero__img-wrap">
        <?php if ( $hero_image ) : ?>
            <img src="<?php echo esc_url( $hero_image['url'] ); ?>"
                 alt="<?php echo esc_attr( $hero_image['alt'] ?: get_bloginfo( 'name' ) ); ?>"
                 loading="eager">
        <?php else : ?>
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/hero.jpg"
                 alt="<?php bloginfo( 'name' ); ?>" loading="eager">
        <?php endif; ?>
        <div class="hero__overlay"></div>
        <div class="hero__text">
            <h1><?php echo wp_kses_post( $hero_heading ); ?></h1>
        </div>
    </div>
</section>

<?php
// ── Therapies ────────────────────────────────────────────────
$therapies_heading = get_field( 'therapies_heading' ) ?: 'Therapies Offered';
$therapies         = get_field( 'therapies' );

// Fallback: pull from kaya_service CPT if repeater is empty
if ( ! $therapies ) {
    $service_posts = get_posts( [
        'post_type'      => 'kaya_service',
        'posts_per_page' => -1,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ] );
}
?>

<section class="therapies">
    <h2 class="therapies__heading"><?php echo esc_html( $therapies_heading ); ?></h2>
    <div class="therapies__grid">

        <?php if ( $therapies ) :
            foreach ( $therapies as $therapy ) :
                $img   = $therapy['therapy_image'];
                $title = $therapy['therapy_title'];
                $link  = $therapy['therapy_link'] ?: get_permalink( get_page_by_path( 'services' ) );
                $text  = $therapy['therapy_text'];
        ?>
            <article class="therapy-card reveal">
                <div class="therapy-card__img">
                    <?php if ( $img ) : ?>
                        <img src="<?php echo esc_url( $img['sizes']['kaya-square'] ?? $img['url'] ); ?>"
                             alt="<?php echo esc_attr( $img['alt'] ?: $title ); ?>"
                             loading="lazy">
                    <?php endif; ?>
                </div>
                <div class="therapy-card__body">
                    <h4>
                        <?php if ( $link ) : ?>
                            <a href="<?php echo esc_url( $link ); ?>" class="linked">
                                <?php echo esc_html( $title ); ?>
                            </a>
                        <?php else : ?>
                            <?php echo esc_html( $title ); ?>
                        <?php endif; ?>
                    </h4>
                    <p><?php echo esc_html( $text ); ?></p>
                </div>
            </article>
        <?php endforeach;

        elseif ( ! empty( $service_posts ) ) :
            foreach ( $service_posts as $post ) :
                setup_postdata( $post );
                $thumb = get_the_post_thumbnail_url( $post, 'kaya-square' );
                $desc  = get_field( 'service_short_description', $post->ID )
                         ?: wp_trim_words( get_the_excerpt( $post ), 35 );
        ?>
            <article class="therapy-card reveal">
                <div class="therapy-card__img">
                    <?php if ( $thumb ) : ?>
                        <img src="<?php echo esc_url( $thumb ); ?>"
                             alt="<?php echo esc_attr( get_the_title( $post ) ); ?>"
                             loading="lazy">
                    <?php endif; ?>
                </div>
                <div class="therapy-card__body">
                    <h4>
                        <a href="<?php echo esc_url( get_permalink( $post ) ); ?>" class="linked">
                            <?php echo esc_html( get_the_title( $post ) ); ?>
                        </a>
                    </h4>
                    <p><?php echo esc_html( $desc ); ?></p>
                </div>
            </article>
        <?php endforeach;
            wp_reset_postdata();
        endif; ?>

    </div>
</section>

<?php
// ── Schedule ─────────────────────────────────────────────────
$schedule_heading = get_field( 'schedule_heading' ) ?: 'Schedule your treatment.';
$schedule_note_1  = get_field( 'schedule_note_1' )  ?: 'Mobile massage available — additional $40 travel fee.';
$schedule_note_2  = get_field( 'schedule_note_2' )  ?: 'Massage packages: 5 sessions or more — 20% off.';
?>

<section class="schedule">
    <div class="schedule__grid">
        <div class="schedule__left">
            <h2><?php echo esc_html( $schedule_heading ); ?></h2>
            <?php if ( $schedule_note_1 ) : ?>
                <p><?php echo esc_html( $schedule_note_1 ); ?></p>
            <?php endif; ?>
            <?php if ( $schedule_note_2 ) : ?>
                <p><?php echo esc_html( $schedule_note_2 ); ?></p>
            <?php endif; ?>
        </div>
        <div class="schedule__right">
            <?php kaya_booking_widget(); ?>
        </div>
    </div>
</section>

<?php
// ── Philosophy ───────────────────────────────────────────────
$phil_image   = get_field( 'philosophy_image' );
$phil_heading = get_field( 'philosophy_heading' ) ?: 'Kaya Philosophy';
$phil_body    = get_field( 'philosophy_body' );
$phil_quote   = get_field( 'philosophy_quote' )
                ?: '"I believe the body holds deep wisdom — and through intentional touch, we can awaken healing, restore balance, and reconnect with our true self."';
$phil_cite    = get_field( 'philosophy_cite' ) ?: '— Alex Kharchenko';
$about_url    = get_permalink( get_page_by_path( 'about' ) ) ?: home_url( '/about/' );
?>

<section class="philosophy">
    <div class="philosophy__grid">
        <div class="philosophy__photo">
            <?php if ( $phil_image ) : ?>
                <img src="<?php echo esc_url( $phil_image['url'] ); ?>"
                     alt="<?php echo esc_attr( $phil_image['alt'] ); ?>"
                     loading="lazy">
            <?php else : ?>
                <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/philosophy.jpg"
                     alt="<?php echo esc_html( $phil_cite ); ?>" loading="lazy">
            <?php endif; ?>
        </div>
        <div class="philosophy__text">
            <h2><?php echo esc_html( $phil_heading ); ?></h2>
            <?php if ( $phil_body ) : ?>
                <?php echo wp_kses_post( $phil_body ); ?>
            <?php endif; ?>
            <p class="philosophy__quote"><?php echo esc_html( $phil_quote ); ?></p>
            <span class="philosophy__cite"><?php echo esc_html( $phil_cite ); ?></span>
            <a href="<?php echo esc_url( $about_url ); ?>" class="btn">Learn More About Us</a>
        </div>
    </div>
</section>

<?php
// ── Social ───────────────────────────────────────────────────
$social_heading  = get_field( 'social_heading' )   ?: 'Follow us on social';
$social_photo_1  = get_field( 'social_photo_1' );
$social_photo_2  = get_field( 'social_photo_2' );
$instagram_url   = get_kaya_option( 'instagram_url', '#' );
?>

<section class="social">
    <h2 class="social__heading"><?php echo esc_html( $social_heading ); ?></h2>
    <div class="social__row">
        <div class="social__photo">
            <?php if ( $social_photo_1 ) : ?>
                <img src="<?php echo esc_url( $social_photo_1['sizes']['kaya-square'] ?? $social_photo_1['url'] ); ?>"
                     alt="<?php echo esc_attr( $social_photo_1['alt'] ?: 'Instagram' ); ?>"
                     loading="lazy">
            <?php endif; ?>
        </div>
        <div class="social__cta">
            <a href="<?php echo esc_url( $instagram_url ); ?>"
               target="_blank" rel="noopener noreferrer" class="btn">
                Follow on Instagram
            </a>
        </div>
        <div class="social__photo">
            <?php if ( $social_photo_2 ) : ?>
                <img src="<?php echo esc_url( $social_photo_2['sizes']['kaya-square'] ?? $social_photo_2['url'] ); ?>"
                     alt="<?php echo esc_attr( $social_photo_2['alt'] ?: 'Instagram' ); ?>"
                     loading="lazy">
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
// ── Contact ──────────────────────────────────────────────────
$contact_heading = get_field( 'contact_heading' ) ?: 'Contact Us';
$contact_intro   = get_field( 'contact_intro' )
                   ?: 'To schedule your session please complete the form with your information, and you will be contacted shortly to confirm your appointment.';
?>

<section class="contact">
    <div class="contact__grid">
        <div class="contact__left">
            <h2><?php echo esc_html( $contact_heading ); ?></h2>
            <p><?php echo esc_html( $contact_intro ); ?></p>
        </div>
        <div class="contact__right">
            <?php get_template_part( 'partials/contact-form' ); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
