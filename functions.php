<?php
/**
 * Kaya Massage Therapy — functions.php
 *
 * ACF field groups are registered in acf-json/ (auto-sync).
 * Options fields: phone, email, address, scheduler_name,
 *   instagram_url, acuity_embed_url, footer_logo, site_logo.
 */

// ─── Theme Setup ────────────────────────────────────────────
add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'gallery', 'caption' ] );
    add_theme_support( 'custom-logo', [
        'height'      => 200,
        'width'       => 546,
        'flex-width'  => true,
        'flex-height' => true,
    ] );

    register_nav_menus( [
        'primary' => __( 'Primary Navigation', 'kaya' ),
    ] );
} );

// ─── Enqueue Assets ─────────────────────────────────────────
add_action( 'wp_enqueue_scripts', function () {
    $ver = wp_get_theme()->get( 'Version' );

    wp_enqueue_style(
        'kaya-fonts',
        'https://fonts.googleapis.com/css2?family=Marcellus&family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'kaya-main',
        get_template_directory_uri() . '/assets/css/main.css',
        [ 'kaya-fonts' ],
        $ver
    );

    wp_enqueue_script(
        'kaya-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        $ver,
        true
    );

    // Pass appointments page URL to JS for dynamic links
    wp_localize_script( 'kaya-main', 'kayaData', [
        'appointmentsUrl' => get_permalink( get_page_by_path( 'appointments' ) ),
        'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
        'nonce'           => wp_create_nonce( 'kaya_contact' ),
    ] );
} );

// ─── ACF Options Page ────────────────────────────────────────
add_action( 'acf/init', function () {
    if ( ! function_exists( 'acf_add_options_page' ) ) return;

    acf_add_options_page( [
        'page_title' => 'Site Settings',
        'menu_title' => 'Site Settings',
        'menu_slug'  => 'kaya-settings',
        'capability' => 'manage_options',
        'redirect'   => false,
        'icon_url'   => 'dashicons-admin-settings',
        'position'   => 2,
    ] );
} );

// ─── Helper: get ACF option with fallback ───────────────────
/**
 * get_kaya_option( string $key, mixed $fallback )
 * Wraps get_field( $key, 'option' ) with a sensible fallback.
 */
function get_kaya_option( string $key, $fallback = '' ) {
    if ( ! function_exists( 'get_field' ) ) return $fallback;
    $val = get_field( $key, 'option' );
    return ( $val !== '' && $val !== null && $val !== false ) ? $val : $fallback;
}

// ─── Helper: appointments page URL ──────────────────────────
function kaya_appointments_url(): string {
    $page = get_page_by_path( 'appointments' );
    return $page ? get_permalink( $page ) : home_url( '/appointments/' );
}

// ─── Helper: render booking widget ──────────────────────────
/**
 * Outputs the Acuity Scheduling embed or the static widget mockup
 * depending on whether an embed URL is set in options.
 */
function kaya_booking_widget(): void {
    $embed_url = get_kaya_option( 'acuity_embed_url' );

    if ( $embed_url ) {
        // Real Acuity iframe
        printf(
            '<iframe src="%s" width="100%%" height="800" frameborder="0"></iframe>',
            esc_url( $embed_url )
        );
        return;
    }

    // Static mockup widget (used until Acuity URL is set)
    $appointments_url = kaya_appointments_url();

    $services = [
        [ 'name' => "Couples' Massage (CALL US FOR BOOKING)",        'duration' => '1 hr 30 min', 'price' => '$280.00' ],
        [ 'name' => 'Kaya Signature Massage Session',                 'duration' => '1 hr',        'price' => '$100.00',
          'desc' => 'A fully customized therapeutic experience tailored to your body\'s needs. This session combines fascial release, dynamic deep tissue work, Thai stretching, and biofield tuning to support deep physical and energetic balance.' ],
        [ 'name' => 'Kaya Signature Massage Session',                 'duration' => '1 hr 30 min', 'price' => '$140.00',
          'desc' => 'A fully customized therapeutic experience tailored to your body\'s needs. This session combines fascial release, dynamic deep tissue work, Thai stretching, and biofield tuning to support deep physical and energetic balance.' ],
        [ 'name' => 'Fascia Release',                                 'duration' => '1 hr',        'price' => '$100.00' ],
        [ 'name' => 'Fascia Release',                                 'duration' => '1 hr 30 min', 'price' => '$140.00' ],
        [ 'name' => 'Dynamic Deep Tissue + Thai Stretching',          'duration' => '1 hr',        'price' => '$100.00' ],
        [ 'name' => 'Dynamic Deep Tissue + Thai Stretching',          'duration' => '1 hr 30 min', 'price' => '$140.00' ],
        [ 'name' => 'Dynamic Cupping Therapy',                        'duration' => '1 hr',        'price' => '$100.00' ],
        [ 'name' => 'Dynamic Cupping Therapy',                        'duration' => '1 hr 30 min', 'price' => '$140.00' ],
        [ 'name' => 'Neck and Back Pain Release Massage',             'duration' => '1 hr',        'price' => '$100.00' ],
        [ 'name' => 'Sports Massage',                                 'duration' => '1 hr',        'price' => '$100.00' ],
        [ 'name' => 'Sports Massage',                                 'duration' => '1 hr 30 min', 'price' => '$140.00' ],
        [ 'name' => 'Signature Swedish Massage',                      'duration' => '1 hr',        'price' => '$100.00' ],
        [ 'name' => 'Signature Swedish Massage',                      'duration' => '1 hr 30 min', 'price' => '$140.00' ],
        [ 'name' => 'Craniosacral Therapy (WED, THU, FRI 9AM–2PM)',   'duration' => '1 hr',        'price' => '$100.00' ],
        [ 'name' => 'Craniosacral Therapy (WED, THU, FRI 9AM–2PM)',   'duration' => '1 hr 30 min', 'price' => '$140.00' ],
        [ 'name' => 'Visceral Massage (WED, THU, FRI 9AM–2PM)',       'duration' => '1 hr 30 min', 'price' => '$140.00' ],
    ];
    ?>
    <div class="booking-widget">
        <div class="booking-widget__bar">
            <a href="<?php echo esc_url( $appointments_url ); ?>">SIGN UP</a>
            <a href="<?php echo esc_url( $appointments_url ); ?>">LOGIN</a>
        </div>
        <div class="booking-widget__header">
            <span>📅</span>
            <span>Select Appointment</span>
        </div>
        <div class="booking-widget__list">
            <?php foreach ( $services as $svc ) :
                $has_desc = ! empty( $svc['desc'] );
            ?>
            <div class="booking-item<?php echo $has_desc ? ' booking-item--expanded' : ''; ?>">
                <?php if ( $has_desc ) : ?>
                <div class="booking-item__top">
                    <div class="booking-item__info">
                        <h5><?php echo esc_html( $svc['name'] ); ?></h5>
                        <p><?php echo esc_html( $svc['duration'] ); ?> @ <?php echo esc_html( $svc['price'] ); ?></p>
                    </div>
                    <a href="<?php echo esc_url( $appointments_url ); ?>" class="booking-btn">BOOK</a>
                </div>
                <p class="booking-item__desc"><?php echo esc_html( $svc['desc'] ); ?> …</p>
                <span class="show-all">SHOW ALL</span>
                <?php else : ?>
                <div class="booking-item__info">
                    <h5><?php echo esc_html( $svc['name'] ); ?></h5>
                    <p><?php echo esc_html( $svc['duration'] ); ?> @ <?php echo esc_html( $svc['price'] ); ?></p>
                </div>
                <a href="<?php echo esc_url( $appointments_url ); ?>" class="booking-btn">BOOK</a>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="booking-widget__footer">
            <p>Powered by</p>
            <strong>acuity:scheduling</strong>
        </div>
    </div>
    <?php
}

// ─── AJAX: Contact Form Handler ──────────────────────────────
add_action( 'wp_ajax_kaya_contact',        'kaya_handle_contact' );
add_action( 'wp_ajax_nopriv_kaya_contact', 'kaya_handle_contact' );

function kaya_handle_contact(): void {
    check_ajax_referer( 'kaya_contact', 'nonce' );

    $first   = sanitize_text_field( $_POST['first_name'] ?? '' );
    $last    = sanitize_text_field( $_POST['last_name']  ?? '' );
    $email   = sanitize_email(      $_POST['email']      ?? '' );
    $message = sanitize_textarea_field( $_POST['message'] ?? '' );

    if ( ! $email || ! $message ) {
        wp_send_json_error( [ 'message' => 'Please fill in all required fields.' ] );
    }

    $to      = get_kaya_option( 'email', get_option( 'admin_email' ) );
    $subject = "New contact from {$first} {$last}";
    $body    = "Name: {$first} {$last}\nEmail: {$email}\n\nMessage:\n{$message}";
    $headers = [ "Reply-To: {$email}" ];

    wp_mail( $to, $subject, $body, $headers );
    wp_send_json_success( [ 'message' => 'Thank you! We\'ll be in touch shortly.' ] );
}

// ─── ACF JSON save/load point ────────────────────────────────
add_filter( 'acf/settings/save_json', fn() => get_stylesheet_directory() . '/acf-json' );
add_filter( 'acf/settings/load_json', function ( $paths ) {
    $paths[] = get_stylesheet_directory() . '/acf-json';
    return $paths;
} );

// ─── Custom Post Type: Service ───────────────────────────────
/* add_action( 'init', function () {
    register_post_type( 'kaya_service', [
        'labels'       => [
            'name'          => 'Services',
            'singular_name' => 'Service',
            'add_new_item'  => 'Add New Service',
            'edit_item'     => 'Edit Service',
        ],
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-heart',
        'supports'     => [ 'title', 'editor', 'thumbnail', 'page-attributes' ],
        'has_archive'  => false,
        'rewrite'      => [ 'slug' => 'services' ],
    ] );
} ); */

// ─── Thumbnail size ──────────────────────────────────────────
add_action( 'after_setup_theme', function () {
    add_image_size( 'kaya-square',    800, 800, true );
    add_image_size( 'kaya-portrait',  800, 1000, true );
    add_image_size( 'kaya-landscape', 1200, 800, true );
} );

add_filter( 'show_admin_bar', '__return_false' );
