<!doctype html>

<html <?php language_attributes(); ?>>

<head>

	<!-------------------------------------------->
	<!---Custom Design and Developement by-------->
	<!---vir2al websolutions - http://vir2al.ch--->
	<!-------------------------------------------->


	<meta charset="<?php bloginfo('charset'); ?>">

	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />


	<link href='https://fonts.googleapis.com/css?family=Lato:400,400italic,700,700italic,900,900italic,300italic,300' rel='stylesheet' type='text/css'>

	<link href='https://fonts.googleapis.com/css?family=Roboto+Condensed:400,700,400italic,700italic' rel='stylesheet' type='text/css'>

	<script id="jsvars">
		var easing = 'swing';

		var easingSpeed = 200;

		if (typeof window.mobileVw === "undefined") {
			window.mobileVw = 768;
		}
	</script>

	<?php wp_head(); ?>

	<style type="text/css">
		html #wpadminbar {
			z-index: 89999;
		}

		@media screen and (max-width: 782px) {

			html {
				margin-top: 0px !important;
			}

			html #wpadminbar {
				display: none;
			}

		}
	</style>

</head>

<body class="<?php echo vtlt_get_bodyclass(); ?>">

	<section id="top">

		<header id="main" class="container">
			<nav id="main" class="row">

				<div class="col-sm-12">

					<button id="meutoggler" class="reset" onclick="toggle_menu();"><i class="fa fa-bars"></i> <?php _e('Menu', dmf); ?></button>

					<a id="logo" href="<?php echo get_home_url(); ?>">

						<?php if (intval(get_option(dm . '_logo')) == '') {

							echo 'Logo';
						} else {

							echo get_responsive_attachment_image(get_option(dm . '_logo'), 'org_window', false, array('sizes' => '(max-width: 510px) 90vw, 510px'));
						} ?>

					</a>

					<div id="navigation">

						<span id="top-icons" class="socialicons">

							<?php if (get_option(dm . '_c_mail') != '') {

								echo '<a href="mailto:' . get_option(dm . '_c_mail') . '"><i class="fa fa-envelope-o"></i><span>' . get_option(dm . '_c_mail') . '</span></a>';
							}

							if (get_option(dm . '_c_tel') != '') {

								echo '<a href="tel:' . str_replace(' ', '', get_option(dm . '_c_tel')) . '"><i class="fa fa-phone"></i><span>' . get_option(dm . '_c_tel') . '</span></a>';
							}

							if (get_option(dm . '_fb_link') != '') {

								echo '<a target="_blank" href="' . get_option(dm . '_fb_link') . '"><i class="fa fa-facebook"></i><span>facebook</span></a>';
							}

							?>

						</span>

						<?php wp_nav_menu(array('theme_location' => 'main', 'container' => '')); ?>

					</div>

					<div class="navigation_overlay" onclick="toggle_menu();"></div>

				</div>

			</nav>
		</header>

	</section>
	<?php $header_img = wp_get_attachment_image_src(get_option(dm . '_header_img'), 'org_small'); ?>
	<section id="spacer-image" <?php if ($header_img) { ?>style="background-image:url('<?php echo $header_img[0]; ?>');" <?php echo vtlt_load_data_bkg_imgs('org', get_option(dm . '_header_img'), 'window'); ?><?php } else { ?>class="no-image"<?php } ?>>

		<?php if (is_front_page()) { ?>

			<div id="main" class="container">
				<div id="main" class="row">

					<div class="col-xl-8 col-lg-7 col-md-6 col-sm-12 col-xs-12">
						<div class="inner" style="margin-block:2.5rem;">
							<h1>Bikesport Reuteler</h1>
							<?php the_content();?>
						</div>
					</div>

					<div class="col-xl-4 col-lg-5 col-md-6 col-sm-12 col-xs-12">

						
						<div class="tab front">

							<h2><?php _e('Öffnungszeiten', dm); ?></h2>

							<table>

							<?php
							$open_normal_days = trim(get_option(dm . '_open_normal_days'));
							$open_normal = trim(get_option(dm . '_open_normal')); 

							if(!empty($open_normal_days) && !empty($open_normal)):
								?>

								<tr>

									<td>
										<p><b><?php echo $open_normal_days; ?>:</b></p>
									</td>

									<td>
										<p><?php echo $open_normal; ?></p>
									</td>

								</tr>
								<?php
								endif;
								$oe_sa = trim(get_option(dm . '_open_sa'));
								if(!empty($oe_sa)):
									?>
								<tr>

									<td>
										<p><b><?php _e('Sa', dmf); ?>:</b></p>
									</td>

									<td>
										<p><?php echo $oe_sa; ?></p>
									</td>

								</tr>
								<?php endif; ?>
								<?php if (get_option(dm . '_open_special_de') != '') { ?>
									<tr>

										<td colspan="42">
											<p><?php echo get_option(dm . '_open_special_de'); ?></p>
										</td>

									</tr><?php } ?>

							</table>

							<h2><?php _e('Kontakt', dm); ?></h2>

							<table>

								<?php

								if (get_option(dm . '_c_adresse') != '') {

									$hasgmap = '';

									if (get_option(dm . '_gmaps_lat') != '' && get_option(dm . '_gmaps_lang') != '') {

										$hasgmap = 'https://www.google.de/maps?q=' . get_option(dm . '_gmaps_lat') . ',' . get_option(dm . '_gmaps_lang') . (get_option(dm . '_c_adresse') != '' ? '(' . str_replace(' ', '+', str_replace('<br />', ',', nl2br(get_option(dm . '_c_adresse')))) . ')' : '');
									}


									echo '<tr><td class="icon"><i class="fa fa-map-marker"></i></td>';

									echo '<td>' . ($hasgmap != '' ? '<a href="' . $hasgmap . '" target="_blank">' : '') . nl2br(get_option(dm . '_c_adresse')) . ($hasgmap != '' ? '</a>' : '') . '</td></tr>';
								}

								if (get_option(dm . '_c_mail') != '') {

									echo '<tr><td class="icon"><i class="fa fa-envelope-o"></i></td>';

									echo '<td><a href="mailto:' . get_option(dm . '_c_mail') . '">' . get_option(dm . '_c_mail') . '</a></td></tr>';
								}

								if (get_option(dm . '_c_tel') != '') {

									echo '<tr><td class="icon"><i class="fa fa-phone"></i></td>';

									echo '<td><a href="tel:' . str_replace(' ', '', get_option(dm . '_c_tel')) . '">' . get_option(dm . '_c_tel') . '</a></td></tr>';
								}

								?>

							</table>

						</div>

					</div>

				</div>

			</div>

		<?php } ?>

	</section>