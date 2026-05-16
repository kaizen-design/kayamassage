<?php
/**
 * partials/contact-form.php
 * Reusable contact form — used on Homepage and Contact page.
 * Submits via AJAX to kaya_handle_contact() in functions.php.
 */
?>
<form class="contact__form js-contact-form">
    <?php wp_nonce_field( 'kaya_contact', 'kaya_nonce' ); ?>

    <label class="form-label">Name</label>
    <div class="form-name-row">
        <div>
            <label class="form-label" for="kf-first">
                First Name <span>(required)</span>
            </label>
            <input class="form-input" id="kf-first" name="first_name"
                   type="text" autocomplete="given-name" required>
        </div>
        <div>
            <label class="form-label" for="kf-last">
                Last Name <span>(required)</span>
            </label>
            <input class="form-input" id="kf-last" name="last_name"
                   type="text" autocomplete="family-name">
        </div>
    </div>

    <label class="form-label" for="kf-email">
        Email <span>(required)</span>
    </label>
    <input class="form-input" id="kf-email" name="email"
           type="email" autocomplete="email" required>

    <label class="form-label" for="kf-message">
        Message <span>(required)</span>
    </label>
    <textarea class="form-textarea" id="kf-message" name="message" required></textarea>

    <div class="form-submit">
        <button type="submit" class="btn">Send</button>
    </div>

    <div class="form-success js-form-success" aria-live="polite">
        ✓ Thank you! We'll be in touch shortly.
    </div>
    <div class="form-error js-form-error" aria-live="polite" style="display:none;margin-top:12px;color:#b00;">
        Something went wrong — please try again or email us directly.
    </div>
</form>
