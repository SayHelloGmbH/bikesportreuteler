<?php
function register_br_brands() {
    register_post_type( 'br_brands',
        array(
            'labels' => array(
                'name' => __( 'Marken' ,dm),
                'singular_name' => __( 'Marke',dm)
            ),
            'menu_icon'=>'dashicons-networking',
            'public' => true,
            'has_archive' => false,
            'supports'    => array( 'title', 'thumbnail' ),
            'exclude_from_search'=>true,
            'rewrite' => array('slug'=>'brands')
        )
    );

    register_taxonomy(
        'br_brands_cat',
        'br_brands',
        array(
            'label' => __('Brand Kategorie',dm),
            'rewrite' => array( 'slug' => 'brandcat' ),
            'hierarchical' => true,
        )
    );
}

function br_brands_meta_box(){
    add_meta_box( 'br_marken_link', 'Link', 'br_marken_meta_box_func', 'br_brands');
}


function br_marken_meta_box_func( $post ){
    $value = get_post_meta( $post->ID, 'marken_link', true);
    echo '<input type="text" name="marken_link" value="'.$value.'" style="width:100%" placeholder="http://"/>';
    wp_nonce_field( 'br_marken_link_meta', 'br_marken_link_nonce' );
}


// SAVE
function br_brands_meta_box_save($post_id){
    
    if (!current_user_can( 'edit_posts', $post_id ) ){ return 'not permitted'; }

    if (isset( $_POST['br_marken_link_nonce'] ) && wp_verify_nonce($_POST['br_marken_link_nonce'],'br_marken_link_meta' )){
        update_post_meta( $post_id, 'marken_link', vtlt_convert_to_url($_POST['marken_link']));
    }
}

?>