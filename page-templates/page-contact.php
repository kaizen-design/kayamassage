<?php
/**
 * Template Name: Contact
 *
 * ACF Page Fields:
 *   page_hero_title     (text)
 *   page_hero_subtitle  (text)
 *   contact_intro       (textarea)
 *   contact_photo       (image)
 */

get_header();

$hero_title    = get_field( 'page_hero_title' )    ?: 'Contact Us';
$hero_subtitle = get_field( 'page_hero_subtitle' ) ?: 'Book Your Massage Today';
$intro         = get_field( 'contact_intro' )
                 ?: 'To schedule your session please complete the form with your information, and you will be contacted shortly to confirm your appointment. I look forward to providing you with focused, therapeutic care tailored to your needs!';
$photo         = get_field( 'contact_photo' );

$phone          = get_kaya_option( 'phone',          '(857) 347-1454' );
$phone_raw      = preg_replace( '/[^0-9+]/', '', $phone );
$email          = get_kaya_option( 'email',          'alex@kayamassage.com' );
$address        = get_kaya_option( 'address',        '1315 Matthews-Mint Hill Rd, Suit B, Matthews 28105' );
$scheduler_name = get_kaya_option( 'scheduler_name', 'Scheduling Manager Volha' );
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

<section class="contact-page">
    <div class="wrap">
        <div class="contact-page-grid">

            <div class="contact-page__info">
                <p><?php echo esc_html( $intro ); ?></p>

                <div class="contact-detail">
                    <h4>Email</h4>
                    <p><a href="mailto:<?php echo esc_attr( $email ); ?>">
                        <?php echo esc_html( $email ); ?>
                    </a></p>
                </div>

                <div class="contact-detail">
                    <h4>Phone</h4>
                    <p>
                        <?php echo esc_html( $scheduler_name ); ?><br>
                        <a href="tel:+1<?php echo esc_attr( $phone_raw ); ?>">
                            <?php echo esc_html( $phone ); ?>
                        </a>
                    </p>
                </div>

                <div class="contact-detail">
                    <h4>Location</h4>
                    <p><?php echo nl2br( esc_html( $address ) ); ?></p>
                </div>

                <?php if ( $photo ) : ?>
                    <div class="contact-page__photo">
                        <img src="<?php echo esc_url( $photo['url'] ); ?>"
                             alt="<?php echo esc_attr( $photo['alt'] ?: get_bloginfo( 'name' ) ); ?>"
                             loading="lazy">
                    </div>
                <?php endif; ?>
            </div>

            <div class="contact-page__form">
                <h3>Send a Message</h3>
                <?php get_template_part( 'partials/contact-form' ); ?>
            </div>

        </div>
    </div>
</section>

<?php get_footer(); ?>
