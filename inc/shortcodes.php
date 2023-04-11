<?php 
function br_produktuebersicht_func(){
	ob_start(); global $post;
    echo '<div id="bikesport_brands">';
    
    $terms = get_terms(
    	'br_brands_cat',array(
    		'orderby'=>'slug',
    		'exclude'=>get_option(dm.'_topmarken_id')
    	)
    );
    foreach($terms as $t){
		echo '<h2>'.$t->name.'</h2>'.($t->description!=''?'<p>'.$t->description.'</p>':'').'<ul id="brands" class="content">';
		$brands=get_posts(array(
			'posts_per_page' => -1,
			'post_type' => 'br_brands',
			'order' => 'ASC',
			'tax_query' => array(
				array(
					'taxonomy' => 'br_brands_cat',
					'field' => 'id',
					'terms' => $t->term_id
				)
			)
		));
      	foreach($brands as $post){
      	?>
      		<li id="brand_<?php echo $post->ID; ?>">
				<a class="img tab" href="<?php echo get_post_meta($post->ID, 'marken_link', true); ?>" target="_blank">
					<?php echo get_responsive_attachment_image(get_post_thumbnail_id($post),'org_medium',false, array('sizes'=>'(max-width: 992px) 90vw, 400px')); ?>
				</a>
            </li>
    	<?php
    	}
    	echo '<div style="clear:both;"></div></ul>';
  	}
  	echo '</div>';

  	$html=ob_get_contents();
  	ob_end_clean();
  	return $html;
}

function br_vermietung_func(){
	    ob_start(); global $post;
	    echo '<ul id="bikesport_rental">';
	    $i=0;
	    $brands=get_posts(array(
	        'posts_per_page' => -1,
	        'post_type' => 'br_vermietung',
	        'order' => 'ASC'
	    ));
    	foreach($brands as $post){
    		$i++;
    		?>
			    <li id="rental_<?php echo $post->ID; ?>"><div class="inner" style="background-image:url('<?php echo wp_get_attachment_image_src( get_post_thumbnail_id($post->ID), 'org_large')[0]; ?>');">
			        <div class="rental_overlay">
			            <h3><?php echo get_the_title($post->ID); ?></h3>
			            <?php echo apply_filters('the_content',$post->post_content); ?>
			            <p style="padding-top:10px;">
			                <a class="btn btn-white fancybox.ajax fancy_rentme" href="<?php echo admin_url('admin-ajax.php?action=br_get_rentme&id='.get_the_ID()); ?>&nonce=<?php echo wp_create_nonce('br_rm'); ?>"><?php _e('Miete mich','br'); ?></a>
			                <?php if(get_post_meta($post->ID, 'vermietung_pdf_id', true)!='') {
			                	echo '&nbsp;&nbsp;<a class="btn btn-white" target="_blank" href="'.wp_get_attachment_url(get_post_meta($post->ID, 'vermietung_pdf_id', true)).'">'.__('Preisliste','br').'</a>';
			                } ?>
			            </p>
			        </div>
			    </div></li>
    		<?php
    	}
    	echo '<div style="clear:both;"></div></ul>';
    ?>
	<script type="text/javascript">
		$(function(){
			$('ul#bikesport_rental li .inner').each(function(){
				if($( window ).width()>=mobileVw){
					$(this).hover(function(){
						$(this).addClass('active');
					},function(){
						$(this).removeClass('active');
					});
				}else{
					$(this).addClass('active');
				}
			});
		});
	</script>
    <?php
	$html=ob_get_contents();
	ob_end_clean();
	return $html;
}
?>