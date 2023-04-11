<?php

//------------------------------//
//-----------NewsFeed-----------//
//------------------------------//

class br_home_angebot extends WP_Widget {

	function br_home_angebot() {
		parent::__construct( 'br_home_angebot_widget', __( 'vtl Home Widget', dmf ), array( 'description' => __( 'Diese Widget kann drei Mal in die "Home Angebot"-Sidebar eingebunden werden.', dmf ) ) );
	}

	// front-end
	function widget( $args, $instance ) {
		global $wpdb, $post;

		echo $args['before_widget'];

		$title = apply_filters( 'widget_title', $instance['title'] );
		echo get_responsive_attachment_image( $instance['icon'], '5x2_large', false, array( 'sizes' => '(max-width: 992px) 90vw, 400px' ) );
		echo '<div class="inner">';
		echo $args['before_title'] . $title . $args['after_title'];
		echo '<p class="desc">' . $instance['description'] . '</p>';
		echo '<p class="link"><a href="' . $instance['link'] . '" class="btn">' . __( 'mehr lesen', dmf ) . '</a></p>';
		echo '</div>';
		echo $args['after_widget'];

	}

	// Backend
	function form( $instance ) {
		if ( isset( $instance['title'] ) ) {
			$title = $instance['title'];
		} else {
			$title = __( 'Titel', dmf );
		}
		if ( isset( $instance['description'] ) ) {
			$description = $instance['description'];
		} else {
			$description = __( 'description', dmf );
		}
		if ( isset( $instance['link'] ) ) {
			$link = $instance['link'];
		} else {
			$link = __( 'link', dmf );
		}
		if ( isset( $instance['icon'] ) ) {
			$icon = $instance['icon'];
		} else {
			$icon = __( 'icon', dmf );
		}
		?>
		<p>
			<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php _e( 'Title:' ); ?></label>
			<input class="widefat qtr" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>"/><br><br>
			<label for="<?php echo $this->get_field_id( 'link' ); ?>"><?php _e( 'Link:' ); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'link' ); ?>" name="<?php echo $this->get_field_name( 'link' ); ?>" type="text" value="<?php echo esc_attr( $link ); ?>"/><br><br>
			<label for="<?php echo $this->get_field_id( 'description' ); ?>"><?php _e( 'Beschreibung:' ); ?></label>
			<textarea class="widefat qtr" name="<?php echo $this->get_field_name( 'description' ); ?>" id="<?php echo $this->get_field_id( 'description' ); ?>"><?php echo $description; ?></textarea><br><br>
			<label for="<?php echo $this->get_field_id( 'icon' ); ?>"><?php _e( 'Image ID:' ); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'icon' ); ?>" name="<?php echo $this->get_field_name( 'icon' ); ?>" type="text" value="<?php echo esc_attr( $icon ); ?>"/><br><br>

		</p>
		<?php
	}

	function update( $new_instance, $old_instance ) {
		$instance                = array();
		$instance['title']       = ( ! empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
		$instance['description'] = ( ! empty( $new_instance['description'] ) ) ? $new_instance['description'] : '';
		$instance['link']        = ( ! empty( $new_instance['link'] ) ) ? strip_tags( $new_instance['link'] ) : '';
		$instance['icon']        = ( ! empty( $new_instance['icon'] ) ) ? strip_tags( $new_instance['icon'] ) : '';

		return $instance;
	}

}

class br_side_kontakt extends WP_Widget {

	function br_side_kontakt() {
		parent::__construct( 'br_side_kontakt_widget', __( 'vtl Kontakt', dmf ), array( 'description' => __( 'Diese Widget gibt die Kontakinformationen aus.', dmf ) ) );
	}

	// front-end
	function widget( $args, $instance ) {
		global $wpdb, $post;

		echo $args['before_widget'];

		$title = apply_filters( 'widget_title', $instance['title'] );
		echo $args['before_title'] . $title . $args['after_title'];

		echo '<div class="br_side_kontakt_widget">';
		?>
		<table>
		<?php
		if ( get_option( dm . '_c_adresse' ) != '' ) {
			$hasgmap = '';
			if ( get_option( dm . '_gmaps_lat' ) != '' && get_option( dm . '_gmaps_lang' ) != '' ) {
				$hasgmap = 'https://www.google.de/maps?q=' . get_option( dm . '_gmaps_lat' ) . ',' . get_option( dm . '_gmaps_lang' ) . ( get_option( dm . '_c_adresse' ) != '' ? '(' . str_replace( ' ', '+', str_replace( '<br />', ',', nl2br( get_option( dm . '_c_adresse' ) ) ) ) . ')' : '' );
			}

			echo '<tr><td class="icon"><i class="fa fa-map-marker"></i></td>';
			echo '<td>' . ( $hasgmap != '' ? '<a href="' . $hasgmap . '" target="_blank">' : '' ) . nl2br( get_option( dm . '_c_adresse' ) ) . ( $hasgmap != '' ? '</a>' : '' ) . '</td></tr>';

		}
		if ( get_option( dm . '_c_mail' ) != '' ) {
			echo '<tr><td class="icon"><i class="fa fa-envelope-o"></i></td>';
			echo '<td><a href="mailto:' . get_option( dm . '_c_mail' ) . '">' . get_option( dm . '_c_mail' ) . '</a></td></tr>';
		}
		if ( get_option( dm . '_c_tel' ) != '' ) {
			echo '<tr><td class="icon"><i class="fa fa-phone"></i></td>';
			echo '<td><a href="tel:' . str_replace( ' ', '', get_option( dm . '_c_tel' ) ) . '">' . get_option( dm . '_c_tel' ) . '</a></td></tr>';
		}
		?>
		</table>
		<?php
		echo '</div>';
		echo $args['after_widget'];

	}

	// Backend
	function form( $instance ) {
		if ( isset( $instance['title'] ) ) {
			$title = $instance['title'];
		} else {
			$title = __( 'Titel', dmf );
		}
		?>
		<p>
			<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php _e( 'Title:' ); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>"/>
		</p>
		<?php
	}

	function update( $new_instance, $old_instance ) {
		$instance          = array();
		$instance['title'] = ( ! empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';

		return $instance;
	}

}

class br_side_oeffnungszeiten extends WP_Widget {

	function br_side_oeffnungszeiten() {
		parent::__construct( 'br_side_oeffnungszeiten_widget', __( 'vtl Öffnungszeiten', dmf ), array( 'description' => __( 'Diese Widget gibt die Öffnungszeiten aus.', dmf ) ) );
	}

	// front-end
	function widget( $args, $instance ) {
		global $wpdb, $post;

		echo $args['before_widget'];

		$title = apply_filters( 'widget_title', $instance['title'] );
		echo $args['before_title'] . $title . $args['after_title'];

		echo '<div class="br_side_kontakt_widget">';
		?>
		<table>
		<tr>
			<td><p><b><?php echo get_option( dm . '_open_normal_days' ); ?>:</b></p></td>
			<td><p><?php echo get_option( dm . '_open_normal' ); ?></p></td>
		</tr>
		<tr>
		<td><p><b><?php _e( 'Sa', dmf ); ?>:</b></p></td>
		<td><p><?php echo get_option( dm . '_open_sa' ); ?></p></td>
		</tr><?php if ( get_option( dm . '_open_winter_de' ) != '' ) { ?>
			<tr>
			<td><p><b><?php _e( 'Oktober-März', dmf ); ?>:</b></p></td>
			<td><p><?php echo get_option( dm . '_open_winter_de' ); ?></p></td>
			</tr><?php }
		if ( get_option( dm . '_open_special_de' ) != '' ) { ?>
			<tr>
			<td colspan="42"><p><?php echo get_option( dm . '_open_special_de' ); ?></p></td>
			</tr><?php } ?>
		</table>
		<?php
		echo '</div>';
		echo $args['after_widget'];

	}

	// Backend
	function form( $instance ) {
		if ( isset( $instance['title'] ) ) {
			$title = $instance['title'];
		} else {
			$title = __( 'Titel', dmf );
		}
		?>
		<p>
			<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php _e( 'Title:' ); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>"/>
		</p>
		<?php
	}

	function update( $new_instance, $old_instance ) {
		$instance          = array();
		$instance['title'] = ( ! empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';

		return $instance;
	}
}

function br_register_widgets() {
	register_widget( 'br_home_angebot' );
	register_widget( 'br_side_kontakt' );
	register_widget( 'br_side_oeffnungszeiten' );
}

?>