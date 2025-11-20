<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Persons extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->sort_info 			= array('field' => 'sort_order', 'type' => 'ASC');
		$this->sortable 			= true;
		$this->controller_name		= 'Persons';
		$this->front_link			= '{item_page_alias}/{alias}';
		$this->front_controllers_id	= 11;
		require('common/construct_2.php');
		$this->fields		= array(
			// 'image'					=> array('type'=>'img',		'label'=>'Image', 'srcset'=>true, 'path'=>'/uploads/persons/'),
			'image'					=> (!empty($GLOBALS['settings']['person_image_ckfinder'])) ?  array('type' => 'image',	'label' => 'Image') : array('type' => 'img',		'label' => 'Image', 'srcset' => true, 'path' => '/uploads/persons/'),
			//	'link'					=> array('type'=>'text',	'label'=>'Link'),
			'socials'				=> array('type' => 'textarea', 'label' => 'Socials'),
			'status'				=> array('type' => 'select',	'label' => 'Status', 'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
		);
		$this->fields_lang	= array(
			'name'					=> array('type' => 'text', 	'label' => 'Name', 'required' => true, 'table_show' => true),
			'alias'					=> array('type' => 'text', 	'label' => 'Alias'),
			'link'					=> array('type' => 'text', 	'label' => 'External link'),
			'position'				=> array('type' => 'text', 	'label' => 'Position'),
			// 'content'				=> array('type'=>'textarea','label'=>'Content', 'ckeditor'=>true),
			// added content types to person
			'content'				=> (!empty($GLOBALS['settings']['person_with_full_content'])) ? array('type' => 'content',	'label' => 'Content', 'content_types' => array('text', 'images')) : array('type' => 'textarea', 'label' => 'Content', 'ckeditor' => true),
			'seo_title'				=> array('type' => 'text', 	'label' => 'SEO Title', 'tab' => 'info'),
			'seo_keywords'			=> array('type' => 'text', 	'label' => 'SEO Keywords', 'tab' => 'info'),
			'seo_description'		=> array('type' => 'text', 	'label' => 'SEO Description', 'tab' => 'info')
		);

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
