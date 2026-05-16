<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
$phone           = get_kaya_option( 'phone',           '(857) 347-1454' );
$phone_raw       = preg_replace( '/[^0-9+]/', '', $phone );
$appointments_url = kaya_appointments_url();
$logo_img        = get_kaya_option( 'site_logo' ); // ACF image field (returns array)
?>

<nav class="nav" id="mainNav">
    <div class="nav__wrap">

        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav__logo">
            <?php if ( $logo_img ) : ?>
                <img src="<?php echo esc_url( $logo_img['url'] ); ?>"
                     alt="<?php bloginfo( 'name' ); ?>"
                     width="<?php echo esc_attr( $logo_img['width'] ); ?>"
                     height="<?php echo esc_attr( $logo_img['height'] ); ?>">
            <?php else : ?>
                <?php bloginfo( 'name' ); ?>
            <?php endif; ?>
        </a>

        <div class="nav__links">
            <?php
            wp_nav_menu( [
                'theme_location' => 'primary',
                'container'      => false,
                'items_wrap'     => '%3$s',
                'walker'         => new Kaya_Nav_Walker(),
                'fallback_cb'    => 'kaya_nav_fallback',
            ] );
            ?>
        </div>

        <a href="tel:+1<?php echo esc_attr( $phone_raw ); ?>" class="nav__phone">
            <?php echo esc_html( $phone ); ?>
        </a>

        <a href="<?php echo esc_url( $appointments_url ); ?>" class="btn btn-nav-desktop">
            Book now
        </a>

        <button class="nav__burger" id="navBurger" aria-label="Open menu">
            <span></span><span></span><span></span>
        </button>

    </div>
</nav>

<!-- Mobile drawer -->
<div class="nav__drawer" id="navDrawer">
    <ul>
        <?php
        wp_nav_menu( [
            'theme_location' => 'primary',
            'container'      => false,
            'items_wrap'     => '%3$s',
            'walker'         => new Kaya_Nav_Walker(),
            'fallback_cb'    => 'kaya_nav_fallback',
        ] );
        ?>
        <li><hr></li>
        <li>
            <a href="tel:+1<?php echo esc_attr( $phone_raw ); ?>" class="nav__drawer-phone">
                <?php echo esc_html( $phone ); ?>
            </a>
        </li>
        <li>
            <a href="<?php echo esc_url( $appointments_url ); ?>"
               class="btn" style="display:inline-block;margin-top:12px;">
                Book now
            </a>
        </li>
    </ul>
</div>
