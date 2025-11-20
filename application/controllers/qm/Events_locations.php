<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Events_locations extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->sort_info 			= array('field' => 'sort_order', 'type' => 'ASC');
		$this->sortable 			= true;
		$this->controller_name		= 'Locations';
		$this->depends_array_lang 	= array('countries' => true);
		$this->depends_array 		= array('countries' => array());
		require('common/construct_2.php');
		$this->fields		= array(
			'name'					=> array('type' => 'text', 	'label' => 'Name', 'required' => true, 'table_show' => true),
			'countries_id'			=> array('type' => 'select', 	'label' => 'Country', 'options' => @$this->fields_depends['countries'], 'required' => true, 'filter' => true, 'table_show' => true, 'switch_select' => true),
			'countries_id'			=> array('type' => 'select_ajax', 'label' => 'Country', 'table' => 'countries', 'nullified' => true, 'empty' => true, 'table_show' => true, 'switch_select' => true),
			'city'					=> array('type' => 'text', 	'label' => 'City'),
			'location'				=> array('type' => 'text', 	'label' => 'Location'),
			'phone'					=> array('type' => 'text',	'label' => 'Phone'),
			'link'					=> array('type' => 'text',	'label' => 'Web Site'),
			'status'				=> array('type' => 'select',	'label' => 'Status', 'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
		);

		$this->fields_lang	= array();

		$this->fields_tabs[] = array('name' => 'Info', 'alias' => 'info');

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
