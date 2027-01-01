<?php get_header(); ?>
<section id="about" class="gray">
    <div class="container">
    	<div class="row">
			<?php if ( ! dynamic_sidebar('home_angebot') ){
		      dynamic_sidebar( 'home_angebot' );
		    } ?>
    	</div>
        <script type="text/javascript">
        $(function() {
            adjust_text_height($('section#about .row .front_angebot .inner'), $('section#about .row'));
        });</script>
    </div>
</section>
<!-- <section id="main">
	<div class="container">
    	<div class="row">
    		<div class="col-xs-12">
    		</div>
    	</div>
    </div>
</section> -->

<?php get_footer(); ?>