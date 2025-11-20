<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Users_alerts extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->sort_info 			= array('field' => 'sort_order', 'type' => 'DESC');
		$this->sortable 			= true;
		$this->controller_name		= 'Users alerts';
		require('common/construct_2.php');
		$this->fields_depends['yes_no']	= array(
			1 => array('id' => 1, 'name' => 'Simple'),
			2 => array('id' => 2, 'name' => 'Warning'),
			3 => array('id' => 3, 'name' => 'Info'),
		);
		$this->fields		= array(
			'name'					=> array('type' => 'text', 	'label' => 'Name', 	'required' => true, 'table_show' => true),
			'content'				=> array('type' => 'textarea', 'label' => 'Content', 'required' => true, 'table_show' => true, 'ckeditor' => true),
			'type'					=> array('type' => 'select', 	'label' => 'Type',  	'options' => @$this->fields_depends['yes_no'], 'null_option' => true),
			'status'				=> array('type' => 'select',	'label' => 'Status', 	'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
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
