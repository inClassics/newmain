<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Albums extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->sort_info 			= array('field' => 'date', 'type' => 'DESC');
		$this->controller_name		= 'Albums';
		$this->front_link			= '{item_page_alias}/{alias}';
		$this->front_controllers_id	= 5;
		require('common/construct_2.php');
		$this->fields		= array(
			'date'					=> array('type' => 'datetime',		'label' => 'Publish Date', 'tab' => 'info', 'date' => true, 'table_show' => true),
			'services'				=> array('type' => 'textarea',		'label' => 'Services'),
			'spotify'				=> array('type' => 'text',			'label' => 'Spotify'),
			'image'					=> array('type' => 'img',				'label' => 'Image', 'srcset' => true, 'width' => 640, 'height' => 640, 'thumb' => true, 'path' => '/uploads/albums/'),
			'performers_ids'		=> array('type' => 'select_multiple',	'label' => 'Performers', 'table' => 'persons', 'lang' => true, 'empty' => true),
			'status'				=> array('type' => 'select',			'label' => 'Status', 'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
		);

		$this->fields_lang	= array(
			'name'					=> array('type' => 'text', 	'label' => 'Name', 'required' => true, 'table_show' => true),
			'alias'					=> array('type' => 'text', 	'label' => 'Alias', 'required' => true),
			'h1'					=> array('type' => 'text', 	'label' => 'Title (h1)', 'tab' => 'info'),
			'label'					=> array('type' => 'text',	'label' => 'Label'),
			'content'				=> (!empty($GLOBALS['settings']['alternative_albums_item'])) ? array('type' => 'content',	'label' => 'Content', 'content_types' => array('text', 'images', 'chess', 'newests', 'cards')) : array('type' => 'textarea', 'label' => 'Content', 'ckeditor' => true),
			'performers'			=> array('type' => 'textarea', 'label' => 'Performers', 'ckeditor' => true),
			'tracks'				=> array('type' => 'textarea', 'label' => 'Tracks', 'ckeditor' => true),
			'quotes'				=> array('type' => 'textarea', 'label' => 'Quotes (within ' . htmlspecialchars('<hr>') . ')', 'ckeditor' => true),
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
