<?php 

// vtlt_error($string_user='',$string_admin='')
// vtlt_error_user_ip();

function vtlt_error($string_user='',$string_admin=''){

    if(current_user_can('activate_plugins') && $string_admin!=''){
        $show_string = $string_admin;
    }elseif($string_user!=''){
        $show_string = $string_user;
    }else{
        $show_string = GENERAL_ERROR;
    }

    if($string_admin!=''){
        $save_string = $string_admin;
    }elseif($string_user!=''){
        $save_string = $string_user;
    }else{
        $save_string = '';
    }

    global $wpdb;
    $wpdb->insert( 
        $wpdb->prefix.'vtlt_error_log', 
        array( 
            'ip'            => vtlt_error_user_ip(), 
            'generated'     => date("Y-m-d H:i:s"),
            'user_ID'       => get_current_user_id(), 
            'shown_error'   => $save_string, 
            'error'         => json_encode(debug_backtrace())
        )
    );

    return $show_string.' ('.__('ErrorCode',dmf).': '.$wpdb->insert_id.')';
}

function vtlt_error_user_ip(){    
    switch(true){
        case (!empty($_SERVER['HTTP_X_REAL_IP'])) : return $_SERVER['HTTP_X_REAL_IP'];
        case (!empty($_SERVER['HTTP_CLIENT_IP'])) : return $_SERVER['HTTP_CLIENT_IP'];
        case (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) : return $_SERVER['HTTP_X_FORWARDED_FOR'];
        default : return $_SERVER['REMOTE_ADDR'];
    }
}

?>