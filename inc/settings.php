<?php

function vtlt_register_settings_pages() {

	add_options_page( 'Meta Settings', 'Meta Settings', 'manage_options', 'metasettings', 'vtlt_metasettings_func' );

	add_menu_page( THEME_NAME . ' Settings', THEME_NAME . ' Settings', 'edit_pages', 'themesettings', 'vtlt_themesettings_func', 'dashicons-admin-generic', 55 );

	add_theme_page( 'vir2al Settings', 'vir2al Settings', 'edit_theme_options', 'vir2alsettings', 'vtlt_vir2alsettings_func' );

}


function vtlt_metasettings_func() {

	ob_start();

	?>

	<fieldset data-name="<?php _e( 'Allgemein', dm ); ?>">

		<table>

			<tr>

				<td><?php _e( 'SEO Keywords', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_seo_keywords' ); ?><br>
					<small>Keywords mit Komma getrennt</small>
				</td>

			</tr>
			<tr>

				<td><?php _e( 'SEO Author', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_seo_author' ); ?><br></td>

			</tr>

			</tr>
			<tr>

				<td><h2>Facebook</h2></td>

				<td></td>

			</tr>
			<tr>

				<td><?php _e( 'Site Name', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_fb_sitename' ); ?><br></td>

			</tr>
			<tr>

				<td><?php _e( 'Article Publisher', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_fb_publisher' ); ?><br></td>

			</tr>
			<tr>

				<td><?php _e( 'Article Author', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_fb_author' ); ?><br></td>

			</tr>
			<tr>

				<td><?php _e( 'FB App ID', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_fb_app_id' ); ?><br></td>

			</tr>
			<tr>

				<td><?php _e( 'FB Admins', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_fb_admins' ); ?><br></td>

			</tr>
			<tr>

				<td><h2>Twitter</h2></td>

				<td></td>

			</tr>
			<tr>

				<td><?php _e( 'Site', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_tw_site' ); ?><br></td>

			</tr>
			<tr>

				<td><?php _e( 'Creator', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_tw_creator' ); ?><br></td>

			</tr>

		</table>

	</fieldset>

	<?php

	$html = ob_get_contents();

	ob_end_clean();

	return create_vtl_options_page( $html );

}


function vtlt_themesettings_func() {

	ob_start();

	?>

	<fieldset data-name="<?php _e( 'Kontakt', dm ); ?>">

		<table>

			<tr>

				<td><?php _e( 'Telefon', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_c_tel' ); ?></td>

			</tr>
			<tr>

				<td><?php _e( 'Fax', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_c_fax' ); ?></td>

			</tr>
			<tr>

				<td><?php _e( 'Email', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_c_mail' ); ?></td>

			</tr>
			<tr>

				<td><?php _e( 'Anschrift', dm ); ?></td>

				<td><?php echo get_vtlo_textarea( dm . '_c_adresse' ); ?></td>

			</tr>
			<tr>

				<td><b><?php _e( 'Kontaktformular Email', dm ); ?>:</b></td>

				<td><?php echo get_vtlo_input( dm . '_form_email' ); ?></td>

			</tr>
			<tr>

				<td><h2>Google Maps</h2></td>

				<td></td>

			</tr>
			<tr>

				<td><b><?php _e( 'Lat', dm ); ?>:</b></td>

				<td><?php echo get_vtlo_input( dm . '_gmaps_lat' ); ?></td>

			</tr>
			<tr>

				<td><b><?php _e( 'Lang', dm ); ?>:</b></td>

				<td><?php echo get_vtlo_input( dm . '_gmaps_lang' ); ?></td>

			</tr>
			<tr>

				<td><?php _e( 'Marker', dm ); ?>:</td>

				<td><?php echo get_vtlo_imgupload( dm . '_gmaps_marker' ); ?></td>

			</tr>

		</table>

	</fieldset>

	<fieldset data-name="<?php _e( 'Öffnungszeiten', dm ); ?>">

		<table>

			<tr>

				<td><?php _e( 'Wochentage', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_open_normal_days' ); ?></td>

			</tr>

			<tr>

				<td><?php _e( 'Wochentage Zeiten', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_open_normal' ); ?></td>

			</tr>

			<tr>

				<td><?php _e( 'Sa', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_open_sa' ); ?></td>

			</tr>

			<tr>

				<td><?php _e( 'Speziell', dm ); ?>:</td>
				<td><?php echo get_vtlo_input( dm . '_open_special_de' ); ?></td>

			</tr>

		</table>

	</fieldset>

	<fieldset data-name="<?php _e( 'Bilder', dm ); ?>">

		<table>

			<tr>

				<td><?php _e( 'Logo', dm ); ?>:</td>

				<td><?php echo get_vtlo_imgupload( dm . '_logo' ); ?></td>

			</tr>
			<tr>

				<td><?php _e( 'Default Header Image', dm ); ?>:</td>

				<td><?php echo get_vtlo_imgupload( dm . '_header_img' ); ?></td>

			</tr>
			<tr>

				<td><?php _e( 'Footer Image Gallery', dm ); ?>:</td>

				<td><?php echo get_vtlo_multiimgupload( dm . '_footer_img_gal' ); ?></td>

			</tr>
			<tr>

				<td><?php _e( 'Google Maps Marker', dm ); ?>:</td>

				<td><?php echo get_vtlo_imgupload( dm . '_gmaps_marker' ); ?></td>

			</tr>

			<tr>

				<td><?php _e( 'Facebook Image', dm ); ?>:</td>

				<td><?php echo get_vtlo_imgupload( dm . '_fbimg' ); ?></td>

			</tr>

		</table>

	</fieldset>

	<fieldset data-name="<?php _e( 'Facebook', dm ); ?>">

		<table>

			<tr>

				<td><?php _e( 'Link', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_fb_link' ); ?></td>

			</tr>

			<tr>

				<td><?php _e( 'PageID', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_fb_pageid' ); ?></td>

			</tr>

			<tr>

				<td><?php _e( 'Post Count', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_fb_count' ); ?><br></td>

			</tr>

			<tr>

				<td><?php _e( 'Cachetime', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_fb_cachetime' ); ?><br></td>

			</tr>

			<tr>

				<td><?php _e( 'App ID', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_fb_appid' ); ?><br></td>

			</tr>

			<tr>

				<td><?php _e( 'Secret', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_fb_secret' ); ?><br></td>

			</tr>

		</table>

	</fieldset>

	<?php

	$html = ob_get_contents();

	ob_end_clean();

	return create_vtl_options_page( $html );

}


function vtlt_vir2alsettings_func() {

	ob_start();

	?>

	<fieldset data-name="<?php _e( 'Allgemein', dm ); ?>">

		<table>

			<tr>

				<td><?php _e( 'Topmarken Term ID', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_topmarken_id' ); ?></td>

			</tr>
			<tr>

				<td><?php _e( 'Qtrans Active', dm ); ?>:</td>

				<td><?php echo get_vtlo_input( dm . '_qtransactive' ); ?></td>

			</tr>

		</table>

	</fieldset>

	<fieldset data-name="<?php _e( 'Post Types', dm ); ?>">

		<table>

			<?php

			foreach ( get_post_types( array( '_builtin' => false ) ) as $pt ) {

				$post_type = get_post_type_object( $pt );

				if ( $post_type->has_archive ) {

					?>

					<tr>

						<td><?php echo $post_type->labels->name . ' ' . __( 'Archiv ID', dm ); ?>:</td>

						<td><select name="<?php echo 'page_for_' . $pt; ?>" style="width:100%;">

								<option value=""><?php _e( 'Select..', dm ); ?></option>

								<?php $pages = get_pages( array( 'numberposts' => - 1 ) );

								foreach ( $pages as $page ) {

									$parents        = get_post_ancestors( $page );
									$parent_slashes = '';

									foreach ( $parents as $p ) {
										$parent_slashes .= '- ';
									}

									echo '<option value="' . $page->ID . '" ' . selected( $page->ID, get_option( 'page_for_' . $pt ) ) . '>' . $parent_slashes . ' ' . get_the_title( $page->ID ) . '</option>';

								}

								?>

							</select></td>

					</tr>

				<?php }
			} ?>

		</table>

	</fieldset>

	<?php

	$html = ob_get_contents();

	ob_end_clean();

	return create_vtl_options_page( $html );

}