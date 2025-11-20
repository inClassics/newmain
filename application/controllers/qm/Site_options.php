<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Site_options extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->controller_name	= 'Options (langs)';
		$this->sort_info 		= array('field' => 'id', 'type' => 'DESC');
		$this->width_item 		= 12;
		require('common/construct_2.php');
		$this->fields		= array(
			'name'					=> array('type' => 'text', 	'label' => 'Name', 		'required' => true, 'table_show' => true),
			'alias'					=> array('type' => 'text', 	'label' => 'Alias', 		'required' => true),
			'status'				=> array('type' => 'select',	'label' => 'Status', 		'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
		);
		$this->fields_lang	= array(
			'value'					=> array('type' => 'textarea', 'label' => 'Text'),
			'value_html'			=> array('type' => 'textarea', 'label' => 'Content', 	'ckeditor' => true)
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
