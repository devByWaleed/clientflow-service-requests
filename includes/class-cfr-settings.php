<?php

// Prevent direct access to this file.
// ABSPATH is defined by WordPress when it loads.
if (! defined('ABSPATH')) {
    exit;
}

class CFR_Settings
{

    public function __construct()
    {

        // Add the ClientFlow settings page under WordPress Settings menu.
        add_action('admin_menu', array($this, 'add_settings_page'));

        // Register our settings, sections, and fields when WordPress loads admin settings.
        add_action('admin_init', array($this, 'register_settings'));
    }

    public function add_settings_page()
    {

        // Create a settings page under Settings > ClientFlow.
        add_options_page(
            'ClientFlow Settings',              // Page title shown in the browser.
            'ClientFlow',                       // Menu name shown in the dashboard.
            'manage_options',                   // Only administrators can access this page.
            'cfr-settings',                     // Unique ID (slug) of this settings page.
            array($this, 'render_settings_page') // Function that displays the page content.
        );
    }

    public function register_settings()
    {

        // Tell WordPress to save our settings in the database.
        // The option name will be "cfr_settings".
        register_setting(
            'cfr_settings_group',               // Settings group used by settings_fields().
            'cfr_settings',                     // Database option name.
            array(
                // Run sanitize_settings() before saving the submitted values.
                'sanitize_callback' => array($this, 'sanitize_settings'),
            )
        );

        // Create a section to organize email-related settings.
        add_settings_section(
            'cfr_email_section',                // Unique section ID.
            'Email Notifications',              // Section heading.
            array($this, 'render_section_text'), // Function that displays a short description.
            'cfr-settings'                      // Page where this section should appear.
        );

        // Add the email address field inside the Email Notifications section.
        add_settings_field(
            'cfr_recipient_email',              // Unique field ID.
            'Notification Email',               // Label shown beside the field.
            array($this, 'render_email_field'), // Function that displays the email input.
            'cfr-settings',                     // Settings page where the field appears.
            'cfr_email_section'                  // Section where the field appears.
        );

        // Add a checkbox to enable or disable email notifications.
        add_settings_field(
            'cfr_notify_admin',                 // Unique field ID.
            'Enable Notifications',             // Label shown beside the field.
            array($this, 'render_notification_field'), // Function that displays the checkbox.
            'cfr-settings',                     // Settings page where the field appears.
            'cfr_email_section'                  // Section where the field appears.
        );
    }

    public function sanitize_settings($input)
    {

        // Make sure the submitted settings are an array.
        // This prevents errors if unexpected data is submitted.
        if (! is_array($input)) {
            $input = array();
        }

        // Get the previously saved settings.
        // We use these if the new email address is invalid.
        $old_settings = get_option('cfr_settings', array());

        // Get the submitted email address and clean it.
        // sanitize_email() removes characters that are not allowed in an email address.
        $email = isset($input['recipient_email'])
            ? sanitize_email($input['recipient_email'])
            : '';

        // Check whether the cleaned email address is valid.
        if (is_email($email)) {

            // Save the valid email address.
            $clean_settings['recipient_email'] = $email;
        } else {

            // If the email is invalid, keep the previous valid email.
            // If no previous email exists, use the WordPress admin email.
            $clean_settings['recipient_email'] = ! empty($old_settings['recipient_email'])
                ? $old_settings['recipient_email']
                : get_option('admin_email');

            // Show an error message on the settings page.
            add_settings_error(
                'cfr_settings',                 // Settings name connected to this error.
                'cfr_invalid_email',            // Unique ID for this error.
                'Please enter a valid notification email address.'
            );
        }

        // Check whether the notification checkbox was selected.
        // If selected, save 1 (enabled); otherwise, save 0 (disabled).
        $clean_settings['notify_admin'] = isset($input['notify_admin']) ? 1 : 0;

        // Return the cleaned settings.
        // WordPress will save this returned array in the database.
        return $clean_settings;
    }

    public function render_section_text()
    {

        // Display a short description below the section heading.
        echo '<p>Choose where ClientFlow should send new enquiry notifications.</p>';
    }

    public function render_email_field()
    {

        // Get the saved ClientFlow settings from the database.
        $settings = get_option('cfr_settings', array());

        // Get the saved notification email.
        // If no email is saved, use the WordPress admin email.
        $email = isset($settings['recipient_email'])
            ? $settings['recipient_email']
            : get_option('admin_email');
?>

        <!-- Email input where the administrator can enter a notification address. -->
        <input
            type="email"
            name="cfr_settings[recipient_email]"
            value="<?php echo esc_attr($email); ?>"
            class="regular-text"
            required>

    <?php
        // esc_attr() protects the email value before displaying it inside an HTML attribute.
    }

    public function render_notification_field()
    {

        // Get the saved ClientFlow settings.
        $settings = get_option('cfr_settings', array());

        // Check whether email notifications are currently enabled.
        $enabled = ! empty($settings['notify_admin']);
    ?>

        <!-- Display a checkbox to turn email notifications on or off. -->
        <label>
            <input
                type="checkbox"
                name="cfr_settings[notify_admin]"
                value="1"
                <?php checked($enabled); ?>>
            Send an email when a new request is received.
        </label>

    <?php
        // checked() automatically adds checked="checked" when notifications are enabled.
    }

    public function render_settings_page()
    {

        // Make sure only users with administrator-level permissions can view this page.
        if (! current_user_can('manage_options')) {
            return;
        }
    ?>

        <div class="wrap">

            <!-- Main heading of the ClientFlow settings page. -->
            <h1>ClientFlow Settings</h1>

            <!-- Submit the settings to WordPress for processing and saving. -->
            <form method="post" action="options.php">

                <?php

                // Add WordPress security fields and identify our settings group.
                settings_fields('cfr_settings_group');

                // Display the settings sections and fields registered earlier.
                do_settings_sections('cfr-settings');

                // Display WordPress's standard Save Settings button.
                submit_button('Save Settings');

                ?>

            </form>
        </div>

<?php
    }
}
