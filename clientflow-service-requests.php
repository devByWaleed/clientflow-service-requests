<?php

/**
 * Plugin Name: ClientFlow - Service Request Manager
 * Description: Collects service enquiries and manages them in the WordPress dashboard.
 * Version: 1.0.0
 * Author: Waleed Ahmed
 * License: GPL-2.0-or-later
 * Text Domain: clientflow-service-requests
 */


// Prevent direct access to this file
if (! defined("ABSPATH")) {
    exit;
}


// Define plugin version
define("CFR_VERSION", "1.0.0");


// Store useful plugin paths and URLs
define("CFR_PLUGIN_FILE", __FILE__);
define("CFR_PLUGIN_DIR", plugin_dir_path(__FILE__));
define("CFR_PLUGIN_URL", plugin_dir_url(__FILE__));


// Loads files contains plugin class
require_once CFR_PLUGIN_DIR . "includes/class-cfr-post-type.php";
require_once CFR_PLUGIN_DIR . "includes/class-cfr-form-handler.php";
require_once CFR_PLUGIN_DIR . "includes/class-cfr-shortcode.php";
require_once CFR_PLUGIN_DIR . "includes/class-cfr-admin.php";
require_once CFR_PLUGIN_DIR . "includes/class-cfr-settings.php";


// Start plugin after WP loaded its plugins
function cfr_start_plugin()
{
    new CFR_Post_Type();
    new CFR_Form_Handler();
    new CFR_Shortcode();

    // For Admin
    if (is_admin()) {
        new CFR_Admin();
        new CFR_Settings();
    }
}
// plugins_loaded -> Action ; cfr_start_plugin -> callback
add_action("plugins_loaded", "cfr_start_plugin");


// Set default settings when plugin is activated
function cfr_activate_plugin()
{
    // Default settings
    $default_settings = [
        "recipient_email" => get_option("admin_email"),
        "notify_admin"     => 1,
    ];
    // create settings in WP if doesn't exist
    add_option("cfr_settings", $default_settings);

    // Register custom post type before refreshing rewrite rules
    $post_type = new CFR_Post_Type();
    $post_type->register_post_type();

    // Refresh WP rewrite rules
    flush_rewrite_rules();
}
// Register the activation hook
register_activation_hook(CFR_PLUGIN_FILE, "cfr_activate_plugin");


// Refresh rewrite rules when plugin is deactivated
function cfr_deactivate_plugin()
{
    flush_rewrite_rules();
}
register_deactivation_hook(CFR_PLUGIN_FILE, "cfr_deactivate_plugin");
