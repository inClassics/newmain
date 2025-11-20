<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Albums_services extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->sort_info 			= array('field' => 'sort_order', 'type' => 'DESC');
		$this->sortable 			= true;
		$this->controller_name		= 'Albums services';
		require('common/construct_2.php');
		$this->fields		= array(
			'name'					=> array('type' => 'text', 	'label' => 'Name', 'required' => true, 'table_show' => true),
			'image'					=> array('type' => 'img',		'label' => 'Image',  'width' => 320, 'height' => 320, 'thumb' => true, 'path' => '/uploads/albums_services/'),
			'links'					=> array('type' => 'textare',	'label' => 'Links'),
			'status'				=> array('type' => 'select',	'label' => 'Status', 'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
		);
		$this->fields_lang	= array();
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
