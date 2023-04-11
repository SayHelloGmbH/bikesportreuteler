<?php 
function vtl_theme_setup(){

    include('actions.php');
	include('actions_posttypes.php');
    include('filters.php');

    add_action('init', 'vtlt_register_menus' );
    add_action('admin_footer', 'vtlt_admin_footer_function'); 

    add_filter('language_attributes', 'vtlt_add_opengraph_doctype');
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');

    // PostType Generals 
    add_action( 'add_meta_boxes', 'general_theme_meta_box' );
    add_action( 'save_post', 'general_theme_meta_box_save' );

    // C Grid
    add_action('the_content','vtlcgrid_wrap_content');
    add_shortcode( 'tab', 'tab_func' );
    function tab_func( $atts, $content = null ) {
        $id=$atts[0];
        $last='';
        if(isset($atts[1])){$last=$atts[1];}

        return '</div><div class="c_grid '.$id.'">'.do_shortcode($content);
    }
    add_action('init', 'add_c_grid_shortcodes');
    include('c_grid/c_grid_tinymce.php');

    // Add image sizes
    global $responsive_images_breakpoints, $responsive_images_ratios;
    foreach($responsive_images_ratios as $r){
        foreach($responsive_images_breakpoints as $key=>$width){
            $height = 1000000000;$crop = false;
            if($r!='org'){
                $ratio_val = explode('x',$r);
                $height = ($width/$ratio_val[0])*$ratio_val[1];
                $crop = true;
            }
            add_image_size( $r.'_'.$key, $width, $height, $crop );
        }
    }

    // Default Scripts
    add_action( 'wp_enqueue_scripts', 'vtl_theme_scripts' );
    function vtl_theme_scripts() {
        wp_enqueue_script( 'verge', get_template_directory_uri() . '/vtl_theme/assets/verge.js', array('jquery'), '1.9.1', true );
        wp_enqueue_script( 'modernizr', get_template_directory_uri() . '/vtl_theme/assets/modernizr.js', array('jquery'), '2.8.3', true );
        
        wp_enqueue_style( 'vtl-c-grid',  get_template_directory_uri() . '/vtl_theme/c_grid/c_grid.css');
        wp_enqueue_style( 'reset_style', get_template_directory_uri() . '/vtl_theme/assets/reset.css');
        
        wp_enqueue_style( 'bikesportreuteler-2023-gallery', get_template_directory_uri() . '/css2023/gallery.css');
    }

    add_action( 'admin_enqueue_scripts', 'vtl_theme_admin_style' );
    function vtl_theme_admin_style() {
        wp_register_style( 'vtl_theme_default_admin_css', get_template_directory_uri() . '/vtl_theme/assets/admin-styles.css', false, '1.0.0' );
        wp_enqueue_style( 'vtl_theme_default_admin_css' );
        wp_register_style( 'vtl_theme_admin_css', get_template_directory_uri() . '/css/admin-style.css', false, '1.0.0' );
        wp_enqueue_style( 'vtl_theme_admin_css' );
    }

    function add_admin_editor_style() {
        add_editor_style( 'css/admin-editor-style.css' );
    }
    add_action( 'admin_init', 'add_admin_editor_style' );

    add_theme_support( 'post-thumbnails' );

    if(get_option('timezone_string')!=''){
        date_default_timezone_set(get_option('timezone_string'));
    }

    add_filter('the_content', 'vtlt_check_coming_soon' );
    add_filter('upload_mimes', 'vtlt_mime_types');

    //-----------------------
    //----ERROR LOG----------
    //-----------------------

    include('inc_errorlog.php');

    add_action('after_switch_theme', 'vtlt_add_error_log');
    add_action('admin_menu', 'show_errorlog_func_menu');
    add_action( 'wp_ajax_vtlt_get_error_logs', 'vtlt_get_error_logs_callback' );

    //-----------------------
    //----VTL SUPPORT--------
    //-----------------------

    include('inc_vtlsupport.php');
    add_action('wp_dashboard_setup', 'vtlt_sup_dbw_func' );
    
}
