<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Redirects extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->sort_info 		= array('field' => 'id', 'type' => 'DESC');
		$this->sortable			= false;
		$this->controller_name	= '301 redirect';
		require('common/construct_2.php');
		$this->fields		= array(
			'name'			=> array('type' => 'text', 'label' => 'Name', 		'required' => false, 'table_show' => true),
			'from'			=> array('type' => 'text', 'label' => 'URL from', 	'required' => true, 'table_show' => true),
			'to'			=> array('type' => 'text', 'label' => 'URL to', 	'required' => true, 'table_show' => true),
			'status'		=> array('type' => 'select',	'label' => 'Status', 'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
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
