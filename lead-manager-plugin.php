<?php
/*
Plugin Name: Lead Manager
Description: Manage Lead Form and Display
Version: 1.0
Author: jignesh 
*/

// include files
require_once plugin_dir_path(__FILE__) . 'includes/cpt.php';
require_once plugin_dir_path(__FILE__) . 'includes/ajax.php';
require_once plugin_dir_path(__FILE__) . 'includes/shortcode.php';

// load JS
add_action('wp_enqueue_scripts', function(){

   wp_enqueue_script(
       'lead-js',
       plugin_dir_url(__FILE__) . 'assets/js/script.js',
       ['jquery'],
       null,
       true
   );

   wp_localize_script('lead-js', 'lead_ajax', [
       'ajax_url' => admin_url('admin-ajax.php')
   ]); 
});
