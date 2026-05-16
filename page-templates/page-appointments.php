<?php
/**
 * Template Name: Appointments
 *
 * ACF Page Fields:
 *   appt_heading        (text)
 *   appt_packages       (repeater)
 *     → pkg_label       (text)    — e.g. "5 × 60 min"
 *     → pkg_discount    (text)    — e.g. "–10%"
 *     → pkg_price       (text)    — e.g. "$450"
 *   appt_tagline        (textarea)
 *   appt_photo          (image)
 */

get_header();

$appt_heading  = get_field( 'appt_heading' )  ?: 'Schedule your appointment';
$appt_packages = get_field( 'appt_packages' );
$appt_tagline  = get_field( 'appt_tagline' )
                 ?: 'Ideal for maintaining consistent bodywork, accelerating recovery, and supporting long-term balance.';
$appt_photo    = get_field( 'appt_photo' );

$phone          = get_kaya_option( 'phone',          '(857) 347-1454' );
$phone_raw      = preg_replace( '/[^0-9+]/', '', $phone );
$email          = get_kaya_option( 'email',          'alex@kayamassage.com' );
$address        = get_kaya_option( 'address',        '1315 Matthews-Mint Hill Rd, Suit B, Matthews 28105' );
$scheduler_name = get_kaya_option( 'scheduler_name', 'Scheduling Manager Volha' );
$footer_logo    = get_kaya_option( 'footer_logo' );

// Default packages if none set in ACF
$default_packages = [
    [ 'pkg_label' => '5 × 60 min',  'pkg_discount' => '–10%', 'pkg_price' => '$450'   ],
    [ 'pkg_label' => '8 × 60 min',  'pkg_discount' => '–15%', 'pkg_price' => '$680'   ],
    [ 'pkg_label' => '10 × 60 min', 'pkg_discount' => '–20%', 'pkg_price' => '$800'   ],
    [ 'pkg_label' => '5 × 90 min',  'pkg_discount' => '–10%', 'pkg_price' => '$630'   ],
    [ 'pkg_label' => '8 × 90 min',  'pkg_discount' => '–15%', 'pkg_price' => '$950'   ],
    [ 'pkg_label' => '10 × 90 min', 'pkg_discount' => '–20%', 'pkg_price' => '$1,120' ],
];
$packages = $appt_packages ?: $default_packages;
?>

<main class="appt">
    <div class="appt__grid">

        <!-- LEFT: sticky info panel -->
        <div class="appt__left">

            <h1><?php echo esc_html( $appt_heading ); ?></h1>

            <span class="appt__packages-label">Packages Available</span>
            <div class="appt__packages">
                <?php foreach ( $packages as $pkg ) : ?>
                    <div class="pkg-row">
                        <span class="pkg-row__name"><?php echo esc_html( $pkg['pkg_label'] ); ?></span>
                        <span class="pkg-row__discount"><?php echo esc_html( $pkg['pkg_discount'] ); ?></span>
                        <span class="pkg-row__price"><?php echo esc_html( $pkg['pkg_price'] ); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ( $appt_tagline ) : ?>
                <p class="appt__tagline"><?php echo esc_html( $appt_tagline ); ?></p>
            <?php endif; ?>

            <?php if ( $appt_photo ) : ?>
                <div class="appt__photo">
                    <img src="<?php echo esc_url( $appt_photo['url'] ); ?>"
                         alt="<?php echo esc_attr( $appt_photo['alt'] ?: get_bloginfo( 'name' ) ); ?>"
                         loading="lazy">
                </div>
            <?php endif; ?>

            <div class="appt__contact">
                <div class="appt__contact-item">
                    <h4>Location</h4>
                    <p><?php echo nl2br( esc_html( $address ) ); ?></p>
                </div>
                <div class="appt__contact-item">
                    <h4>Contact</h4>
                    <p>
                        <a href="mailto:<?php echo esc_attr( $email ); ?>">
                            <?php echo esc_html( $email ); ?>
                        </a><br>
                        <?php echo esc_html( $scheduler_name ); ?>
                        <a href="tel:+1<?php echo esc_attr( $phone_raw ); ?>">
                            <?php echo esc_html( $phone ); ?>
                        </a>
                    </p>
                </div>
            </div>

            <div class="appt__logo">
                <?php if ( $footer_logo ) : ?>
                    <img src="<?php echo esc_url( $footer_logo['url'] ); ?>"
                         alt="<?php bloginfo( 'name' ); ?>" width="200" loading="lazy">
                <?php endif; ?>
            </div>

        </div>

        <!-- RIGHT: booking widget -->
        <div class="appt__right">
            <?php kaya_booking_widget(); ?>
        </div>

    </div>
</main>

<?php get_footer(); ?>
