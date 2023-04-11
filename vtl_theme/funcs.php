<?php

// vtlt_get_bodyclass() - creates a class based on the current query which should be implemented into the body
// vtl_get_the_excerpt($post_id,$size=55,$more='...') - creates a post excerpt based on the content and the excerpt
// get_responsive_attachment_image($attachment_id, $size, $icon = false, $attr = '') - better version of the get_attachment_image() with included srcset (works only with the vtl responsive images)
// vtlt_load_data_bkg_imgs($ratio,$id,$min='ims')
// exit_ajax($type,$msg,$add=array())
// vtlt_prepare_json($string) - prepares a value for json_encode();
// vtlt_convert_to_url($string);
// vtlt_convert_byites_to($convert_to,$bytes);
// vtl_v_mail($empfaenger,$absender,$betreff,$message) - creates a mail template

include( 'funcs_errorlog.php' );

function vtlt_get_bodyclass( $classes = '' ) {

	if ( is_array( $classes ) ) {
		$classes = $classes;
	} else {
		if ( $classes != '' ) {
			$classes_new[] = $classes;
			$classes       = $classes_new;
		} else {
			$classes = [];
		}
	}

	if ( is_user_logged_in() ) {
		$classes[] = 'logged-in';
	}

	if ( is_admin_bar_showing() ) {
		$classes[] = 'admin-bar';
	}

	if ( ! empty( $classes ) ) {
		$afterslug = ' ' . implode( ' ', $classes );
	} else {
		$afterslug = '';
	}

	//Pageslug

	if ( is_search() ) {

		return 'search' . $afterslug;

	}
	if ( is_404() ) {

		return '404' . $afterslug;

	}
	if ( is_singular() ) {

		$posttype = ( is_page() ? 'page' : get_query_var( 'post_type', 1 ) );
		if ( $posttype == '' ) {
			$posttype = 'post';
		}
		$post = get_post( get_the_ID() );

		return 'single_' . $posttype . ' ' . $posttype . '_' . $post->post_name . $afterslug;

	} elseif ( is_archive() ) {

		if ( is_category() ) {

			return 'category' . $afterslug;

		} elseif ( is_tax() ) {

			return 'taxonomy taxonomy_' . get_query_var( 'taxonomy' ) . $afterslug;

		} elseif ( is_author() ) {

			return 'author' . $afterslug;

		} elseif ( is_tag() ) {

			return 'tag' . $afterslug;

		} else {

			$posttype = get_query_var( 'post_type', 1 );

			return 'archive archive_' . $posttype . $afterslug;

		}

	} else {

		return 'no_slug' . $afterslug;

	}
}

if ( ! function_exists( 'vtl_get_the_excerpt' ) ) {
	function vtl_get_the_excerpt( $post_id, $size = 55, $more = '...' ) {

		$the_post = get_post( $post_id );
		if ( $the_post->post_excerpt == '' ) {
			$exc = strip_tags( do_shortcode( $the_post->post_content ) );
		} else {
			$exc = strip_tags( do_shortcode( $the_post->post_excerpt ) );
		}

		if ( strlen( $exc ) <= $size ) {
			return $exc;
		} else {
			return substr( $exc, 0, $size ) . $more;
		}
	}
}

function get_responsive_attachment_image( $attachment_id, $size, $icon = false, $attr = '' ) {
	$html  = '';
	$image = wp_get_attachment_image_src( $attachment_id, $size, $icon );
	if ( $image ) {
		list( $src, $width, $height ) = $image;
		$hwstring   = image_hwstring( $width, $height );
		$size_class = $size;
		if ( is_array( $size_class ) ) {
			$size_class = join( 'x', $size_class );
		}
		$attachment   = get_post( $attachment_id );
		$default_attr = array(
			'src'   => $src,
			'class' => "attachment-$size_class",
			'alt'   => trim( strip_tags( get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ) ), // Use Alt field first
		);
		if ( empty( $default_attr['alt'] ) ) {
			$default_attr['alt'] = trim( strip_tags( $attachment->post_excerpt ) );
		} // If not, Use the Caption
		if ( empty( $default_attr['alt'] ) ) {
			$default_attr['alt'] = trim( strip_tags( $attachment->post_title ) );
		} // Finally, use the title

		//srcset
		global $responsive_images_ratios, $responsive_images_breakpoints;
		$image_ratio = explode( '_', $size )[0];
		$image_max   = explode( '_', $size )[1];
		$srcset      = array();
		if ( in_array( $image_ratio, $responsive_images_ratios ) && isset( $responsive_images_breakpoints[ $image_max ] ) ) {
			foreach ( $responsive_images_breakpoints as $key => $width ) {
				if ( $width <= $responsive_images_breakpoints[ $image_max ] ) {
					$srcset[] = wp_get_attachment_image_src( $attachment_id, $image_ratio . '_' . $key, $icon )[0] . ' ' . $width . 'w';
				}
			}
		}
		$default_attr['srcset'] = implode( ', ', $srcset );
		$default_attr['sizes']  = "100vw";

		$attr = wp_parse_args( $attr, $default_attr );

		$attr = apply_filters( 'wp_get_attachment_image_attributes', $attr, $attachment, $size );
		$attr = array_map( 'esc_attr', $attr );
		$html = rtrim( "<img $hwstring" );
		foreach ( $attr as $name => $value ) {
			$html .= " $name=" . '"' . $value . '"';
		}
		$html .= ' />';
	}

	return $html;
}

function vtlt_load_data_bkg_imgs( $ratio, $id, $min = 'ims' ) {

	global $responsive_images_ratios, $responsive_images_breakpoints;
	$attrs    = array();
	$minwidth = $responsive_images_breakpoints[ $min ];
	if ( in_array( $ratio, $responsive_images_ratios ) ) {
		foreach ( $responsive_images_breakpoints as $key => $width ) {
			if ( $width <= $minwidth ) {
				$attrs[] = 'data-bkg-' . $key . '="' . wp_get_attachment_image_src( $id, $ratio . '_' . $min )[0] . '"';
			} else {
				$attrs[] = 'data-bkg-' . $key . '="' . wp_get_attachment_image_src( $id, $ratio . '_' . $key )[0] . '"';
			}
		}
	}

	return implode( ' ', $attrs );
}

function exit_ajax( $type, $msg, $add = array() ) {
	$return = array( 'type' => $type, 'message' => $msg, 'add' => $add );
	echo json_encode( $return );
	exit();
}

function vtlt_prepare_json( $string ) {

	//remove some weird studd
	$search  = array( 'ğ', 'Ğ', 'ı', 'İ', 'ş', 'Ş' );
	$replace = array( 'g', 'G', 'i', 'I', 's', 'S' );
	$string  = str_replace( $search, $replace, $string );

	//encode htmlentities
	$string = htmlentities( $string );

	//add Slashes
	$string = addslashes( $string );

	//add line breaks
	$string = preg_replace( '!\\r?\\n!', "", nl2br( $string ) );

	return $string;

}

function vtlt_convert_to_url( $string ) {

	//remove whitespaces
	$string = str_replace( ' ', '', $string );

	if ( $string == '' ) {
		return '';
	}

	//check for http://, https://
	if ( substr( $string, 0, 7 ) != 'http://' && substr( $string, 0, 8 ) != 'https://' ) {
		$string = 'http://' . $string;
	}

	return $string;

}

function vtlt_convert_byites_to( $convert_to, $bytes ) {
	switch ( strtolower( $convert_to ) ) {
		case 'kb':
			$return = round( $bytes / 1000, 3 ) . ' ' . $convert_to;
			break;
		case 'mb':
			$return = round( $bytes / 1000000, 3 ) . ' ' . $convert_to;
			break;
		case 'gb':
			$return = round( $bytes / 1000000000, 3 ) . ' ' . $convert_to;
			break;
		default:
			$return = 'error: invalid format given';
			break;
	}

	return $return;
}

if ( ! function_exists( 'vtl_v_mail' ) ) {
	function vtl_v_mail( $empfaenger, $absender, $betreff, $message ) {

		$header = "MIME-Version: 1.0\n";
		$header .= "Content-type: text/html; charset=UTF-8\n";

		$header .= "From: $absender\n";
		$header .= "Reply-To: $absender\n";
		$header .= "X-Mailer: PHP " . phpversion();

		$footer_text = ( get_option( 'vtl_vmail_footer', '' ) == '' ? 'Diese Nachricht wurde von %s verschickt' : get_option( 'vtl_vmail_footer', '' ) );
		$footer_link = '<a href="' . get_bloginfo( 'url' ) . '">' . get_bloginfo( 'url' ) . '</a>';
		$msg         = '<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
   <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
   <title>' . $betreff . '</title>
   <style type="text/css">
    @import url(http://fonts.googleapis.com/css?family=Roboto);
    body{ background-color: #f3f3f3; color: #000000;margin:0;padding:20px 0px;}
    a {font-weight:bold;color: #4C4C4C !important;text-decoration:none;}
    a.button {font-size: 18px;color: #607D8B;text-decoration:none;display:inline-block; padding:6px 14px;border: 1px solid #607D8B;}
    a.button:hover {color: #ffffff !important;background-color: #607D8B;}
    img {display: block;}
    h1, h2, h3, h4, h5, h6 {margin: 0 0 0.8em 0;}
    h3 {font-size: 28px; color: #000000 !important; font-family: Roboto, Arial, Helvetica, sans-serif;letter-spacing:1px; }
    h4 {font-size: 22px; color: #000000 !important; font-family: Roboto, Arial, Helvetica, sans-serif;letter-spacing:1px; }
    h5 {font-size: 18px; color: #000000 !important; font-family: Roboto, Arial, Helvetica, sans-serif;letter-spacing:1px; }
    p, td {font-size: 15px; color: #000000 !important; font-family: Roboto, Arial, Helvetica, sans-serif; line-height: 1.5;font-weight:400;letter-spacing:1px;}
    table#content td {color: #4C4C4C !important;padding:0px 10px;}
   </style>
</head>
<body style="margin: 0; padding: 0;">
<table width="600" cellspacing="0" cellpadding="0" border="0" align="center"><tr><td>
    <table width="600" cellspacing="0" cellpadding="0" border="0">
        <tr><td style="padding:0px;padding-top:30px;">' . ( get_option( 'vtl_vmail_logo', '' ) != '' ? wp_get_attachment_image( get_option( 'vtl_vmail_logo', '' ), 'medium' ) : '<h2 style="margin-bottom:0px;">' . get_bloginfo( 'name' ) . '</h2>' ) . '</td></tr>
        <tr><td style="padding:0px;padding-top:10px;"><h4>' . $betreff . '</h4></td></tr>
    </table>
</td></tr></table>
<table width="600" cellspacing="0" cellpadding="0" border="0" align="center">
    <tr>
        <td style="background-color:#fff;border: 1px solid #d6d6d6;border-bottom-width: 2px;padding:20px;">
            ' . $message . '
        </td>
    </tr><tr>
        <td style="padding:10px 0px;">
            <small>' . sprintf( $footer_text, $footer_link ) . '</small>
        </td>
    </tr>
</table>
</body></html>';

		if ( wp_mail( $empfaenger, $betreff, $msg, $header ) ) {
			return true;
		} else {
			return false;
		}
	}
}
?>