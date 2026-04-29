<?php

add_action('wp_ajax_save_lead', 'save_lead_callback');
add_action('wp_ajax_nopriv_save_lead', 'save_lead_callback');

function save_lead_callback(){

   $name = sanitize_text_field($_POST['name']);
   $phone = sanitize_text_field($_POST['phone']);

   $post_id = wp_insert_post([
       'post_type' => 'lead',
       'post_title' => $name,
       'post_status' => 'publish'
   ]);

   if($post_id){
       update_post_meta($post_id, 'phone', $phone);
   }

   echo json_encode([
       'status' => true,
       'message' => 'Lead saved successfully',
       'name' => $name,
       'phone' => $phone
   ]);

   wp_die();
}
