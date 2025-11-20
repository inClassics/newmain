<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Info_home_slides extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->sort_info 			= array('field' => 'sort_order', 'type' => 'ASC');
		$this->sortable 			= true;
		$this->controller_name		= 'Home slides';
		$this->multi_language_switch = true;
		require('common/construct_2.php');
		$this->fields		= array(
			'image'					=> array('type' => 'image',	'label' => 'Image'),
			'image_mobile'			=> array('type' => 'image',	'label' => 'Image (mobile)'),
			'video'					=> array('type' => 'file',	'label' => 'Video bg'),
			'status'				=> array('type' => 'select',	'label' => 'Status', 'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
		);

		$this->fields_lang	= array(
			'name'					=> array('type' => 'text', 	'label' => 'Name', 'table_show' => true),
			'link'					=> array('type' => 'text', 	'label' => 'Link'),
			'video_link'			=> array('type' => 'text', 	'label' => 'Video (play)'),
			'title'					=> array('type' => 'text', 	'label' => 'Title'),
			'subtitle'				=> array('type' => 'text', 	'label' => 'SubTitle'),
			'button_1'				=> array('type' => 'text', 	'label' => 'Button 1'),
			'button_1_link'			=> array('type' => 'text', 	'label' => 'Button 1 (link)'),
			'button_2'				=> array('type' => 'text', 	'label' => 'Button 2'),
			'button_2_link'			=> array('type' => 'text', 	'label' => 'Button 2 (link)'),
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
