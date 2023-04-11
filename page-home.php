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
<section id="main">
	<div class="container">
    	<div class="row">
		    <?php /*
    		<div id="facebook" class="col-md-8 col-xs-12">
    			<h2><?php _e('Facebook News',dmf); ?></h2>
            	<div class="news-loader">
	            	<p><i class="fa fa-refresh fa-spin"></i><br>Daten werden geladen<span id="dots"></span></p>
            		<script type="text/javascript">$(function(){ setInterval (dotsloader, 600);    });</script>
            	</div>
				<div class="news-list" style="display:none;"></div>
	    		<script type="text/javascript">
					$(function() {
					    $('.news-list').load( "<?php echo admin_url('admin-ajax.php'); ?>?action=br_get_fb_news",{ "nonce": "<?php echo wp_create_nonce('br_news_oew'); ?>" }, function() {
					        $('.news-loader').fadeOut(200);
					        $('.news-list').delay(200).fadeIn(200);
                            $(".news-list .fancy_img").fancybox({
                                padding     : 0,
                                openEffect  : 'elastic',
                                closeEffect : 'elastic'
                            });
					    });
					});
				</script>
    		</div>
            */ ?>
    		<div class="col-xs-12">
				<h2><?php _e('Unsere Topmarken',dmf); ?></h2>
                <ul id="brands" class="front row">
                    <?php
                    $brands=get_posts(array(
                        'posts_per_page' => -1,
                        'post_type' => 'br_brands',
                        'tax_query' => array(
							array(
								'taxonomy' => 'br_brands_cat',
								'field' => 'id',
								'terms' => get_option(dm.'_topmarken_id')
							)
                        )
                    ));
                    foreach($brands as $post){
                    ?>
                    <li id="brand_<?php echo $post->ID; ?> col-md-4 col-xs-12">
						<a class="img tab" href="<?php echo get_post_meta($post->ID, 'marken_link', true); ?>" target="_blank">
						<?php
							echo get_responsive_attachment_image(get_post_thumbnail_id($post),'org_medium',false, array('sizes'=>'(max-width: 992px) 90vw, 400px'));
						?>
						</a>
                    </li>
                    <?php } ?>
                <div style="clear:both;"></div></ul>
                <?php /*<h2><?php _e('E-bike Touren',dmf); ?></h2>
                <div id="ebiketouren">
                    <table style="width:100%">
                        <tr>
                            <td><?php echo wp_get_attachment_image(79,'full'); ?></td>
                            <td><p>
                                <b>Kleeblattrouten</b><br>
                                FLYER-Center Veloatelier<br>
                                Gurzelestrasse 13a<br>
                                CH-3752 Wimmis
                            </td>
                        </tr><tr>
                            <td colspan="2" style="padding-top:0px;"><p style="text-align:center;">
                                <a href="http://www.kleeblattrouten.ch/" target="_blank">kleeblattrouten.ch</a> - <a href="mailto:info@kleeblattrouten.ch">info@kleeblattrouten.ch</a>
                            </p></td>
                        </tr>
                    </table>
                </div> */ ?>
    		</div>
    	</div>
    </div>
</section>

<?php get_footer(); ?>