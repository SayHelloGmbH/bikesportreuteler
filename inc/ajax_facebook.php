<?php 

function br_get_fb_news_func(){
	if (!wp_verify_nonce($_POST['nonce'], 'br_news_oew')){
		
		echo vtlt_error('','wrong nonce');exit();
	
	}

	echo display_smf();exit();
}

function display_smf() {

    $options_necessary = array(
        'FB_App_ID'     =>  get_option(dm.'_fb_appid'),
        'FB_App_Secret' =>  get_option(dm.'_fb_secret'),
        'FB_Page_ID' =>  get_option(dm.'_fb_pageid')
    );

    // Check if necessary options are given
    foreach($options_necessary as $key=>$val){
        if($val==''){
            return vtlt_error('','Error: Option not set: '.$key);
        }
    }


    $options = array(
        'count'		=> (intval(get_option(dm.'_fb_count'))!=''?intval(get_option(dm.'_fb_count')):10),
        'cachetime'	=> (intval(get_option(dm.'_fb_cachetime'))!=''?intval(get_option(dm.'_fb_cachetime')):300)
    );

    $options = array_merge($options,$options_necessary);

    $options['FB_Access_Token'] = $options['FB_App_ID'].'|'.$options['FB_App_Secret'];

    //Is it SSL?
    $options['smf_ssl'] = '';
    if (is_ssl()){
    	$options['smf_ssl'] = '&return_ssl_resources=true';
    }

    $feed_cache = 'fb_cache/'.$options['FB_Page_ID'].'.json';
     
    //smf_rebuild_cache($options,$feed_cache);  
    // Create new chache if necessary
    if(!file_exists(wp_upload_dir()['basedir'].'/'.$feed_cache)){ 
    	// always rebuild caches if no cache exists
        smf_rebuild_cache($options,$feed_cache);
    }elseif(filemtime(wp_upload_dir()['basedir'].'/'.$feed_cache) < (time() - $options['cachetime'])){
        
        smf_rebuild_cache($options,$feed_cache);
    }

    $datas = json_decode(smf_fetchUrl(wp_upload_dir()['baseurl'].'/'.$feed_cache),true);

    ob_start();
    if(!is_array($datas)){
        return vtlt_error('','json not loaded: '.smf_fetchUrl(wp_upload_dir()['baseurl'].'/'.$feed_cache));
    }
    foreach($datas as $key=>$data){   
        ?>
        <div id="<?php echo $key; ?>" class="msf_single_post <?php echo $data['source']; ?>">
            <div class="msf_head">
                <div class="msf_overlay" style="<?php echo ($data['profile']['cover']!=''?'background-image:url(\''.$data['profile']['cover'].'\');':''); ?>"></div>
                <a class="msf_profile nofancy" href="<?php echo $data['profile']['link']; ?>" target="_blank"><img src="<?php echo $data['profile']['bild']; ?>"/></a>
                <h4><a href="<?php echo $data['profile']['link']; ?>" target="_blank"><?php echo $data['profile']['name']; ?></a></h4>
                <p><?php echo smf_time_elapsed_string($data['post']['date']); ?> <?php _e('via',dmf); ?> <a href="<?php echo $data['post']['link']; ?>" target="_blank"><?php echo $data['source']; ?></a></p>
            </div>
            <div class="msf_content">
                <p><?php echo $data['post']['content']; ?></p>
                <p class="additional <?php echo $data['post']['type']; ?>"><?php echo $data['post']['additional']; ?></p>
            </div>
        </div>
        <?php
    }
    $html=ob_get_contents();
    ob_end_clean();

    return $html;
}

function smf_rebuild_cache($options,$feed_cache) {

    //CREATE FB FEED
    $fbid = $options['FB_Page_ID'];

    $smf_profile_json_url = 'https://graph.facebook.com/v2.3/' . $fbid . '/?fields=name,id,cover,link&access_token=' . $options['FB_Access_Token'] . '&locale=de_DE'. $options['smf_ssl'];
    $smf_posts_json_url = 'https://graph.facebook.com/v2.3/' . $fbid . '/posts?fields=id,from,message,story,picture,full_picture,link,source,name,caption,description,type,object_id,created_time&access_token=' . $options['FB_Access_Token'] . '&limit=' . $options['count'] . '&locale=de_DE'.$options['smf_ssl'];


    $profile_json   = json_decode(smf_fetchUrl($smf_profile_json_url), true);
    $posts_json     = json_decode(smf_fetchUrl($smf_posts_json_url), true);

    $posts = array();
    foreach($posts_json['data'] as $data){

        $post_time  = strtotime($data['created_time']);
        $post_id    = $data['id'];
        $post_key   = $post_time.'_'.$post_id;

        $posts[$post_key]['source']            =   'facebook';

        $posts[$post_key]['profile']['name']   =   $profile_json['name'];
        $posts[$post_key]['profile']['link']   =   $profile_json['link'];
        $posts[$post_key]['profile']['bild']   =   'https://graph.facebook.com/'.$profile_json['id'].'/picture?type=large';
        $posts[$post_key]['profile']['cover']  =   $profile_json['cover']['source'];

        $posts[$post_key]['post']['type']      =   $data['type'];
        $posts[$post_key]['post']['date']      =   $post_time;  
        $posts[$post_key]['post']['id']        =   $data['id'];

        $posts[$post_key]['post']['link']      =   '';
        if(isset($data['link']) && $data['link']!='' && $data['link']!=NULL){$posts[$post_key]['post']['link'] = $data['link'];}

        $fb_story='';
        if(isset($data['story']) && $data['story']!='' && $data['story']!=NULL){$fb_story =  '<span class="story">'.$data['story'].'</span>';}
        $fb_message='';
        if(isset($data['message']) && $data['message']!='' && $data['message']!=NULL){$fb_message =  $data['message'];}

        $posts[$post_key]['post']['content']   =   $fb_story.$fb_message;
        
        //LINK
        if($data['type']=='link'){

            $posts[$post_key]['post']['additional'] =   '<a class="nofancy add" target="_blank" href="'.$data['link'].'">';

            if(isset($data['full_picture'])){
                $posts[$post_key]['post']['additional']    .=   '<span class="smf_img"><img src="'.$data['full_picture'].'"/><span class="smf_img_overlay_hover"><i class="fa fa-external-link"></i></span></span>';
            }
            @$posts[$post_key]['post']['additional']    .=  '<span class="title">'.$data['name'].'</span>';
            if(isset($data['description'])){
                $posts[$post_key]['post']['additional']    .=   $data['description'];  
            }

            $posts[$post_key]['post']['additional'] .=  '</a>';

        }

        //Video
        if($data['type']=='video'){

            $posts[$post_key]['post']['additional'] =   '<a class="nofancy add" target="_blank" href="'.$data['link'].'">';

            if(isset($data['full_picture'])){
                $posts[$post_key]['post']['additional']    .=   '<span class="smf_img"><img src="'.$data['full_picture'].'"/><span class="smf_img_overlay"><i class="fa fa-play"></i></span></span>';
            }
            @$posts[$post_key]['post']['additional']    .=  '<span class="title">'.$data['name'].'</span>';
            if(isset($data['description'])){
                $posts[$post_key]['post']['additional']    .=   $data['description'];  
            }

            $posts[$post_key]['post']['additional'] .=  '</a>';

        }

        //FOTO
        if($data['type']=='photo'){
            $posts[$post_key]['post']['additional'] =   '<a class="fancy_img add" href="'.$data['full_picture'].'"><span class="smf_img"><img src="'.$data['full_picture'].'"/><span class="smf_img_overlay_hover"><i class="fa fa-arrows-alt"></i></span></span></a>';
        }

        //EVENT
        if($data['type']=='event'){

            $posts[$post_key]['post']['additional'] =   '<a class="nofancy add" target="_blank" href="'.$data['link'].'">';

            if(isset($data['full_picture'])){
                $posts[$post_key]['post']['additional']    .=   '<span class="smf_img"><img src="'.$data['full_picture'].'"/><span class="smf_img_overlay_hover"><i class="fa fa-external-link"></i></span></span>';
            }
            @$posts[$post_key]['post']['additional']    .=  '<span class="title">'.$data['name'].'</span>';
            if(isset($data['description'])){
                $posts[$post_key]['post']['additional']    .=   $data['description'];  
            }

            $posts[$post_key]['post']['additional'] .=  '</a>';

        }

        //STATUS
        if($data['type']=='status'){
            $posts[$post_key]['post']['additional'] =   '';
        }
    }

    $cache_data = json_encode((object)$posts);
    file_put_contents(wp_upload_dir()['basedir'].'/'.$feed_cache, $cache_data);
}

function smf_fetchUrl($url){
    //Can we use cURL?
    if(is_callable('curl_init')){
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT']);
        curl_setopt($ch, CURLOPT_ENCODING, 'gzip,deflate,sdch');

        $feedData = curl_exec($ch);
        curl_close($ch);
    //If not then use file_get_contents
    } elseif ( (ini_get('allow_url_fopen') == 1 || ini_get('allow_url_fopen') === TRUE ) && in_array('https', stream_get_wrappers()) ) {
        $feedData = @file_get_contents($url);
    //Or else use the WP HTTP API
    } else {
        $request = new WP_Http;
        $response = $request->request($url, array('timeout' => 60, 'sslverify' => false));
        if( is_wp_error( $response ) ) {
            //Don't display an error, just use the Server config Error Reference message
            $FBdata = null;
        } else {
            $feedData = wp_remote_retrieve_body($response);
        }
    }
    
    return $feedData;
}

function smf_time_elapsed_string($ptime){

    $etime = time() - $ptime;

    if ($etime < 60){
        return __('gerade eben',dmf);
    }

    $a = array( 365 * 24 * 60 * 60  =>  __('Jahren',dmf),
                 30 * 24 * 60 * 60  =>  __('Monaten',dmf),
                  7 * 24 * 60 * 60  =>  __('Wochen',dmf),
                      24 * 60 * 60  =>  __('Tagen',dmf),
                           60 * 60  =>  __('Stunden',dmf),
                                60  =>  __('Minuten',dmf),
                                 1  =>  __('Sekunden',dmf)
                );
    $a_single = array( __('Jahren',dmf)     => __('letztes Jahr',dmf),
                       __('Monaten',dmf)    => __('letzten Monat',dmf),
                       __('Wochen',dmf)     => __('letzte Woche',dmf),
                       __('Tagen',dmf)      => __('gestern',dmf),
                       __('Stunden',dmf)    => __('vor einer Stunde',dmf),
                       __('Minuten',dmf)    => __('vor einer Minute',dmf),
                       __('Sekunden',dmf)   => __('vor einer Sekunde',dmf)
                );

    foreach ($a as $secs => $str){
        $d = $etime / $secs;
        if ($d >= 1){
            $r = round($d);
            if($r==1){
                return $a_single[$str];
            }else{
              return sprintf(__('vor %1s %2s',dmf),$r, $str);
            }
        }
    }
}

?>