<div id="response"></div>
<hr>
<!-- LIST -->
<h3>Lead List</h3>
<div id="leadList"> 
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
?>
</div>
