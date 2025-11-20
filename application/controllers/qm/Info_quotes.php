<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Info_quotes extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->sort_info 			= array('field' => 'sort_order', 'type' => 'ASC');
		$this->sortable				= true;
		$this->multi_language_switch = true;
		$this->controller_name		= 'Quotes';
		require('common/construct_2.php');
		$this->fields		= array(
			'link'					=> array('type' => 'text', 		'label' => 'Link', 'table_show' => true),
			'status'				=> array('type' => 'select',		'label' => 'Status', 'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
		);

		$this->fields_lang	= array(
			'name'					=> array('type' => 'textarea', 	'label' => 'Name', 'required' => true, 'table_show' => true),
			'info'					=> array('type' => 'text', 		'label' => 'Info', 'table_show' => true),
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
