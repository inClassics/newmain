<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class News_labels extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->sort_info 			= array('field' => 'sort_order', 'type' => 'ASC');
		$this->sortable				= true;
		$this->controller_name		= 'News labels';
		require('common/construct_2.php');
		$this->fields		= array(
			'color'					=> array('type' => 'text', 'label' => 'Color'),
			'color_bg'				=> array('type' => 'text', 'label' => 'Color BG'),
		);

		$this->fields_lang	= array(
			'name'					=> array('type' => 'text', 'label' => 'Name', 'required' => true, 'table_show' => true)
		);
		require('common/construct_3.php');
	}

	public function index($num = '')
	{
		require('common/index.php');
	}
	public function create()
	{
		require('common/create.php');
	}
	public function edit($id = '')
	{
		require('common/edit.php');
	}
	public function delete($id = '')
	{
		require('common/delete.php');
	}
}
