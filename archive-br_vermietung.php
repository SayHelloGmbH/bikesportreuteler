<?php get_header(); 
$pageid = get_option('page_for_br_vermietung');
?>
<section id="main">
    <div class="container">
		<div class="row">
			<div class="col-md-12 col-xs-12">
			        <h1><?php echo get_the_title($pageid); ?></h1>
			</div>  
			<div class="col-md-8 col-xs-12">
				<?php echo apply_filters('the_content',get_post($pageid)->post_content); ?>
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