<?php


// Prevent direct access to this file
if (! defined("ABSPATH")) {
    exit;
}


class CFR_Admin
{
    public function __construct()
    {
        // Column filter
        add_filter("manage_cfr_request_posts_columns", array($this, "add_request_columns"));

        // Runs when WordPress displays a custom column
        add_action(
            "manage_cfr_request_posts_custom_column",
            array($this, "display_request_column"),
            10,
            2
        );

        // Meta-box action
        add_action("add_meta_boxes", array($this, "add_contact_meta_box"));
    }


    // Add custom columns
    public function add_request_columns($columns)
    {
        $columns["cfr_service"] = "Service";
        $columns["cfr_email"] = "Email";

        return $columns;
    }

    public function display_request_column($column, $post_id)
    {
        if ("cfr_service" === $column) {
            echo esc_html(get_post_meta($post_id, "_cfr_service", true));
        }

        if ("cfr_email" === $column) {
            echo esc_html(get_post_meta($post_id, "_cfr_email", true));
        }
    }

    // Register the contact meta box
    public function add_contact_meta_box()
    {
        add_meta_box(
            "cfr_contact_details",
            "Customer Contact Details",
            array($this, "render_contact_meta_box"),
            "cfr_request",
            "side",
            "default"
        );
    }

    public function render_contact_meta_box($post)
    {
        // Retrieve the request metadata
        $email = get_post_meta($post->ID, "_cfr_email", true);
        $phone = get_post_meta($post->ID, "_cfr_phone", true);
        $service = get_post_meta($post->ID, "_cfr_service", true);
?>

        <!-- Display the values safely -->
        <p>
            <strong>Email:</strong><br>
            <?php echo esc_html($email); ?>
        </p>

        <p>
            <strong>Phone:</strong><br>
            <?php echo esc_html($phone ? $phone : 'Not provided'); ?>
        </p>

        <p>
            <strong>Service:</strong><br>
            <?php echo esc_html($service); ?>
        </p>

<?php
    }
}
