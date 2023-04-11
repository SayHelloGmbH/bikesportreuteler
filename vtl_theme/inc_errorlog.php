<?php 

function vtlt_add_error_log(){
    global $wpdb;
    $create_table_query = "
        CREATE TABLE IF NOT EXISTS `{$wpdb->prefix}vtlt_error_log` ( 
            `ID` BIGINT NOT NULL AUTO_INCREMENT , 
            `generated` DATETIME NOT NULL , 
            `ip` VARCHAR(100) NOT NULL , 
            `user_ID` BIGINT NOT NULL , 
            `shown_error` TEXT NOT NULL , 
            `error` LONGTEXT NOT NULL , 
            PRIMARY KEY (`ID`)) ENGINE = InnoDB;
    ";
    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta( $create_table_query );
}

function show_errorlog_func_menu(){
    add_options_page(__('Error Log',dm), __('Error Log',dm), 'activate_plugins', 'errorlog', 'show_errorlog_func');
}

function show_errorlog_func(){
    ob_start();
    ?>
    <?php add_thickbox(); ?>
    <div id="wpbody-content">
        <div class="wrap">
            <h1><?php _e('Error Log',dm); ?><br></h1>
            <form id="filter_settings">
                <div class="tablenav top">
                    <div class="">
                        <label><?php _e('Zeitraum',dmf); ?>:</label>
                        <select name="month" id="month">
                            <option value="0">--</option>
                            <?php foreach(range(1,12) as $month){
                                echo '<option value="'.$month.'">'.str_pad($month,2,'0', STR_PAD_LEFT).'</option>';
                            } ?>
                        </select><select name="year" id="year">
                            <?php 
                            global $wpdb; $first_year=$wpdb->get_var( "SELECT YEAR(post_date) FROM $wpdb->posts ORDER BY ID asc" );
                            foreach(range(date('Y'),$first_year) as $year){
                                echo '<option value="'.$year.'" '.(date('Y')==$year?'selected':'').'>'.$year.'</option>';
                            } ?>
                        </select>&nbsp;&nbsp;&nbsp;&nbsp;
                        <label for="count"><?php _e('Einträge pro Seite',dm); ?>: </label>
                        <select name="count" id="count">
                            <option val="20">20</option>
                            <option val="50">50</option>
                            <option val="100">100</option>
                        </select>&nbsp;
                        <label for="page"><?php _e('Seite',dm); ?>: </label>
                        <select name="page" id="page">
                            <option val="1">1</option>
                        </select>
                    </div>
                </div>
            </form>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('ErrorCode',dm); ?></th>
                        <th><?php _e('Datum',dm); ?></th>
                        <th><?php _e('ip',dm); ?></th>
                        <th><?php _e('user_ID',dm); ?></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="errorlog_results">
                </tbody>
            </table>
            <script>
                jQuery(function(){
                    get_error_logs();
                    jQuery('form#filter_settings').find('input, select').each(function(){
                        jQuery(this).change(function(){
                            get_error_logs();
                        });
                    });
                });
                function get_error_logs(){

                    jQuery('#errorlog_results').html('<tr><td colspan="5"><p style="text-align:center"><?php _e('laden..'); ?></p></td></tr>');

                    jQuery.ajax({
                        url:  '<?php echo admin_url('admin-ajax.php'); ?>',
                        type: "POST",
                        dataType: 'json',
                        data: jQuery('form#filter_settings').serialize()+'&action=vtlt_get_error_logs&nonce=<?php echo wp_create_nonce('vtlt_get_error_log_he7qwss'); ?>'
                    }).done(function(data) {

                        if(data['type']=='success'){

                            var toappend = data['message'];
                            jQuery('form#filter_settings select#page').html('');
                            for (var i = 1; i <= data['add']['pages']; i++) {
                                var selected = '';
                                if(i==data['add']['curr_page']){
                                    var selected = 'selected';
                                }
                                jQuery('form#filter_settings select#page').append('<option value="'+i+'" '+selected+'>'+i+'</option>');
                            }
                            
                        }else{

                            if(data['message']!=null){
                                var error_msg = data['message'];
                            }else{
                                var error_msg = '<?php echo GENERAL_ERROR; ?>';
                            }
                            var toappend = '<tr><td colspan="5"><p style="text-align:center">'+error_msg+'</p></td></tr>';
                        
                        }

                        jQuery('#errorlog_results').fadeOut(200,function(){
                            jQuery('#errorlog_results').html('');
                            jQuery('#errorlog_results').append(toappend);
                            jQuery('#errorlog_results').fadeIn(200,function(){
                                init_after_productload();
                            });
                        });
                    });
                }
                function init_after_productload(){
                    
                }
            </script>
            <h1><br><?php _e('Server Settings',dm); ?><br></h1>
            <table id="error_troubleshoot" class="wp-list-table widefat fixed striped">
                <?php global $wpdb; $server_settings = array(
                    'phpversion' => array(
                        'title'     => 'PHP Version',
                        'optimal'   => '7.0.0',
                        'value'     => phpversion(),
                        'status'    => (version_compare(phpversion(), '7.0.0') >= 0?1:0)  
                    ),
                    'mysqlversion' => array(
                        'title'     => 'MySQL Version',
                        'optimal'   => '5.5.0',
                        'value'     => $wpdb->db_version(),
                        'status'    => (version_compare($wpdb->db_version(), '5.5.0') >= 0?1:0)  
                    ),
                    'php_max_execution_time' => array(
                        'title'     => 'PHP max_execution_time',
                        'optimal'   => '60',
                        'value'     => ini_get('max_execution_time'),
                        'status'    => (ini_get('max_execution_time') >= 60?1:0)  
                    ),
                    'php_upload_max_filesize' => array(
                        'title'     => 'PHP upload_max_filesize',
                        'optimal'   => '64M',
                        'value'     => ini_get('upload_max_filesize'),
                        'status'    => (intval(ini_get('upload_max_filesize')) >= 64?1:0)  
                    ),
                    'php_memory_limit' => array(
                        'title'     => 'PHP Memory Limit',
                        'optimal'   => '256M',
                        'value'     => ini_get('memory_limit'),
                        'status'    => (intval(ini_get('memory_limit')) >= 256?1:0)  
                    ),
                    'server_space' => array(
                        'title'     => 'Freier Speicherplatz',
                        'optimal'   => '> 1GB',
                        'value'     => vtlt_convert_byites_to('GB',disk_free_space('/')).' (von '.vtlt_convert_byites_to('GB',disk_total_space('/')).')',
                        'status'    => (disk_free_space('/')>=1000000?1:0)  
                    ),
                ); ?>
                <thead>
                    <tr>
                        <th><?php _e('Einstellung',dm); ?></th>
                        <th><?php _e('Optimal',dm); ?></th>
                        <th><?php _e('Wert',dm); ?></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($server_settings as $key=>$values){
                    echo '<tr>';
                    echo '<td>'.$values['title'].'</td>';
                    echo '<td>'.$values['optimal'].'</td>';
                    echo '<td>'.$values['value'].'</td>';
                    echo '<td class="status">'.($values['status']==1?'<span class="good">OK</span>':'<span class="bad">Achtung</span>').'</td>';
                    echo '</tr>';
                } ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
    $html=ob_get_contents();
    ob_end_flush();
    return $html;
}

function vtlt_get_error_logs_callback(){
    if(!check_ajax_referer( 'vtlt_get_error_log_he7qwss', 'nonce' ) || !isset($_POST['month']) || !isset($_POST['year']) || !isset($_POST['count']) || !isset($_POST['page'])){
        exit_ajax('error',GENERAL_ERROR);
    }

    $html='';

    $month=intval($_POST['month']);
    $year=intval($_POST['year']);
    $count=intval($_POST['count']);
    $page=intval($_POST['page']);

    $wpdb_args = array();
    $wpdb_args[]='YEAR(generated)='.$year;
    if($month!=0){
        $wpdb_args[]='MONTH(generated)='.$month;
    }

    $errorlogs=array();

    global $wpdb;
    $sql='SELECT * FROM '.$wpdb->prefix.'vtlt_error_log WHERE '.implode(' AND ',$wpdb_args).' ORDER BY ID desc LIMIT '.$count.' OFFSET '.($page-1)*$count;
    $errorlogs = $wpdb->get_results($sql);

    $all_logs=$wpdb->get_var( 'SELECT COUNT(*) FROM '.$wpdb->prefix.'vtlt_error_log WHERE '.implode(' AND ',$wpdb_args));

    $pages=ceil($all_logs/$count);
    
    /*$html .= '<tr>';
    $html .= '<td colspan="5"><small>'.$sql.'</small></td>';
    $html .= '</tr>';*/
    if(empty($errorlogs)){
        $html .= '<tr>';
        $html .= '<td colspan="5"><p style="text-align:center">'.__('Zu diesen Kriterien wurden keine Logs gefunden',dm).'</p></td>';
        $html .= '</tr>';
    }else{
        foreach($errorlogs as $errorlog){
            $date = new DateTime($errorlog->generated);
            $timestamp = $date->getTimestamp();
            $html .= '<tr>';
            $html .= '<td>'.$errorlog->ID.'</td>';
            $html .= '<td>'.date('d.m.Y H:i',$timestamp).'</td>';
            $html .= '<td>'.$errorlog->ip.'</td>';
            $html .= '<td>'.$errorlog->user_ID.'</td>';
            $html .= '<td><a href="#TB_inline?width=600&height=550&inlineId=error_'.$errorlog->ID.'" class="thickbox">'.__('Fehler anzeigen',dmf).'</a><div id="error_'.$errorlog->ID.'" style="display:none"><p>';
            ob_start();
            print_r(json_decode($errorlog->error));
            $html .= '<pre>'.ob_get_contents().'</pre>';
            ob_end_clean();
            $html .= '</p></div></td>';
            $html .= '</tr>';
        }
    }
    exit_ajax('success',$html,array('pages'=>$pages,'curr_page'=>$page));
}

?>