<?php
function register_br_vermietung() {
    register_post_type( 'br_vermietung',
        array(
            'labels' => array(
                'name' => __( 'Rentals' ),
                'singular_name' => __( 'Rental' )
            ),
            'menu_icon'=>'dashicons-tickets',
            'public' => true,
            'has_archive' => true,
            'supports'    => array( 'title', 'editor', 'thumbnail' ),
            'exclude_from_search'=>true,
            'has_archive' => true,
            'rewrite' => array('slug'=>'rentals')
        )
    );
}

function br_vermietung_meta_box(){
    add_meta_box( 'br_vermietung_preis', 'Preisliste', 'br_vermietung_preis_meta_box_func', 'br_vermietung');
}


function br_vermietung_preis_meta_box_func( $post ){
    $value = get_post_meta( $post->ID, 'vermietung_pdf_id', true);
    echo '<input type="hidden" name="vermietung_pdf_id" value="'.$value.'" style="width:100%" id="vermietung_pdf_id"/>';
    echo '<p><span id="pdf_link">'.($value!=''?wp_get_attachment_url($value):'Kein Dokument ausgewählt').'</span>&nbsp;&nbsp;-&nbsp;&nbsp;<a onclick="addfile(\'vermietung_pdf_id\',\'pdf_link\');" style="cursor:pointer">Ändern</a> | <a onclick="remfile(\'vermietung_pdf_id\',\'pdf_link\');" style="cursor:pointer">Entfernen</a></p>';
    ?>
    <script type="text/javascript">
    var uploader;
    function addfile(id_input,link_put){
      //Extend the wp.media object
        uploader = wp.media.frames.file_frame = wp.media({
            title: 'Choose File',
            button: {
                text: 'Choose File'
            },
            multiple: false,
            editing_sidebar:true
        });

        //When a file is selected, grab the URL and set it as the text field's value
        uploader.on('select', function() {
            attachment = uploader.state().get('selection').first().toJSON();
            var furl = attachment['url'];
            var fid = attachment['id'];

            jQuery('#'+id_input).val(fid);
            jQuery('#'+link_put).html(furl);

        });

     //Open the uploader dialog
     uploader.open();
    }
    function remfile(id_input,link_put){
      jQuery('#'+id_input).val('');
      jQuery('#'+link_put).html('Kein Dokument ausgewählt');
    }
    </script>

    <?php
    wp_nonce_field( 'br_vermietung_pdf_meta', 'br_vermietung_pdf_nonce' );
}


// SAVE
function br_vermietung_meta_box_save($post_id){
    
    if (!current_user_can( 'edit_posts', $post_id ) ){ return 'not permitted'; }

    if (isset( $_POST['br_vermietung_pdf_nonce'] ) && wp_verify_nonce($_POST['br_vermietung_pdf_nonce'],'br_vermietung_pdf_meta' )){
        update_post_meta( $post_id, 'vermietung_pdf_id', intval($_POST['vermietung_pdf_id']));
    }
}

?>