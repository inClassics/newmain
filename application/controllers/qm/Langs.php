<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Langs extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->controller_name	= 'Langs';
		$this->sortable			= true;
		$this->sort_info 		= array('field' => 'sort_order', 'type' => 'ASC');
		require('common/construct_2.php');
		$this->fields = array(
			'name'		=> array('type' => 'text', 	'label' => 'Name', 			'required' => true, 'table_show' => true),
			'name_2'	=> array('type' => 'text', 	'label' => 'Name for menu', 	'required' => true, 'table_show' => true),
			'alias'		=> array('type' => 'text', 	'label' => 'Alias', 			'required' => true, 'table_show' => true),
			'hreflang'	=> array('type' => 'text', 	'label' => 'hreflang', 		'required' => true, 'table_show' => true),
			'image'		=> array('type' => 'image', 	'label' => 'Image', 			'required' => true, 'table_show' => true),
			'status'	=> array('type' => 'select',	'label' => 'Status', 			'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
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
