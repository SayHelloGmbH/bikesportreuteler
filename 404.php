<?php get_header(); ?>
<section id="main">
    <div class="container">
		<div class="row">
			<div class="col-md-12 col-xs-12">
			        <h1>404 - Page not found</h1>
			</div>  
			<div class="col-md-8 col-xs-12">
				<?php _e('Die gewünschte Seite konnte leider nicht gefunden werden',dmf); ?>
			</div>
			<div class="col-md-4 col-xs-12"><div class="sidebar">
				<?php if ( ! dynamic_sidebar('general_side') ){
					dynamic_sidebar( 'general_side' );
				} ?>
		    </div></div>
		</div>
	</div> <!-- div.container -->
</section> <!-- section#main -->
<?php get_footer(); ?>