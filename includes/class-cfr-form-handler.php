<?php

// Prevent direct access to this file
if (! defined("ABSPATH")) {
    exit;
}


class CFR_Form_Handler
{
    public function __construct()
    {
        // Handle submissions from logged-in and logged-out visitors
        add_action("admin_post_cfr_submit_request", array($this, "handle_submission"));

        add_action("admin_post_nopriv_cfr_submit_request", array($this, "handle_submission"));
    }

    public function handle_submission()
    {
        // Verfiy nonce token exists and is valid
        if (
            ! isset($_POST["cfr_nonce"]) ||
            ! wp_verify_nonce(
                sanitize_text_field(wp_unslash($_POST["cfr_nonce"])),
                "cfr_submit_request"
            )
        ) {
            $this->redirect_with_status("error");
        }

        // Read & sanitize submitted values
        $name = isset($_POST["cfr_name"]) ? sanitize_text_field(wp_unslash($_POST["cfr_name"])) : "";

        $email = isset($_POST["cfr_email"]) ? sanitize_email(wp_unslash($_POST["cfr_email"])) : "";

        $phone = isset($_POST["cfr_phone"]) ? sanitize_text_field(wp_unslash($_POST["cfr_phone"])) : "";

        $service = isset($_POST["cfr_service"]) ? sanitize_text_field(wp_unslash($_POST["cfr_service"])) : "";

        $message = isset($_POST["cfr_message"]) ? sanitize_textarea_field(wp_unslash($_POST["cfr_message"])) : "";

        // Hidden field should be empty
        $website = isset($_POST["cfr_website"]) ? sanitize_textarea_field(wp_unslash($_POST["cfr_website"])) : "";

        // Only accept services that are listed
        $allowed_services = array(
            "Website Design",
            "WordPress Development",
            "Webiste Maintenance",
            "Other",
        );

        // Validate required fields & the email address
        if (
            "" !== $website ||
            "" === $name ||
            ! is_email($email) ||
            "" === $message ||
            ! in_array($service, $allowed_services, true)
        ) {
            $this->redirect_with_status("error");
        }

        // Save the enquiry as private Service Request
        $request_id = wp_insert_post(
            array(
                "post_type" => "cfr_request",
                "post_status" => "private",
                "post_title" => "Request from " . $name,
                "post_content" => $message
            ),
            true
        );

        // Stop if WP can't create request
        if (is_wp_error($request_id)) {
            $this->redirect_with_status("error");
        }


        // Store the extra contact info as post metadata
        update_post_meta($request_id, "_cfr_email", $email);
        update_post_meta($request_id, "_cfr_phone", $phone);
        update_post_meta($request_id, "_cfr_service", $service);


        // Send email if notifications are enabled
        $this->send_admin_notification($name, $email, $phone, $service, $message);
        $this->redirect_with_status("success");
    }

    private function send_admin_notification($name, $email, $phone, $service, $message)
    {
        // Retrieve saved settings
        $settings = get_option("cfr_settings", array());

        if (empty($settings["notify_admin"])) {
            return;
        }

        // Recepient, Subject & Body
        $recepient = ! empty($settings["recepient_email"]) ? $settings["recepient_email"] : get_option("admin_email");

        $subject = "New service request from " . $name;

        $body  = "A new service request has been submitted.\n\n";
        $body .= "Name: " . $name . "\n";
        $body .= "Email: " . $email . "\n";
        $body .= "Phone: " . $phone . "\n";
        $body .= "Service: " . $service . "\n\n";
        $body .= "Message:\n" . $message;

        // send the email
        wp_mail($recepient, $subject, $body);
    }


    private function redirect_with_status($status)
    {
        // Return to the page contained the form
        $redirect_url = wp_get_referer();

        if (! $redirect_url) {
            $redirect_url = home_url("/");
        }

        // Add query string in URL
        $redirect_url = add_query_arg("cfr_status", $status, $redirect_url);

        // Redirect and stop execution
        wp_safe_redirect($redirect_url);
        exit;
    }
}
