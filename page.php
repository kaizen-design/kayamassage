<?php
/**
 * page.php
 * Default page template — dispatches to the correct template
 * based on the page template set in WP admin, or falls back
 * to rendering standard page content.
 */

$template_slug = get_page_template_slug();

$map = [
    'page-templates/page-services.php'     => 'page-templates/page-services.php',
    'page-templates/page-about.php'        => 'page-templates/page-about.php',
    'page-templates/page-contact.php'      => 'page-templates/page-contact.php',
    'page-templates/page-appointments.php' => 'page-templates/page-appointments.php',
    'page-templates/page-blog.php'         => 'page-templates/page-blog.php',
];

if ( $template_slug && isset( $map[ $template_slug ] ) ) {
    require get_template_directory() . '/' . $map[ $template_slug ];
    return;
}

// ── Generic fallback ─────────────────────────────────────────
get_header();
?>

<div class="page-hero">
    <div class="wrap">
        <h1><?php the_title(); ?></h1>
    </div>
</div>
<hr class="divider">

<section style="padding: 64px var(--page-pad) 120px;">
    <div class="wrap">
        <?php
        while ( have_posts() ) :
            the_post();
            the_content();
        endwhile;
        ?>
    </div>
</section>

<?php get_footer();
