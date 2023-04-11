<?php 
function general_theme_meta_box(){

    global $vtlt_abstract_post_types, $vtlt_abstract_designation;
    foreach ($vtlt_abstract_post_types as $type) {
        add_meta_box('meta_box_abstract',$vtlt_abstract_designation,'meta_box_abstract_func',$type);
    }

    add_meta_box('meta_box_is_archive',__( 'Check if is archive', dm ),'meta_box_is_archive_func','page');
}

function meta_box_abstract_func($post){
	$quote = get_post_meta($post->ID,dm.'_abstract',true);
	?>
	<textarea name="<?php echo dm.'_abstract'; ?>" id="vtl_abstract" class="qtr"><?php echo stripslashes($quote); ?></textarea>    
	<?php wp_nonce_field( 'mb_abstract_action', 'mb_abstract_nonce' ); ?>
	<?php
}

function meta_box_is_archive_func($post){
    ?>
    <script>
        jQuery(function($){
            $('#meta_box_is_archive').hide();
            <?php 
            foreach(get_post_types(array('_builtin'=>false)) as $pt){
                $post_type = get_post_type_object($pt);
                if($post_type->has_archive && get_option('page_for_'.$pt)==$post->ID){
                    ?>
                    if($('#editable-post-name').text()!='<?php echo $post->ID; ?>-vtl-alias'){
                        $('#edit-slug-box').append('<br><?php printf(__('Diese Seite dient als Archiv für "%1s". Der Slug sollte deshalb "%2s" sein',dm),'<b>'.$post_type->labels->name.'</b>',$post->ID.'-vtl-alias'); ?>')
                    }
                    $('#titlediv').append('<div class="notice notice-warning inline" style="margin-top:20px;"><p><?php printf(__('Du bearbeitest gerade die Seite, die als Übersicht über "%s" definiert wurde.',dm),'<b>'.$post_type->labels->name.'</b>'); ?></p></div>');
                    <?php
                } 
            }?>
        });
    </script>
    <?php
}

// SAVE

function general_theme_meta_box_save($post_id){
  
	if ( ! current_user_can( 'edit_posts', $post_id ) ){ return 'not permitted'; }

	if (isset( $_POST['mb_abstract_nonce'] ) && wp_verify_nonce($_POST['mb_abstract_nonce'],'mb_abstract_action' )){
		if(isset($_POST[dm.'_abstract']) && $_POST[dm.'_abstract']!=''){
			update_post_meta( $post_id, dm.'_abstract', addslashes($_POST[dm.'_abstract'])); 
		}  
	}
}

?>