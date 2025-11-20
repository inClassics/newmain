<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Site_settings extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->controller_name	= 'Settings';
		require('common/construct_2.php');
		$this->fields_depends['type'] = array(
			0	=>	array('id' => 0, 'name' => 'Text'),
			1	=>	array('id' => 1, 'name' => 'HTML'),
			2	=>	array('id' => 2, 'name' => 'Image (file manager)'),
			3	=>	array('id' => 3, 'name' => 'File (file manager)'),
			4	=>	array('id' => 4, 'name' => 'Images'),
		);
		$this->fields		= array(
			'name'					=> array('type' => 'text', 	'label' => 'Name', 				'required' => true, 'table_show' => true),
			'alias'					=> array('type' => 'text', 	'label' => 'Alias', 				'required' => true, 'table_show' => true),
			'explainer'				=> array('type' => 'textarea', 'label' => 'Explenation', 'ckeditor' => true),

			'status'				=> array('type' => 'select',	'label' => 'Status', 				'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
			'type'					=> array('type' => 'select', 	'label' => 'Type', 				'required' => true, 'options' => $this->fields_depends['type'], 'id' => 'type_select', 'null_option' => true),
			'text'					=> array('type' => 'textarea', 'label' => 'Text', 				'id' => 'type_0'),
			'html'					=> array('type' => 'textarea', 'label' => 'HTML', 				'id' => 'type_1', 'ckeditor' => true),
			'image'					=> array('type' => 'image',	'label' => 'Image (file manager)', 'id' => 'type_2'),
			'file'					=> array('type' => 'file',	'label' => 'File (file manager)', 'id' => 'type_3'),
			'images'				=> array('type' => 'photos',	'label' => 'Images', 				'id' => 'type_4'),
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
