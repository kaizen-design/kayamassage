<?php
/**
 * Template Name: About
 *
 * ACF Page Fields:
 *   page_hero_title     (text)
 *   about_lead          (textarea)   — large intro paragraph
 *   about_body          (wysiwyg)    — main body copy
 *   about_modalities_heading (text)
 *   about_modalities    (repeater)
 *     → modality_title  (text)
 *     → modality_desc   (text)
 *   about_closing       (textarea)   — closing paragraph
 *   about_image         (image)      — portrait photo (sticky right col)
 */

get_header();

$hero_title          = get_field( 'page_hero_title' )          ?: 'Our Essence';
$lead                = get_field( 'about_lead' )
                       ?: 'At Kaya Massage Therapy, healing goes far beyond physical touch — it\'s a whole-body, soul-centered approach rooted in the deep understanding that every body carries a story. We honor that story.';
$body                = get_field( 'about_body' );
$modalities_heading  = get_field( 'about_modalities_heading' ) ?: 'Our Signature Modalities Include:';
$modalities          = get_field( 'about_modalities' );
$closing             = get_field( 'about_closing' )
                       ?: 'What makes Kaya unique is the depth of presence and personalization we bring to every session. We don\'t just treat discomfort — we meet you where you are, offering a space for transformation through touch, sound, and sincere care.';
$about_image         = get_field( 'about_image' );
?>

<div class="page-hero">
    <div class="wrap">
        <h1><?php echo esc_html( $hero_title ); ?></h1>
    </div>
</div>
<hr class="divider">

<section class="about-page">
    <div class="wrap">
        <div class="about-grid">

            <div class="about-body">

                <p class="about-lead"><?php echo esc_html( $lead ); ?></p>

                <?php if ( $body ) : ?>
                    <?php echo wp_kses_post( $body ); ?>
                <?php else : ?>
                    <p>We don't believe in one-size-fits-all techniques. Instead, we listen — intuitively and attentively — to your body, your pain, your tension patterns, your energy. Each session is a collaborative process, drawing from a wide spectrum of healing modalities chosen specifically for you in that moment.</p>
                    <p>Our philosophy centers on addressing the root cause rather than just managing symptoms. Whether you're working through chronic pain, muscular tightness, emotional stress, or simply seeking to reconnect with your body's inner rhythm, Kaya offers a space where therapy becomes a journey of restoration and reconnection.</p>
                    <p>Every treatment is guided by years of study, practical experience, and intuitive presence. We combine various massage styles and healing traditions to create a deeply personalized session that supports your well-being — physically, emotionally, and energetically.</p>
                    <p>Kaya is led by Alex Kharchenko, a licensed practitioner whose passion for healing has taken him around the world to study ancient and modern therapies. Blending global traditions with contemporary bodywork science, Alex continuously evolves Kaya's offerings to provide deeply integrative, effective care.</p>
                <?php endif; ?>

                <?php if ( $modalities ) : ?>
                    <h3><?php echo esc_html( $modalities_heading ); ?></h3>
                    <ul>
                        <?php foreach ( $modalities as $m ) : ?>
                            <li>
                                <strong><?php echo esc_html( $m['modality_title'] ); ?></strong>
                                <?php if ( $m['modality_desc'] ) : ?>
                                    — <?php echo esc_html( $m['modality_desc'] ); ?>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else : ?>
                    <h3><?php echo esc_html( $modalities_heading ); ?></h3>
                    <ul>
                        <li><strong>Fascia Release</strong> — to unwind deep structural tension and restore natural mobility</li>
                        <li><strong>Dynamic Deep Tissue &amp; Thai Stretch</strong> — to relieve tight muscles and enhance flexibility</li>
                        <li><strong>Tibetan Fire Therapy</strong> — a rare, ancient practice using heat, meridian flow, and energetic cleansing</li>
                        <li><strong>Sound Therapy &amp; Biofield Tuning</strong> — to harmonize your frequency and support emotional release</li>
                        <li><strong>Sports &amp; Prenatal Massage</strong> — tailored support for active bodies and expectant mothers</li>
                    </ul>
                <?php endif; ?>

                <p style="margin-top:20px;"><?php echo esc_html( $closing ); ?></p>

            </div>

            <div class="about-img">
                <?php if ( $about_image ) : ?>
                    <img src="<?php echo esc_url( $about_image['url'] ); ?>"
                         alt="<?php echo esc_attr( $about_image['alt'] ); ?>"
                         loading="lazy">
                <?php else : ?>
                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/about.jpg"
                         alt="<?php bloginfo( 'name' ); ?>" loading="lazy">
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

<?php get_footer(); ?>
