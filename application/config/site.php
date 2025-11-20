<?php

$GLOBALS['site_name'] 					= 'Site';
$GLOBALS['site_logo'] 					= '/custom/images/logo.png';
$GLOBALS['multi_langs'] 				= true;
$GLOBALS['admin_root'] 					= 'qm';
$GLOBALS['admin_root_url']				= 'qm/';
$GLOBALS['admin_default_controller'] 	= 'admin';
$GLOBALS['admin_password_length'] 		= 8;
$GLOBALS['admin_restore_link_term'] 	= 10;
$GLOBALS['email_head_bg']		 		= '#ffc756';
$GLOBALS['email_head_color']	 		= '#fff';
$GLOBALS['per_page']	 				= 12;
$GLOBALS['virtual_office_link']			= '/cabinet';

@include($_SERVER['DOCUMENT_ROOT'].'custom/php/config_site.php');

?>