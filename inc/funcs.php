<?php
// vtlt_insert_meta_in_head()
// vtlt_post_gallery($output, $attr)

function vtlt_insert_meta_in_head()
{

    $quote_option = dm . '_abstract';

    $front_id = get_option('page_on_front');
    $title = get_bloginfo('name') . ' - ' . get_bloginfo('description');

    if (get_post_meta($front_id, $quote_option, true) != '') {
        $description = get_post_meta($front_id, $quote_option, true);
    } else {
        $description = vtl_get_the_excerpt($front_id, 150, '');
    }

    $keywords = explode(',', get_option(dm . '_seo_keywords'));
    $type = 'website';
    $the_url = get_home_url();
    $image_id = get_option(dm . '_fbimg');

    if (!is_front_page() && (is_singular() || is_home())) {

        if (is_home()) {
            $pageid = get_option('page_for_posts');
        } else {
            $pageid = get_the_ID();
        }

        $title = get_the_title($pageid) . ' - ' . get_bloginfo('name');
        $the_url = get_the_permalink($pageid);

        if (get_post_meta($pageid, $quote_option, true) != '') {
            $description = get_post_meta($pageid, $quote_option, true);
        } else {
            $description = vtl_get_the_excerpt($pageid, 150, '');
        }
        $keywords = array_merge(explode(' ', $pageid), $keywords);

        if (has_post_thumbnail($pageid)) {
            $image_id = get_post_thumbnail_id($pageid);
        }

        if (is_single()) {
            $type = 'article';
            if (get_option('page_for_' . get_post_type()) != '') {
                $title = get_the_title($pageid) . ' - ' . get_the_title(get_option('page_for_' . get_post_type())) . ' - ' . get_bloginfo('name');
            }
        }
    } elseif (is_archive()) {

        if (is_category()) {

            $title = single_cat_title('', false) . ' - ' . get_bloginfo('name');
            $the_url = get_category_link(get_queried_object_id());
            $description = category_description();
        } elseif (is_tax()) {

            $title = single_term_title('', false) . ' - ' . get_bloginfo('name');
            $the_url = get_term_link(get_queried_object_id());
            $description = term_description();

            //}elseif(is_author()){

            //}elseif(is_tag()){

        } else {

            $posttype = get_query_var('post_type', 1);
            $posttype_object = get_post_type_object(get_query_var('post_type', 1));
            $the_url = get_post_type_archive_link($posttype);

            if (get_option('page_for_' . $posttype) != '') {
                $pageid = get_option('page_for_' . $posttype);
                $title = get_the_title($pageid) . ' - ' . get_bloginfo('name');
                if (get_post_meta($pageid, $quote_option, true) != '') {
                    $description = get_post_meta($pageid, $quote_option, true);
                } else {
                    $description = vtl_get_the_excerpt($pageid, 150, '');
                }
            } else {
                $title = $posttype_object->labels->name . ' - ' . get_bloginfo('name');
            }
        }

        // Bei jedem Projekt anders

    }

    $description = strip_tags($description);
    if ($fbdescription ?? '' === '') {
        $fbdescription = $description;
    }

?>
    <title><?php echo $title; ?></title>
    <meta name="description" content="<?php echo $description; ?>">
    <link rel="author" href="<?php echo get_option('vtlt_seo_author'); ?>" />
    <meta name="keywords" content="<?php echo implode(',', $keywords); ?>">

    <meta property="og:title" content="<?php echo $title; ?>" />
    <meta property="og:description" content="<?php echo $fbdescription; ?>" />
    <meta property="og:type" content="<?php echo $type; ?>" />
    <meta property="og:url" content="<?php echo $the_url; ?>" />
    <meta property="og:image" content="<?php echo wp_get_attachment_image_src($image_id, 'large')[0];  ?>" />

    <meta property="og:locale" content="<?php echo get_locale(); ?>">
    <meta property="og:site_name" content="<?php echo (get_option(dm . '_fb_sitename') != '' ? get_option(dm . '_fb_sitename') : $title); ?>">
    <?php if (get_option(dm . '_fb_publisher') != '') { ?>
        <meta property="article:publisher" content="<?php echo get_option(dm . '_fb_publisher'); ?>">
    <?php } ?>
    <?php if (get_option(dm . '_fb_author') != '') { ?>
        <meta property="article:author" content="<?php echo get_option(dm . '_fb_author'); ?>">
    <?php } ?>
    <?php if (get_option(dm . '_fb_admins') != '') { ?>
        <meta property="fb:admins" content="<?php echo get_option(dm . '_fb_admins'); ?>" />
    <?php } ?>
    <?php if (get_option(dm . '_fb_app_id') != '') { ?>
        <meta property="fb:app_id" content="<?php echo get_option(dm . '_fb_app_id'); ?>" />
    <?php } ?>

    <meta name="twitter:card" content="summary">
    <meta name="twitter:url" content="<?php echo $the_url; ?>">
    <meta name="twitter:title" content="<?php echo $title; ?>">
    <meta name="twitter:description" content="<?php echo $fbdescription; ?>">
    <meta name="twitter:image" content="<?php echo wp_get_attachment_image_src($image_id, 'large')[0];  ?>">

    <?php if (get_option(dm . '_tw_site') != '') { ?>
        <meta name="twitter:site" content="<?php echo get_option(dm . '_tw_site'); ?>">
    <?php } ?>
    <?php if (get_option(dm . '_tw_creator') != '') { ?>
        <meta name="twitter:creator" content="<?php echo get_option(dm . '_tw_creator'); ?>">
    <?php } ?>

<?php
}

function vtlt_post_gallery($output, $attr)
{
    global $post;

    if (isset($attr['orderby'])) {
        $attr['orderby'] = sanitize_sql_orderby($attr['orderby']);
        if (!$attr['orderby'])
            unset($attr['orderby']);
    }

    extract(shortcode_atts(array(
        'order' => 'ASC',
        'orderby' => 'menu_order ID',
        'id' => $post->ID,
        'itemtag' => 'dl',
        'icontag' => 'dt',
        'captiontag' => 'dd',
        'columns' => 3,
        'size' => 'thumbnail',
        'include' => '',
        'exclude' => ''
    ), $attr));

    $id = intval($id);
    if ('RAND' == $order) $orderby = 'none';

    if (!empty($include)) {
        $include = preg_replace('/[^0-9,]+/', '', $include);
        $_attachments = get_posts(array('include' => $include, 'post_status' => 'inherit', 'post_type' => 'attachment', 'post_mime_type' => 'image', 'order' => $order, 'orderby' => $orderby));

        $attachments = array();
        foreach ($_attachments as $key => $val) {
            $attachments[$val->ID] = $_attachments[$key];
        }
    }

    if (empty($attachments)) return '';

    $output = "<div class=\"gallery\"><div class=\"gallery__inner\">\n";
    foreach (array_keys($attachments) as $image_id) {
        $img = wp_get_attachment_image_src($image_id, 'thumbnail');
        $img_big = wp_get_attachment_image_src($image_id, 'large');

        if (empty($img) || empty($img_big)) {
            continue;
        }

        $output .= "<a class=\"fancy_gallery\" rel=\"gallery\" href=\"{$img_big[0]}\">\n";
        $output .= "<img src=\"{$img[0]}\" width=\"{$img[1]}\" height=\"{$img[2]}\" alt=\"\" />\n";
        $output .= "</a>\n";
    }

    $output .= "</div>\n";
    $output .= "</div>\n";

    return $output;
}
