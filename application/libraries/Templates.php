<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Templates
{

	function template_view($data, $content)
	{
		$CI = &get_instance();
		$data['translations'] 	= $GLOBALS['translations'];
		$data['options'] 		= $GLOBALS['options'];
		$data['settings'] 		= $GLOBALS['settings'];
		$data['lang_alias'] 	= '/' . @$GLOBALS['current_lang']['alias_url'];

		if (@$GLOBALS['current_admin']) {
			$CI->load->model('Inc_model');
			$data['visit_stats'] = $CI->Inc_model->get_visit_statistics();
		}

		$CI->load->view('site/common/head_view', $data);
		$CI->load->view('site/common/header_view', $data);
		$CI->load->view('site/' . $content, $data);
		$CI->load->view('site/common/footer_view', $data);
	}

	function template_cabinet_view($data = array(), $content = '')
	{
		$CI = &get_instance();
		$data['translations'] 	= $GLOBALS['translations'];
		$data['options'] 		= $GLOBALS['options'];
		$data['settings'] 		= $GLOBALS['settings'];
		$data['lang_alias'] 	= '/' . @$GLOBALS['current_lang']['alias_url'];

		$CI->load->view('site/cabinet/common/head_view', $data);
		$CI->load->view('site/cabinet/common/header_view', $data);
		$CI->load->view('site/cabinet/' . $content, $data);
		$CI->load->view('site/cabinet/common/footer_view', $data);
	}

	function template_cabinet_auth_view($data = array())
	{
		$CI = &get_instance();
		$data['translations'] 	= $GLOBALS['translations'];
		$data['options'] 		= $GLOBALS['options'];
		$data['settings'] 		= $GLOBALS['settings'];
		$data['lang_alias'] 	= '/' . @$GLOBALS['current_lang']['alias_url'];

		$CI->load->view('site/cabinet/common/head_view', $data);
		$CI->load->view('site/cabinet/login_view', $data);
	}
}
