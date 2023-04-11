<?php 
// vtlt_register_menus()
// vtlcgrid_wrap_content( $content )
// vtlt_admin_footer_function()

function vtlt_register_menus() {
	global $vtlt_menus;
	if(is_array($vtlt_menus)){
		register_nav_menus($vtlt_menus);
	}
}

function vtlcgrid_wrap_content( $content ){
    return '<div class="c_grid_container"><div class="c_grid one">'.$content.'</div></div>';
}

function vtlt_admin_footer_function(){
    global $my_admin_page;
    $screen = get_current_screen();
    if($screen->parent_file=='edit.php?post_type=page'){
    ?>
    <script>
    jQuery(function($){
        <?php 
        foreach(get_post_types(array('_builtin'=>false)) as $pt){
            $post_type = get_post_type_object($pt);
            if($post_type->has_archive){
                $pageid = get_option('page_for_'.$pt);
                echo "$('#post-$pageid td.title strong').append(' - <span class=\"post-state\">".$post_type->labels->name."-Seite</span>');";
            }
        } ?>
    });
    </script>
    <?php
    }
}
?>