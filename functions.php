<?php

define('THEME_NAME' , 'Bikesport Reuteler');
define('dm' , 'br');
define('dmf' , dm.'f');
define('GENERAL_ERROR', __('Es ist ein unerwarteter Fehler aufgetreten' , dmf));

load_theme_textdomain(dmf,TEMPLATEPATH.'/languages');

// THEME SETTINGS

// responsive images
$responsive_images_ratios = array('org','3x2','5x4','5x2');
$responsive_images_breakpoints = array('window'=>1600,'page'=>1200,'large'=>700,'medium'=>500,'small'=>350);

// menus
$vtlt_menus = array(
    'main'=>__('Main Menu',dm)
);

// vtl abstract
$vtlt_abstract_post_types = array('page','post');
$vtlt_abstract_designation = __('Quote', dm);

// vtl support
$vtlt_sup = array(
    'name'  => 'Nico Martin - vir2al websolutions',
    'email' => 'nico@vir2al.ch',
    'doc'   => 'https://drive.google.com/file/d/0B2Xcnt0SUjXaVkdzUGpGZXJJT3M/'
);

// DEFAULT THEME SETUP

include('vtl_theme/funcs.php');

add_action( 'after_setup_theme', 'vtl_theme_setup' );
include('vtl_theme/setup.php');

// CUSTOM THEME SETUP

add_action( 'after_setup_theme', 'vtl_custom_setup' );
function vtl_custom_setup(){

    include('inc/settings.php');
    add_action('admin_menu', 'vtlt_register_settings_pages');

    // marken
    include('inc/pt_br_brands.php');
    add_action( 'init', 'register_br_brands' );
    add_action( 'add_meta_boxes', 'br_brands_meta_box' );
    add_action( 'save_post', 'br_brands_meta_box_save' );

    // vermietung
    include('inc/pt_br_vermietung.php');
    add_action( 'init', 'register_br_vermietung' );
    add_action( 'add_meta_boxes', 'br_vermietung_meta_box' );
    add_action( 'save_post', 'br_vermietung_meta_box_save' );

    include('inc/shortcodes.php');
    add_shortcode( 'br_produktuebersicht', 'br_produktuebersicht_func' );
    add_shortcode( 'br_vermietung', 'br_vermietung_func' );

    include('inc/ajax.php');
    add_action( 'wp_ajax_br_get_rentme', 'br_get_rentme_func' );
    add_action( 'wp_ajax_nopriv_br_get_rentme', 'br_get_rentme_func' ); 

    add_action( 'wp_ajax_br_send_rentme', 'br_send_rentme_func' );
    add_action( 'wp_ajax_nopriv_br_send_rentme', 'br_send_rentme_func' ); 

    add_action( 'wp_ajax_br_contact_form_send', 'br_contact_form_send_func' );
    add_action( 'wp_ajax_nopriv_br_contact_form_send', 'br_contact_form_send_func' ); 

    include('inc/ajax_facebook.php');
    add_action( 'wp_ajax_br_get_fb_news', 'br_get_fb_news_func' );
    add_action( 'wp_ajax_nopriv_br_get_fb_news', 'br_get_fb_news_func' ); 

    include('inc/widgets.php');
    //register_sidebar(array('name' => 'Home Angebot','id'=> 'home_angebot','before_widget' => '<div class="col-md-4 col-xs-12"><div class="front_angebot tab">','after_widget' => '</div></div>','before_title' => '<h3>','after_title' => '</h3>'));
    register_sidebar(array('name' => 'General Sidebar','id'=> 'general_side','before_widget' => '<div class="sidebar__widget">','after_widget' => '</div>','before_title' => '<h3>','after_title' => '</h3>'));
    add_action( 'widgets_init', 'br_register_widgets' );
    
    add_action( 'wp_enqueue_scripts', 'vtlt_scripts' );
    function vtlt_scripts() {

        $tdir = get_template_directory_uri();
        wp_deregister_script('jquery');
        wp_enqueue_script( 'jquery', $tdir.'/js/jquery-2.2.0.min.js', array(), '2.2.0', false );

        wp_enqueue_script( dm.'_main', $tdir.'/js/main.js', array('jquery'), '1.0.0', true );     
        
        wp_enqueue_script( 'jquery-fancybox', get_template_directory_uri() . '/plugins/fancybox/jquery.fancybox.js', array('jquery'), '3.0.0', true );
        wp_enqueue_script( 'jquery-bkgimgslider', get_template_directory_uri() . '/plugins/bkgimgslider/jquery.bkgimgslider.js', array('jquery'), '1.0.0', true );
        
        wp_enqueue_style( 'theme_style', get_template_directory_uri() . '/style.css', array('icons','fonts'), wp_get_theme()->get('Version'));
        wp_enqueue_style( 'fonts', get_template_directory_uri() . '/css/fonts.css' ,1);        
        wp_enqueue_style( 'icons', get_template_directory_uri() . '/css/icons/icons.css' ,1);
        wp_enqueue_style( 'css-fancybox', get_template_directory_uri() . '/plugins/fancybox/jquery.fancybox.css' );
        wp_enqueue_style( 'jquery-bkgimgslider', get_template_directory_uri() . '/plugins/bkgimgslider/jquery.bkgimgslider.css');
    }

    include('inc/funcs.php');
    add_action( 'wp_head', 'vtlt_insert_meta_in_head', 5 );
    add_filter( 'post_gallery', 'vtlt_post_gallery', 10, 2);

    add_action('wp_head','vtlt_js_vars');
    function vtlt_js_vars() {
        $output='<script>var ajaxurl = \''.admin_url('admin-ajax.php').'\'; var generalerror = \''.GENERAL_ERROR.'\';</script>';
        echo $output;
    }

}

?>