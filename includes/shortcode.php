<?php
if( !function_exists( 'lead_manager_shortcode' ) ){
    function lead_manager_shortcode() {
        
        ob_start();
        include plugin_dir_path( __DIR__ ) . 'templates/lead-form.php';
        include plugin_dir_path( __DIR__ ) . 'templates/lead-list.php';
        return ob_get_clean();
    }
    
}
add_shortcode( 'lead_manager', 'lead_manager_shortcode' );

