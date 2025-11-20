<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Medias extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->sort_info 			= array('field' => 'date', 'type' => 'DESC');
		$this->controller_name		= 'Media';
		$this->front_link			= '{item_page_alias}/{alias}';
		$this->front_controllers_id	= 7;
		require('common/construct_2.php');
		$this->fields		= array(
			'date'					=> array('type' => 'datetime', 'label' => 'Publish Date', 'tab' => 'info', 'date' => true, 'table_show' => true),
			'source'				=> array('type' => 'text',	'label' => 'Source'),
			// 'image'					=> array('type' => 'img',		'label' => 'Image', 'srcset' => true, 'path' => '/uploads/medias/', 'max_width' => 5000, 'max_height' => 5000, 'max_size' => 5000, 'width' => 640, 'height' => 640, 'thumb' => true,),
			'image'					=> array('type' => 'image',	'label' => 'Image'),

			// 'images'				=> array('type' => 'images', 	'label' => 'Images', 'table' => 'medias_images', 'path' => '/uploads/medias/', 'max_width' => 5000, 'max_height' => 5000, 'max_size' => 5000, 'width' => 640, 'height' => 640, 'thumb' => true, 'allowed_types' => 'jpg|png|jpeg'),
			'images_ckfinder'					=> array('type' => 'images_ckfinder',	'label' => 'Images', 'table' => 'medias_ckfinder_images'),
			'images_ckfinder_view' => array(
				'type' => 'select',
				'label' => 'Gallery type',
				'options' => $GLOBALS['gallery_type'],
				'null_option' => false
			),


			'status'				=> array('type' => 'select',	'label' => 'Status', 'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
		);

		$this->fields_lang	= array(
			'name'					=> array('type' => 'text', 	'label' => 'Name', 'required' => true, 'table_show' => true),
			'alias'					=> array('type' => 'text', 	'label' => 'Alias', 'required' => true),
			'h1'					=> array('type' => 'text', 	'label' => 'Title (h1)', 'tab' => 'info'),
			'preview'				=> array('type' => 'text',	'label' => 'Preview'),
			'content'				=> array('type' => 'textarea', 'label' => 'Content', 'ckeditor' => true),
			'content_additional'				=> array('type' => 'content',	'label' => 'Additional Content', 'tab' => 'additional_content',  'content_types' => array('text', 'images', 'chess', 'newests', 'cards')),

			'seo_title'				=> array('type' => 'text', 	'label' => 'SEO Title', 'tab' => 'info'),
			'seo_keywords'			=> array('type' => 'text', 	'label' => 'SEO Keywords', 'tab' => 'info'),
			'seo_description'		=> array('type' => 'text', 	'label' => 'SEO Description', 'tab' => 'info')
		);

		$this->fields_tabs[] = array('name' => 'Info', 'alias' => 'info');
		$this->fields_tabs[] = array('name' => 'Additional Content', 'alias' => 'additional_content');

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
