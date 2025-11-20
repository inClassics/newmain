<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Controllers extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->controller_name	= 'Controllers';
		$this->sort_info 		= array('field' => 'ID', 'type' => 'ASC');
		$this->sortable 		= false;
		require('common/construct_2.php');
		$this->fields			= array(
			'name'		=> array('type' => 'text', 		'label' => 'Name', 'required' => true, 'table_show' => true),
			'alias'		=> array('type' => 'text', 		'label' => 'Alias', 'required' => true),
			'routes'	=> array('type' => 'textarea',	'label' => 'Routes'),
			'status'	=> array('type' => 'select',		'label' => 'Status', 'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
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
