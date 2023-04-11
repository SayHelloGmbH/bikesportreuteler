<?php 
function vtlt_sup_dbw_func(){
	global $vtlt_sup;
    if(isset($vtlt_sup['doc']) && $vtlt_sup['doc']!=''){
        wp_add_dashboard_widget('dashboard_vtlsp', 'vir2al Support', 'vtlt_sup_func');
    }

    remove_meta_box( 'dashboard_quick_press',   'dashboard', 'side' );
    remove_meta_box( 'dashboard_recent_drafts', 'dashboard', 'side' );
    remove_meta_box( 'dashboard_primary',       'dashboard', 'side' );
    remove_meta_box( 'dashboard_secondary',     'dashboard', 'side' );
}

function vtlt_sup_func(){

	global $vtlt_sup;

	echo '<div class="input-text-wrap" id="title-wrap">';

	if(isset($vtlt_sup['name']) && $vtlt_sup['name']!=''){

		$name=$vtlt_sup['name'];
		if(isset($vtlt_sup['email']) && $vtlt_sup['email']!=''){
			$name='<a href="mailto:'.$vtlt_sup['email'].'">'.$vtlt_sup['name'].'</a>';
		}

		echo '<p>'.sprintf(__('Diese Webseite wurde von %s entwickelt.',dm),$name).'</p>';
	}

	if(isset($vtlt_sup['doc']) && $vtlt_sup['doc']!=''){
		echo '<p>'.__('Eine ausführliche Dokumentation zur Verwaltung befindet sich hier:',dm).'<br><a href="'.$vtlt_sup['doc'].'" target="_blank" style="word-wrap: break-word;">'.$vtlt_sup['doc'].'</a></p>';
	}

	echo '</div>';

}

?>