<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Press_files extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->sort_info 			= array('field' => 'sort_order', 'type' => 'DESC');
		$this->sortable 			= true;
		$this->controller_name		= 'For press';
		$this->switch_info			= array('pinned' => 'Pinned');
		require('common/construct_2.php');
		$this->fields		= array(
			'image'					=> array('type' => 'img',		'label' => 'Image', 		'width' => 640, 'height' => 640, 'thumb' => true, 'path' => '/uploads/press_files/'),
			'date'					=> array('type' => 'datetime', 'label' => 'Event Date',  'date' => true, 'table_show' => true, 'nullified' => true),
			'pinned'				=> array('type' => 'select', 	'label' => 'Pinned',  	'options' => @$this->fields_depends['yes_no'], 'null_option' => true),
			'status'				=> array('type' => 'select',	'label' => 'Status', 		'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
		);

		$this->fields_lang	= array(
			'name'					=> array('type' => 'text', 	'label' => 'Name', 'required' => true, 'table_show' => true),
			'file'					=> array('type' => 'file', 	'label' => 'File'),
			'link'					=> array('type' => 'text', 	'label' => 'Link'),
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
