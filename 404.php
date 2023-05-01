<?php get_header(); ?>
<section id="main">
	<div class="container">
		<article class="row c-article">
			<div class="col-md-12 col-xs-12 c-article__header">
				<h1>404 - Page not found</h1>
			</div>
			<div class="col-md-8 col-xs-12 c_grid_container c-article__content">
				<p><?php _e('Die gewünschte Seite konnte leider nicht gefunden werden', dmf); ?></p>
			</div>
			<div class="col-md-4 col-xs-12 c-article__sidebar">
				<div class="sidebar">
					<?php if (!dynamic_sidebar('general_side')) {
						dynamic_sidebar('general_side');
					} ?>
				</div>
			</div>
		</article>
	</div> <!-- div.container -->
</section> <!-- section#main -->
<?php get_footer(); ?>