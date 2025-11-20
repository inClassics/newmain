<?php defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Exceptions extends CI_Exceptions {
	
    public function __construct() {
        parent::__construct();
    }

    public function show_404($page = '', $log_error = TRUE) {
		$CI =& get_instance();
		if ($CI === null) {
			new CI_Controller();
			$CI =& get_instance();
		}
		
		header("HTTP/1.1 404 Not Found");
		$data['seo']['seo_title'] = '404 Error | Page Not Found';
		set_status_header('404');
		
		if ($GLOBALS['current_admin'] and $CI->uri->segment(1)==preg_replace('/\//','',$GLOBALS['admin_root_url'])) {
			$data['title_head'] = $data['seo']['seo_title'];
			$CI->load->library('templates_admin');
			$CI->load->model('admin_model');
			$CI->templates_admin->error_404_view($data);
		} else {
			$CI->templates->template_view($data, 'error_404_view');
		}
        echo $CI->output->get_output();
        exit;
    }
	
}

?>