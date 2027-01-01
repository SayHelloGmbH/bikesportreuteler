<?php get_header(); ?>
<section id="main">
    <div class="container">
<?php if(have_posts()){ while(have_posts()){ the_post(); ?>
<div class="row">
	<div class="col-md-12 col-xs-12">
	        <h1><?php the_title(); ?></h1>
	</div> 
	<div class="col-md-4 col-md-push-8 col-xs-12"><div class="sidebar">
		<?php if ( ! dynamic_sidebar('general_side') ){
			dynamic_sidebar( 'general_side' );
		} ?>
    </div></div> 
	<div class="col-md-8 col-md-pull-4 col-xs-12">
		<form id="contact_form" class="br_form" method="post" novalidate>
			<div class="form_container"> 	
				<div class="form_e form_e_full">
					<label for="name"><?php _e('Name',dmf ); ?>*</label>
					<input type="text" id="name" name="name" required/>
				</div>
				<div class="form_e form_e_full">
					<label for="email"><?php _e('E-Mail',dmf ); ?>*</label>
					<input type="email" id="email" name="email" required/>
				</div>
				<div class="form_e form_e_full">
					<label for="phone"><?php _e('Telefon',dmf ); ?></label>
					<input type="text" id="phone" name="phone"/>
				</div>
				<div class="form_e form_e_full">
					<label for="subject"><?php _e('Betreff',dmf ); ?></label>
					<input type="text" id="subject" name="subject"/>
				</div>
			</div>
			<div class="form_container form_container_listed"> 
				<div class="form_e form_e_full">
					<textarea id="message" name="message" style="height:200px;" placeholder="<?php _e('Nachricht',dmf ); ?>*"/></textarea>
				</div>
			</div>
			<div class="form_container"> 
				<div class="form_e form_e_full" style="text-align: right;">
					<input type="text" name="vtlt_hp" id="vtlt_hp" class="vtlt_hp" />
					<button id="submit_contact_form" class="btn btn-large" type="submit"><?php _e('Senden',dmf); ?></button>
				</div>
			</div>
            <?php wp_nonce_field( 'send_contact-nonce', 'vtlt_nonce_' ); ?>
		</form>
		<p id="contact_form_response" style="display:none;margin-top:1rem;"></p>
		<script>
			$("#contact_form").submit(function( event ) {
                submit_contact_form()
                event.preventDefault();
            });

            function submit_contact_form(){

                var form   = $('#contact_form');
                var button = $('#submit_contact_form');
                var resp   = $('#contact_form_response');
                var action = 'br_contact_form_send';

                if($(button).hasClass('disabled')){return;}
                $(button).addClass('disabled');
                $(form).find($('input,textarea,select')).each(function(){
                    $(this).removeClass('error');
                });

                $(resp).slideUp(200,function(){
	                $(resp).removeAttr('class');
	                $(resp).addClass('message');

	                var w = $(button).width();
	                var h = $(button).html();
	                $(button).width(w);
	                
	                $(button).html('<i class="fa fa-spinner fa-spin"></i>');

	                var data = $(form).serialize()+'&action='+action;

	                jQuery.ajax({
		                url:  '<?php echo admin_url('admin-ajax.php'); ?>',
		                type: "POST",
		                dataType: 'json',
		                data: $(form).serialize()+'&action='+action
		            }).always(function(data) {

		                if(data['type'] !== undefined && data['type']=='success'){
		                    $(resp).html(data['message']);
		                    $(resp).addClass('success');
		                    $(form).slideUp(400,function(){
		                        $(resp).slideDown(400);
		                    });
		                }else{
		                    $(resp).addClass('error');
		                    if(data['message'] === undefined){
		                        $(resp).html('<?php echo GENERAL_ERROR; ?>');console.log (data);
		                    }else{
		                        $(resp).html(data['message']);
		                        if(data['add'] !== undefined){
		                            $.each(data['add'],function( index , item) {
		                                $('input[name="'+item+'"], select[name="'+item+'"], textarea[name="'+item+'"]').addClass('error');
		                            });
		                        }
		                    }
		                    $(resp).slideDown(200);
		                }
		                $(button).html(h);
		                $(button).removeClass('disabled');
		            });
            	});
			}
		</script>
	</div>
</div>
<?php } } ?>
	</div> <!-- div.container -->
</section> <!-- section#main -->
<?php 
	$lat = get_option(dm.'_gmaps_lat');
	$long = get_option(dm.'_gmaps_lang');
	$marker = get_option(dm.'_gmaps_marker');
	$show_map = false;
	
	if($show_map && $lat!='' && $long!=''){
		$geodata = $lat.','.$long;
?>
	<section class="googleMap">
		<script type="text/javascript">
		function initialize() {
			var mapOptions = {
				zoom: 15,
				center: new google.maps.LatLng(<?php echo $geodata; ?>),
				scrollwheel: false,
				mapTypeId: google.maps.MapTypeId.HYBRID
			};

			var map = new google.maps.Map(document.getElementById('map-canvas'), mapOptions);
			<?php if($marker!=''){ ?>
			var image = '<?php echo wp_get_attachment_image_src($marker,'full')[0];  ?>';
			<?php } ?>
			var myLatLng = new google.maps.LatLng(<?php echo $geodata; ?>);
			var beachMarker = new google.maps.Marker({
				position: myLatLng,
				<?php if($marker!=''){ ?>
				icon: image,
				<?php } ?>
				map: map,
				animation: google.maps.Animation.DROP
			});
		}

		function loadScript() {
			var script = document.createElement('script');
			script.type = 'text/javascript';
			script.src = 'https://maps.googleapis.com/maps/api/js?v=3.exp&signed_in=false&callback=initialize';
			document.body.appendChild(script);
		}

		window.onload = loadScript;
		</script>
		<div id="map-canvas" style="width:100%;"></div>
	</section>
<?php 
	}
?>
<?php get_footer(); ?>