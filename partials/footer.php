<?php
$phone            = get_kaya_option( 'phone',            '(857) 347-1454' );
$phone_raw        = preg_replace( '/[^0-9+]/', '', $phone );
$email            = get_kaya_option( 'email',            'alex@kayamassage.com' );
$address          = get_kaya_option( 'address',          '1315 Matthews-Mint Hill Rd, Suit B, Matthews 28105' );
$scheduler_name   = get_kaya_option( 'scheduler_name',  'Scheduling Manager Volha' );
$footer_logo      = get_kaya_option( 'footer_logo' );   // ACF image array
$appointments_url = kaya_appointments_url();
?>

<footer class="footer">
    <div class="footer__top">

        <div class="footer__col">
            <h4>Contact</h4>
            <p>
                <a href="mailto:<?php echo esc_attr( $email ); ?>" class="linked">
                    <?php echo esc_html( $email ); ?>
                </a><br>
                <?php echo esc_html( $scheduler_name ); ?><br>
                <a href="tel:+1<?php echo esc_attr( $phone_raw ); ?>" class="linked">
                    <?php echo esc_html( $phone ); ?>
                </a>
            </p>
        </div>

        <div class="footer__logo">
            <?php if ( $footer_logo ) : ?>
                <img src="<?php echo esc_url( $footer_logo['url'] ); ?>"
                     alt="<?php bloginfo( 'name' ); ?>"
                     width="273" loading="lazy">
            <?php else : ?>
                <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/logo.png"
                     alt="<?php bloginfo( 'name' ); ?>" width="273" loading="lazy">
            <?php endif; ?>
        </div>

        <div class="footer__col">
            <h4>Location</h4>
            <p><?php echo nl2br( esc_html( $address ) ); ?></p>
        </div>

    </div>

    <div class="footer__bottom">
        <a href="<?php echo esc_url( $appointments_url ); ?>" class="btn">BOOK NOW</a>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
