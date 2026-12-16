<?php

// Prevent direct access to this file
if (!defined("ABSPATH")) {
    exit;
}


class CFR_Post_Type
{
    // Constructor, automatically runs when object is created
    public function __construct()
    {
        // Initializing the callback
        add_action("init", array($this, "register_post_type"));
    }

    // Main function (Registration)
    public function register_post_type()
    {
        // Define labels
        $labels = array(
            'name'               => 'Service Requests',
            'singular_name'      => 'Service Request',
            'menu_name'          => 'Service Requests',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New Request',
            'edit_item'          => 'View Request',
            'new_item'           => 'New Request',
            'view_item'          => 'View Request',
            'search_items'       => 'Search Requests',
            'not_found'          => 'No requests found',
            'not_found_in_trash' => 'No requests found in Trash',
        );

        // Define arguments
        $args = array(
            'labels'              => $labels,
            'public'              => false,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'show_in_rest'        => false,
            'exclude_from_search' => true,
            'publicly_queryable'  => false,
            'has_archive'         => false,
            'rewrite'             => false,
            'supports'            => array('title', 'editor'),
            'menu_icon'           => 'dashicons-clipboard',
        );
        // Register custom post type
        register_post_type("cfr_request", $args);
    }
}
