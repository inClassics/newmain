<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Templates_admin
{

	function error_404_view($data = array())
	{
		$CI = &get_instance();
		$CI->load->view('admin/common/head_view', $data);
		$CI->load->view('admin/common/header_view', $data);
		$CI->load->view('admin/common/error_404_view', $data);
		$CI->load->view('admin/common/footer_view', $data);
	}

	function template_view($data = array(), $content = false)
	{
		$CI = &get_instance();

		$CI->load->view('admin/common/head_view', $data);
		$CI->load->view('admin/common/header_view', $data);
		$CI->load->view('admin/' . $content, $data);
		$CI->load->view('admin/common/footer_view', $data);
	}

	function login_view($data = array(), $content = false)
	{
		$CI = &get_instance();
		$CI->load->view('admin/login/head_view', $data);
		$CI->load->view('admin/login/header_view', $data);
		$CI->load->view('admin/login/' . $content, $data);
		$CI->load->view('admin/login/footer_view', $data);
	}
}
