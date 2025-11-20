<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Menus_items extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->sort_info 			= array('field' => 'sort_order', 'type' => 'ASC');
		$this->sortable				= true;
		$this->controller_name		= 'Menus items';
		$this->width_item			= 12;
		$this->front_link			= '{alias}';
		$this->router_filter_field	= 'menus_id';
		$this->depends_array_lang 	= array('menus' => true, 'pages' => true, 'menus_items' => true);
		$this->depends_array 		= array('controllers' => array(), 'menus' => array(), 'menus_items' => array('id !=' => $this->uri->segment(4), 'parent_id' => null, 'menus_id' => @$item['menus_id']));

		$this->fields_depends['page_view_id'] = $GLOBALS['page_view_id'];

		$this->fields_depends['header_gallery_style'] = [
			0 => ['id' => 0, 'name' => 'Slide'],
			1 => ['id' => 1, 'name' => 'Slideshow'],

		];
		require('common/construct_2.php');

		$this->fields		= array(
			'menus_id'				=> array('type' => 'select', 	'label' => 'Menu', 'options' => @$this->fields_depends['menus'], 'id' => 'menus_id', 'required' => true, 'filter' => true),
			'parent_id'				=> array('type' => 'select', 	'label' => 'Parent item', 'options' => $this->fields_depends['menus_items'], 'id' => 'parent_id', 'nullified' => true),
			'controllers_id'		=> array('type' => 'select', 	'label' => 'Page type', 'options' => @$this->fields_depends['controllers'], 'required' => true, 'id' => 'item_controllers_id'),
			'page_view'				=> array('type' => 'text', 	'label' => 'Special page (simple page)', 'class' => 'controllers_type controllers_type_2'),
			'page_view_id'		=> array('type' => 'select', 	'label' => 'Additional page type', 'options' => $this->fields_depends['page_view_id'], 'required' => false, 'id' => 'page_view_id'),
			'news_types_id'			=> array('type' => 'select', 	'label' => 'News type (news)', 'options' => @$GLOBALS['news_types'], 'class' => 'controllers_type controllers_type_3', 'nullified' => true),
			'events_types_id'		=> array('type' => 'select', 	'label' => 'Events type (events)', 'options' => @$GLOBALS['events_types'], 'class' => 'controllers_type controllers_type_4', 'nullified' => true),
			'image_mobile'				=> array('type' => 'images_ckfinder',	'label' => 'Images (mobile view)', 'table' => 'menu_items_ckfinder_images_mobile'),

			'images'				=> array('type' => 'images_ckfinder',	'label' => 'Images (desktop view)', 'table' => 'menu_items_ckfinder_images'),
			'header_gallery_style'		=> array('type' => 'select', 	'label' => 'Header gallery style', 'options' => $this->fields_depends['header_gallery_style'], 'required' => false),

			'per_page'				=> array('type' => 'text', 	'label' => 'Pagination (per page)', 'nullified' => true),
			'status'				=> array('type' => 'select',	'label' => 'Status', 'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
			'custom_js'					=> array('type' => 'textarea', 	'label' => 'Custom JS', 'class' => 'code-editor code-editor-js', 'tab' => 'custom_code'),
			'custom_css'					=> array('type' => 'textarea', 	'label' => 'Custom CSS', 'class' => 'code-editor code-editor-css', 'tab' => 'custom_code'),
		);

		$this->fields_lang	= array(
			'name'					=> array('type' => 'text', 	'label' => 'Name', 'required' => true, 'table_show' => true, 'tab' => 'content'),
			'alias'					=> array('type' => 'text', 	'label' => 'Alias', 'required' => true, 'tab' => 'content'),
			'h1'					=> array('type' => 'text', 	'label' => 'Title (h1)', 'tab' => 'content'),
			'content'				=> array('type' => 'content',	'label' => 'Content', 'tab' => 'content'),
			// 'content'				=> array('type' => 'content',	'label' => 'Content', 'content_types' => array('text', 'images', 'chess', 'event', 'newests', 'cards'), 'tab' => 'content', 'events2persons' => true),

			'hero_title' => array('type' => 'text', 	'label' => 'Hero Title', 'tab' => 'hero_content'),
			'hero_subtitle' => array('type' => 'text', 	'label' => 'Hero Subtitle', 'tab' => 'hero_content'),
			'hero_btn_1_txt' => array('type' => 'text', 	'label' => 'Button text', 'tab' => 'hero_content'),
			'hero_btn_1_link' => array('type' => 'text', 	'label' => 'Button link', 'tab' => 'hero_content'),
			'hero_btn_2_txt' => array('type' => 'text', 	'label' => 'Button text', 'tab' => 'hero_content'),
			'hero_btn_2_link' => array('type' => 'text', 	'label' => 'Button link', 'tab' => 'hero_content'),
			'hero_link' => array('type' => 'text', 	'label' => 'Hero link', 'tab' => 'hero_content'),
			'hero_video_link' => array('type' => 'text', 	'label' => 'Hero video link', 'tab' => 'hero_content'),






			'seo_title'				=> array('type' => 'text', 	'label' => 'SEO Title', 'tab' => 'seo'),
			'seo_keywords'			=> array('type' => 'text', 	'label' => 'SEO Keywords', 'tab' => 'seo'),
			'seo_description'		=> array('type' => 'text', 	'label' => 'SEO Description', 'tab' => 'seo')
		);

		$this->fields_tabs[] = array('name' => 'Main', 	'alias' => '');
		$this->fields_tabs[] = array('name' => 'Content', 'alias' => 'content');
		$this->fields_tabs[] = array('name' => 'SEO', 	'alias' => 'seo');
		$this->fields_tabs[] = array('name' => 'Hero Content', 	'alias' => 'hero_content');
		$this->fields_tabs[] = array('name' => 'Page Settings', 	'alias' => 'page_settings');
		$this->fields_tabs[] = array('name' => 'Custom Code', 	'alias' => 'custom_code');



		$this->breadcrumbs[]		=	array('name' => 'Menu', 'link' => '/' . @$GLOBALS['admin_root_url'] . 'menus');
		require('common/construct_3.php');
	}

	public function index($num = '')
	{
		$this->fields_lang['menus_id'] = array('type' => 'select', 'label' => 'Menu', 'options' => @$this->fields_depends['menus'], 'required' => true, 'table_show' => true);
		if (empty($_GET['search']['menus_id'])) {
			$_GET['search']['menus_id'] = -10;
		}
		require('common/index.php');
	}
	public function create()
	{
		require('common/create.php');
	}
	public function edit($id = '')
	{
		$this->fields_tabs['content']['active'] = true;
		require('common/edit.php');
	}
	//	public function copy($id='')	{require ('common/copy.php');}
	public function delete($id = '')
	{
		require('common/delete.php');
	}
	public function menus_items_ids($id = '')
	{
		if (isset($_POST['exception_id']) and is_numeric($_POST['exception_id']) and $_POST['exception_id'] > 0) {
			$item = $this->autoload_model->get_item($this->unit, $_POST['exception_id']);
			$this->db->where($this->unit . '.id !=', $_POST['exception_id']);
			$this->db->where('parent_id', null);
		}

		$this->db->join($this->unit . '_texts', $this->unit . '.id = ' . $this->unit . '_texts.id AND ' . $this->unit . '_texts.langs_id=' . intval(@$GLOBALS['default_lang']['id']), 'inner');
		$this->db->where('menus_id', @$_POST['menus_id']);
		$this->db->where('parent_id', null);
		$this->db->order_by('sort_order', 'ASC');
		$query = $this->db->get('menus_items')->result_array();
		echo '<option></option>';
		foreach ($query as $q) {
			echo '<option value="' . @$q['id'] . '"' . ((@$item['parent_id'] == $q['id']) ? ' selected' : '') . '>' . @$q['name'] . '</option>';
		}
	}
}
