<?php


// Prevent direct access to this file
if (! defined("ABSPATH")) {
    exit;
}


class CFR_Shortcode
{
    public function __construct()
    {
        // REgister the shortcode
        add_shortcode("clientflow_form", array($this, "render_form"));
    }

    public function render_form()
    {
        // Load form stylesheet
        wp_enqueue_style(
            "cfr-frontend-style",
            CFR_PLUGIN_URL . "assets/css/frontend.css",
            array(),
            CFR_VERSION
        );

        // Capture HTML so that shortcode can return it. Starts output buffering
        ob_start();

        $status = "";

        // Get value from FORM
        if (isset($_GET["cfr_status"])) {
            $status = sanitize_key(wp_unslash($_GET["cfr_status"]));
        }
?>


        <div class="cfr-wrapper">

            <!-- Show a success or error -->
            <?php if ('success' === $status) : ?>
                <div class="cfr-notice cfr-success">
                    Your request has been submitted successfully.
                </div>
            <?php elseif ('error' === $status) : ?>
                <div class="cfr-notice cfr-error">
                    Something went wrong. Please check your details and try again.
                </div>
            <?php endif; ?>


            <!-- Create the form and its destination -->
            <form class="cfr-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">

                <!-- Tell WP which action to run -->
                <input type="hidden" name="action" value="cfr_submit_request">

                <!-- Add the nonce -->
                <?php wp_nonce_field('cfr_submit_request', 'cfr_nonce'); ?>

                <div class="cfr-field">
                    <label for="cfr-name">Your name *</label>
                    <input type="text" id="cfr-name" name="cfr_name" required>
                </div>

                <div class="cfr-field">
                    <label for="cfr-email">Email address *</label>
                    <input type="email" id="cfr-email" name="cfr_email" required>
                </div>

                <div class="cfr-field">
                    <label for="cfr-phone">Phone number</label>
                    <input type="text" id="cfr-phone" name="cfr_phone">
                </div>

                <div class="cfr-field">
                    <label for="cfr-service">What do you need? *</label>
                    <select id="cfr-service" name="cfr_service" required>
                        <option value="">Select a service</option>
                        <option value="Website Design">Website Design</option>
                        <option value="WordPress Development">WordPress Development</option>
                        <option value="Website Maintenance">Website Maintenance</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="cfr-field">
                    <label for="cfr-message">Tell us about your project *</label>
                    <textarea id="cfr-message" name="cfr_message" rows="5" required></textarea>
                </div>

                <!-- Honeypot field: real visitors should leave this empty. -->
                <div class="cfr-honeypot" aria-hidden="true">
                    <label for="cfr-website">Leave this field empty</label>
                    <input type="text" id="cfr-website" name="cfr_website" tabindex="-1" autocomplete="off">
                </div>

                <button type="submit" class="cfr-submit-button">
                    Send Request
                </button>

            </form>
        </div>

<?php
        // Return the HTML
        return ob_get_clean();
    }
}
