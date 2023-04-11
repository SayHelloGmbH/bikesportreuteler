<?php 
function add_c_grid_shortcodes() {
    if ( current_user_can('edit_posts') &&  current_user_can('edit_pages') ){

        add_filter('mce_external_plugins', 'add_plugin_one');
        add_filter('mce_buttons_3', 'register_one');

        add_filter('mce_external_plugins', 'add_plugin_onehalf');
        add_filter('mce_buttons_3', 'register_onehalf');

        add_filter('mce_external_plugins', 'add_plugin_onethird');
        add_filter('mce_buttons_3', 'register_onethird');

        add_filter('mce_external_plugins', 'add_plugin_twothird');
        add_filter('mce_buttons_3', 'register_twothird');

        add_filter('mce_external_plugins', 'add_plugin_onefourth');
        add_filter('mce_buttons_3', 'register_onefourth');

        add_filter('mce_external_plugins', 'add_plugin_threefourth');
        add_filter('mce_buttons_3', 'register_threefourth');

    }
}

function register_one($buttons) {
   array_push($buttons, "one");
   return $buttons;
}
function add_plugin_one($plugin_array) {
   $plugin_array['one'] = get_template_directory_uri().'/vtl_theme/c_grid/c_grid.js' ; 
   return $plugin_array;
}

function register_onehalf($buttons) {
   array_push($buttons, "onehalf");
   return $buttons;
}
function add_plugin_onehalf($plugin_array) {
   $plugin_array['onehalf'] = get_template_directory_uri().'/vtl_theme/c_grid/c_grid.js';
   return $plugin_array;
}

function register_onethird($buttons) {
   array_push($buttons, "onethird");
   return $buttons;
}
function add_plugin_onethird($plugin_array) {
   $plugin_array['onethird'] = get_template_directory_uri().'/vtl_theme/c_grid/c_grid.js';
   return $plugin_array;
}

function register_twothird($buttons) {
   array_push($buttons, "twothird");
   return $buttons;
}
function add_plugin_twothird($plugin_array) {
   $plugin_array['twothird'] = get_template_directory_uri().'/vtl_theme/c_grid/c_grid.js';
   return $plugin_array;
}

function register_onefourth($buttons) {
   array_push($buttons, "onefourth");
   return $buttons;
}
function add_plugin_onefourth($plugin_array) {
   $plugin_array['onefourth'] = get_template_directory_uri().'/vtl_theme/c_grid/c_grid.js';
   return $plugin_array;
}

function register_threefourth($buttons) {
   array_push($buttons, "threefourth");
   return $buttons;
}
function add_plugin_threefourth($plugin_array) {
   $plugin_array['threefourth'] = get_template_directory_uri().'/vtl_theme/c_grid/c_grid.js';
   return $plugin_array;
}
?>