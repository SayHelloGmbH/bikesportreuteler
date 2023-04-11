<?php 


function br_get_rentme_func(){
	$id = intval($_GET['id']);
	if (!wp_verify_nonce($_GET['nonce'], 'br_rm') || $id==''){
		echo vtlt_error('','wrong nonce or id'); exit();
	}

	?>
	<div class="vtlt-inner">
		<h3><?php _e('MIETANFRAGE',dmf)?>: <?php echo get_the_title($id); ?></h3>
		<form id="rentme_form" class="br_form" method="post" novalidate>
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
			</div>
			<div class="form_container form_container_listed"> 
			    <div class="form_e form_e_full">
			        <textarea name="text" id="text" placeholder="<?php _e('Anfrage*',dmf ); ?>"></textarea>
			    </div>
			</div>
			<div class="form_container"> 
				<div class="form_e form_e_full" style="text-align: right;">
					<input type="hidden" name="mietanfrage" value="<?php echo get_the_title($id); ?>" />
					<input type="text" name="vtlt_hp" id="vtlt_hp" class="vtlt_hp" />
					<button id="submit_rentme_form" class="btn btn-xlarge" type="submit"><?php _e('Senden',dmf); ?></button>
				</div>
			</div>
			<?php wp_nonce_field( 'send_rentme-nonce', 'vtlt_nonce_' ); ?>
		</form>
		<p id="rentme_form_response" style="display:none;margin-top:1rem;"></p>
		<script>
			$("#rentme_form").submit(function( event ) {
		        submit_rentme_form()
		        event.preventDefault();
		    });

		    function submit_rentme_form(){

		        var form   = $('#rentme_form');
		        var button = $('#submit_rentme_form');
		        var resp   = $('#rentme_form_response');
		        var action = 'br_send_rentme';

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
		                    $(form).slideUp(300,function(){
		                        $(resp).slideDown(300);
		                    });
		                }else{
		                    $(resp).addClass('error');
		                    if(data['message'] === undefined){
		                        $(resp).html('<?php echo GENERAL_ERROR; ?>');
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
  <?php
  exit;
}

function br_send_rentme_func(){
	if ( ! check_ajax_referer( 'send_rentme-nonce' , 'vtlt_nonce_') || !isset($_POST['vtlt_hp']) || $_POST['vtlt_hp']!='') {
        exit_ajax('error',vtlt_error('','nonce failed'));
    }

    $errors = array();
    $error_fields = array();

    $required = array('name'=>__('Name',dmf),'email'=>__('E-Mail',dmf),'text'=>__('Anfrage',dmf));
    $email = 'email';

    foreach($required as $req=>$name){
    	if(!isset($_POST[$req]) || $_POST[$req]==''){
    		$errors[] = sprintf(__('"%s" darf nicht leer sein',dmf),$name);
            $error_fields[] = $req;
    	}
    }

	if($_POST[$email]!='' && !is_email($_POST[$email])){
		$errors[] = sprintf(__('"%s" muss eine gültige Email enthalten',dmf),$required[$email]);
        $error_fields[] = $email;
	}

    if(!empty($errors)){
        $error_txt = '<ul>';
        foreach($errors as $error){
            $error_txt .= '<li>'.$error.'</li>';
        }
        $error_txt .= '</ul>';
        exit_ajax('error', $error_txt, $error_fields);
    }

    if(get_option(dm.'_form_email')==''){
        exit_ajax('error', vtlt_error('','No Contact Form Email set'));
    }

    $message='<b>'.__('Guten Tag',dm).'</b><br><br>'.$_POST['name'].' '.__('hat das eine Mietanfrage erstellt',dm).':<br><br>
    <table>
        <tr><td>Name:</td><td>'.$_POST['name'].'</td></tr>
        <tr><td>Email:</td><td>'.$_POST['email'].'</td></tr>
        <tr><td>Telefon:</td><td>'.$_POST['phone'].'</td></tr>
        <tr><td>Mietobjekt:</td><td>'.$_POST['mietanfrage'].'</td></tr>
        <tr><td>Nachricht:</td><td>'.nl2br($_POST['text']).'</td></tr>
    </table>';
    $empfaenger = get_option(dm.'_form_email');
    $absender   = $_POST['email'];
    $betreff    = 'Mietanfrage - '.str_replace(array('www.','https://','http://'),'',get_home_url());

    if(vtl_v_mail($empfaenger,$absender,$betreff,$message)){
        exit_ajax('success',sprintf(__('Vielen Dank! Ihre Anfrage wurde an %s versandt. Wir werden Sie so bald wie möglich kontaktieren.',dm),get_option(dm.'_form_email')));
    }

    exit_ajax('error',vtlt_error('','end of script'));
}

function br_contact_form_send_func(){
	if ( ! check_ajax_referer( 'send_contact-nonce' , 'vtlt_nonce_') || !isset($_POST['vtlt_hp']) || $_POST['vtlt_hp']!='') {
        exit_ajax('error',vtlt_error('','nonce failed'));
    }

    $errors = array();
    $error_fields = array();

    $required = array('name'=>__('Name',dmf),'email'=>__('E-Mail',dmf),'message'=>__('Nachricht',dmf));
    $email = 'email';

    foreach($required as $req=>$name){
    	if(!isset($_POST[$req]) || $_POST[$req]==''){
    		$errors[] = sprintf(__('"%s" darf nicht leer sein',dmf),$name);
            $error_fields[] = $req;
    	}
    }

	if($_POST[$email]!='' && !is_email($_POST[$email])){
		$errors[] = sprintf(__('"%s" muss eine gültige Email enthalten',dmf),$required[$email]);
        $error_fields[] = $email;
	}

    if(!empty($errors)){
        $error_txt = '<ul>';
        foreach($errors as $error){
            $error_txt .= '<li>'.$error.'</li>';
        }
        $error_txt .= '</ul>';
        exit_ajax('error', $error_txt, $error_fields);
    }

    if(get_option(dm.'_form_email')==''){
        exit_ajax('error', vtlt_error('','No Contact Form Email set'));
    }

    $message='<b>'.__('Guten Tag',dm).'</b><br><br>'.$_POST['name'].' '.__('hat das Kontaktformular benutzt',dm).':<br><br>
    <table>
        <tr><td>Name:</td><td>'.$_POST['name'].'</td></tr>
        <tr><td>Email:</td><td>'.$_POST['email'].'</td></tr>
        <tr><td>Telefon:</td><td>'.$_POST['phone'].'</td></tr>
        <tr><td>Betreff:</td><td>'.$_POST['subject'].'</td></tr>
        <tr><td>Nachricht:</td><td>'.nl2br($_POST['message']).'</td></tr>
    </table>';
    $empfaenger = get_option(dm.'_form_email');
    $absender   = $_POST['email'];
    $betreff    = $_POST['subject'].' - '.str_replace(array('www.','https://','http://'),'',get_home_url());

    if(vtl_v_mail($empfaenger,$absender,$betreff,$message)){
        exit_ajax('success',sprintf(__('Vielen Dank! Ihre Anfrage wurde an %s versandt. Wir werden Sie so bald wie möglich kontaktieren.',dm),get_option(dm.'_form_email')));
    }

    exit_ajax('error',vtlt_error('','end of script'));
}

?>