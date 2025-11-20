<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Site_socials extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->controller_name	= 'Socials';
		$this->width_item		= 12;
		$this->sort_info 		= array('field' => 'sort_order', 'type' => 'ASC');
		$this->sortable 		= true;
		require('common/construct_2.php');
		$this->fields		= array(
			'name'					=> array('type' => 'text', 	'label' => 'Name', 'required' => true, 'table_show' => true),
			'image'					=> array('type' => 'image', 	'label' => 'Image', 'required' => true),
			'link'					=> array('type' => 'text',	'label' => 'Link', 'required' => true),
			'status'				=> array('type' => 'select',	'label' => 'Status', 'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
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
