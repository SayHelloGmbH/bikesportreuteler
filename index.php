<?php get_header(); ?>
<section id="main">
    <div class="container">
<?php if(have_posts()){ while(have_posts()){ the_post(); ?>
<div class="row">
	<div class="col-md-12 col-xs-12">
	        <h1><?php the_title(); ?></h1>
	</div>  
	<div class="col-md-8 col-xs-12">
		<?php the_content(); ?>
	</div>
	<div class="col-md-4 col-xs-12"><div class="sidebar">
		<?php if ( ! dynamic_sidebar('general_side') ){
			dynamic_sidebar( 'general_side' );
		} ?>
    </div></div>
</div>
<?php } } ?>
	</div> <!-- div.container -->
</section> <!-- section#main -->
<?php get_footer(); ?>