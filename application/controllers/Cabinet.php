<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Cabinet extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		if (!@$GLOBALS['current_user'] and $this->uri->segment(2) != 'login') {
			redirect('/cabinet/login');
		}
	}

	public function index()
	{
		//	$data['seo'] = $this->autoload_model->seo($data['item_page']);

		$this->templates->template_cabinet_view(@$data, 'main_view');
	}

	public function library()
	{
		//	$data['seo'] = $this->autoload_model->seo($data['item_page']);

		$this->templates->template_cabinet_view(@$data, 'library_view');
	}

	public function shedule()
	{
		//	$data['seo'] = $this->autoload_model->seo($data['item_page']);

		$this->templates->template_cabinet_view(@$data, 'shedule_view');
	}

	public function options()
	{
		//	$data['seo'] = $this->autoload_model->seo($data['item_page']);

		$this->templates->template_cabinet_view(@$data, 'options_view');
	}

	public function login()
	{
		//	$data['seo'] = $this->autoload_model->seo($data['item_page']);

		$this->templates->template_cabinet_auth_view(@$data, 'login_view');
	}


	public function logout()
	{
		ob_start();
		$this->auth_model->logout();
		redirect('/cabinet/login', 'redirect');
	}
}
