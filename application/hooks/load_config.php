<?php
function load_config(){
	$CI =& get_instance();
	$controller = strtolower((string) $CI->uri->segment(1));
	$public_controllers = array('', 'loginadmin', 'auth', 'android');

	if (!in_array($controller, $public_controllers, true)) {
		$CI->load->model('MHome');
		$CI->MHome->ceklogin();
	}
}
