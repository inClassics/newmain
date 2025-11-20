<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Home extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		if (!$this->ion_auth->logged_in()) {
			redirect('login', 'refresh');
		}
	}

	public function index()
	{
		$data['title_head'] = 'Home';

		$this->templates->content_main_view($data);
	}
}
