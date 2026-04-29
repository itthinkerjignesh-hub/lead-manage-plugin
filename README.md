# 🚀 Lead Manager Plugin (AJAX + Shortcode + Widget Style)

## 📌 Overview
This plugin allows you to:
- Create and store leads using a Custom Post Type
- Submit leads via AJAX (no page reload)
- Display leads using a shortcode
- Use it like a reusable widget section anywhere

---

## 📁 Folder Structure

Create inside:


wp-content/plugins/lead-manager-plugin/

lead-manager-plugin/
│── lead-manager-plugin.php (MAIN FILE)
│── includes/
│ ├── cpt.php
│ ├── ajax.php
│ ├── shortcode.php
│── assets/
│ ├── js/
│ │ ├── script.js


---

## ⚡ STEP 1: Main Plugin File

📄 `lead-manager-plugin.php`

```php
<?php
/*
Plugin Name: Lead Manager Plugin
Description: Manage leads with AJAX form and display
Version: 1.0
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
⚡ STEP 2: Custom Post Type (Leads)

📄 includes/cpt.php

<?php

add_action('init', function(){
    register_post_type('lead', [
        'label' => 'Leads',
        'public' => true,
        'supports' => ['title'],
    ]);
});

👉 Purpose:

Store leads in WordPress database
⚡ STEP 3: AJAX Handler (Save Data)

📄 includes/ajax.php

<?php

add_action('wp_ajax_save_lead', 'save_lead_callback');
add_action('wp_ajax_nopriv_save_lead', 'save_lead_callback');

function save_lead_callback(){

    $name  = sanitize_text_field($_POST['name']);
    $phone = sanitize_text_field($_POST['phone']);

    $post_id = wp_insert_post([
        'post_type'   => 'lead',
        'post_title'  => $name,
        'post_status' => 'publish'
    ]);

    if($post_id){
        update_post_meta($post_id, 'phone', $phone);
    }

    echo json_encode([
        'status'  => true,
        'message' => 'Lead saved successfully'
    ]);

    wp_die();
}

👉 Purpose:

Handle AJAX request
Save data into DB
⚡ STEP 4: Shortcode (Form + List)

📄 includes/shortcode.php

<?php

add_shortcode('lead_manager', function(){

    ob_start();
?>

<!-- FORM -->
<form id="leadForm">
    <input type="text" name="name" placeholder="Enter Name" required>
    <input type="text" name="phone" placeholder="Enter Phone" required>
    <button type="submit">Submit</button>
</form>

<div id="response"></div>

<hr>

<!-- LIST -->
<h3>Lead List</h3>

<?php
$query = new WP_Query([
    'post_type' => 'lead',
    'posts_per_page' => -1
]);

if($query->have_posts()):
    while($query->have_posts()):
        $query->the_post();
        $phone = get_post_meta(get_the_ID(), 'phone', true);
?>

<p>
    <strong><?php the_title(); ?></strong> - <?php echo $phone; ?>
</p>

<?php
    endwhile;
endif;

wp_reset_postdata();

return ob_get_clean();
});

👉 Purpose:

Display form
Show lead list
Works like widget block
⚡ STEP 5: AJAX JavaScript

📄 assets/js/script.js

jQuery(document).ready(function($){

    $('#leadForm').on('submit', function(e){
        e.preventDefault();

        let formData = {
            action: 'save_lead',
            name: $('input[name="name"]').val(),
            phone: $('input[name="phone"]').val()
        };

        $.post(lead_ajax.ajax_url, formData, function(response){
            let res = JSON.parse(response);
            $('#response').html(res.message);

            location.reload(); // optional
        });

    });

});

👉 Purpose:

Send data via AJAX
No full page reload required
⚡ STEP 6: Use the Plugin
✅ Activate Plugin
Go to: Admin → Plugins
Activate Lead Manager Plugin
✅ Create Page
Go to: Pages → Add New
Paste shortcode:
[lead_manager]
Click Publish
🔁 Final Flow (Clear Understanding)
User opens page
      ↓
Shortcode executes
      ↓
Form + Lead list shown
      ↓
User submits form
      ↓
AJAX request → admin-ajax.php
      ↓
ajax.php processes data
      ↓
Lead saved in DB
      ↓
Response returned
      ↓
UI updates / reload
      ↓
New lead visible
💡 Why This is “Widget-Like Plugin”

Because:

You can place [lead_manager] anywhere
Works as reusable block
Same behavior like widgets
⚠️ Important Note (Custom Theme Users)

If you are using a custom theme, make sure your page template contains:

<div class="container">
    <?php the_content(); ?>
</div>

👉 Without this, shortcode will NOT render.

✅ Done!

You now have:

Custom Plugin
AJAX Form
Dynamic Data Storage
Shortcode Rendering
Widget-like reusable system

---

If you want next upgrade, I can help you add:
- Edit/Delete lead (AJAX)
- Pagination
- Search/filter
- Admin table UI (like CRM)

Just tell 👍