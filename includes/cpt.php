<?php
if( !function_exists( 'register_lead_post_type' ) ){
    function register_lead_post_type() {
        $labels = array(
            'name' => 'Leads',
            'singular_name' => 'Lead',
            'menu_name' => 'Leads',
            'name_admin_bar' => 'Lead',
            'add_new' => 'Add New',
            'add_new_item' => 'Add New Lead',
            'new_item' => 'New Lead',
            'edit_item' => 'Edit Lead',
            'view_item' => 'View Lead',
            'all_items' => 'All Leads',
            'search_items' => 'Search Leads',
            'parent_item_colon' => '',
            'not_found' => 'No leads found.',
            'not_found_in_trash' => 'No leads found in Trash.'
        );

        $args = array(
            'labels' => $labels,
            'public' => true,
            'has_archive' => true,
            'rewrite' => array('slug' => 'leads'),
            'supports' => array('title'),
        );

        register_post_type('lead', $args);
    }
    add_action('init', 'register_lead_post_type');
}