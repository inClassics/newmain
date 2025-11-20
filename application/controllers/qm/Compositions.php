<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Compositions extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->sort_info 			= array('field' => 'sort_order', 'type' => 'ASC');
		$this->sortable				= true;
		$this->controller_name		= 'Compositions';
		$this->width_item			= 12;
		$this->depends_array_lang 	= array('compositions_composers' => true, 'compositions_instruments' => true);
		$this->depends_array 		= array('compositions_composers' => array(), 'compositions_instruments' => array());
		$this->depends_array_sorting_lang = array('compositions_composers' => array('sort_field' => 'name', 'sort_type' => 'ASC'));
		require('common/construct_2.php');

		$this->fields		= array(
			'composers_id'			=> array(
				'type' => 'select',
				'label' => 'Composers',
				'options' => @$this->fields_depends['compositions_composers'],
				'nullified' => true,
				'select_2' => true,
				'filter' => true,
				'table_show' => true,
				'label_info' => '<a href="/' . @$this->config->item('administrator_folder') . 'compositions_composers/create" target="_blank">Add new</a>',
			),
			'status'				=> array('type' => 'select',	'label' => 'Status', 'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
		);

		$this->fields_lang	= array(
			'name'					=> array('type' => 'text', 			'label' => 'Name', 	'required' => true, 'table_show' => true),
			//	'title'					=> array('type'=>'text', 			'label'=>'Title'),
			//	'subtitle'				=> array('type'=>'text', 			'label'=>'Subtitle'),
			'persons'				=> array('type' => 'select_multiple',	'label' => 'Persons', 'table' => 'persons', 'multiple' => true, 'empty' => true),
			'content'				=> array('type' => 'textarea',		'label' => 'Content', 'ckeditor' => true),
		);

		$this->fields_tabs[] = array('name' => 'Content', 'alias' => '');
		$this->fields_tabs[] = array('name' => 'Images', 'alias' => 'images');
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
