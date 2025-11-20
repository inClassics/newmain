<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class News extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->sort_info 			= array('field' => 'date', 'type' => 'DESC');
		$this->controller_name		= 'News';
		$this->multi_language_switch = true;
		$this->front_link			= '{item_page_alias}/{alias}';
		$this->front_controllers_id	= 3;
		$this->switch_info 			= array('on_home' => 'Hero', 'on_top' => 'Fixed');
		$this->depends_array_lang 	= array('news_labels' => true);
		$this->depends_array 		= array('news_labels' => array());
		require('common/construct_2.php');
		$this->fields		= array(
			'news_labels_id'		=> array('type' => 'select', 	'label' => 'Label', 'options' => @$this->fields_depends['news_labels'], 'nullified' => true, 'filter' => true),
			'date'					=> array('type' => 'datetime', 'label' => 'Publish Date', 'date' => true, 'table_show' => true),
			'image'					=> array('type' => 'image',	'label' => 'Image'),
			'image_mobile'			=> array('type' => 'image',	'label' => 'Image (mobile)', 'path' => 'Events'),
			'on_home'				=> array('type' => 'select',	'label' => 'Hero', 	'options' => @$this->fields_depends['yes_no'], 'null_option' => true),
			//	'type'					=> array('type'=>'select',	'label'=>'Status', 	'options'=>@$this->fields_depends['yes__no'], 'null_option'=>true),
			'on_top'				=> array('type' => 'select',	'label' => 'Fixed', 	'options' => @$this->fields_depends['yes_no'], 'null_option' => true),
			'status'				=> array('type' => 'select',	'label' => 'Status', 	'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
		);
		$this->fields_lang	= array(
			'name'					=> array('type' => 'text', 	'label' => 'Name', 'required' => true, 'table_show' => true),
			'alias'					=> array('type' => 'text', 	'label' => 'Alias', 'required' => true),
			'link'					=> array('type' => 'text', 	'label' => 'External link'),
			'h1'					=> array('type' => 'text', 	'label' => 'Title (h1)', 'tab' => 'info'),
			'preview'				=> array('type' => 'textarea', 'label' => 'Intro'),
			'content'				=> array('type' => 'content',	'label' => 'Content', 'content_types' => array('text', 'images', 'chess', 'newests', 'cards')),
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
