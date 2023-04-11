<?php 
// vtlt_add_opengraph_doctype($output)
// vtlt_check_coming_soon($content)
// vtlt_mime_types($mimes)

function vtlt_add_opengraph_doctype( $output ) {
    return $output . ' xmlns:og="http://opengraphprotocol.org/schema/" xmlns:fb="http://www.facebook.com/2008/fbml"';
}

function vtlt_check_coming_soon($content){
    return ($content==''?'<p>Coming soon..</p>':$content);
}

function vtlt_mime_types($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}

?>