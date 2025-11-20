<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Events extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->sort_info 			= array('field' => 'inc_date_start', 'type' => 'DESC');
		$this->controller_name		= 'Events';
		$this->front_link			= '{item_page_alias}/{id}-{alias}';
		$this->front_controllers_id	= 4;
		$this->copy_item			= true;
		$this->depends_array_lang 	= array('events_labels' => true);
		$this->depends_array 		= array('events_labels' => array());
		require('common/construct_2.php');
		$this->fields		= array(
			'locations_id'			=> array('type' => 'select_ajax',	'label' => 'Location', 'table' => 'events_locations', 'required' => false, 'nullified' => true, 'filter' => true, 'empty' => true),
			'events_labels_id'		=> array('type' => 'select', 	'label' => 'Event types', 'options' => @$this->fields_depends['events_labels'], 'nullified' => true, 'filter' => true),
			// 'date'					=> array('type' => 'datetime',	'label' => 'Event Date', 'date' => true, 'table_show' => true, 'required' => true),
			// 'date_end'				=> array('type' => 'datetime',	'label' => 'Event Date end'),
			'inc_date_start'				=> array('type' => 'date',	'label' => 'Event Date Start', 'table_show' => true, 'required' => true),
			'inc_time_start'				=> array('type' => 'inc__time',	'label' => 'Event Time Start'),

			'inc_date_end'				=> array('type' => 'date',	'label' => 'Event Date End'),
			'inc_time_end'				=> array('type' => 'inc__time',	'label' => 'Event Time End'),



			'image'					=> array('type' => 'image',		'label' => 'Image', 'path' => 'Events'),
			'image_mobile'			=> array('type' => 'image',		'label' => 'Image (mobile)', 'path' => 'Events'),
			'video'					=> array('type' => 'text',		'label' => 'Video'),
			'custom_location_name'					=> array('type' => 'text', 		'label' => 'Location Name', 'tab' => 'location'),

			'countries_id'			=> array('type' => 'select_ajax', 'label' => 'Country', 'table' => 'countries', 'nullified' => true, 'empty' => true, 'tab' => 'location'),
			'city'					=> array('type' => 'text', 		'label' => 'City', 'tab' => 'location'),
			'location'				=> array('type' => 'text', 		'label' => 'Location', 'tab' => 'location'),
			'phone'					=> array('type' => 'text',		'label' => 'Phone', 'tab' => 'location'),
			'site_link'				=> array('type' => 'text',		'label' => 'Web Site', 'tab' => 'location'),
			'tickets'				=> array('type' => 'text',		'label' => 'Tickets'),
			'status'				=> array('type' => 'select',		'label' => 'Status', 'options' => @$this->fields_depends['yes__no'], 'null_option' => true),
		);
		$default_program = !empty($GLOBALS['translations']['program']) ? $GLOBALS['translations']['program'] : 'Program';
		$program_label = sprintf('Program title (default "%s")', $default_program);
		$this->fields_lang	= array(
			'name'					=> array('type' => 'text', 		'label' => 'Name', 'required' => true, 'table_show' => true),
			'alias'					=> array('type' => 'text', 		'label' => 'Alias', 'required' => true),
			'link'					=> array('type' => 'text', 		'label' => 'External link'),
			'h1'					=> array('type' => 'text', 		'label' => 'Title (h1)', 'tab' => 'info'),
			'program_title'  => array('type' => 'text', 'label' => $program_label),

			'content'				=> array('type' => 'content', 	'label' => 'Content', 'content_types' => array('event'), 'events2persons' => true),
			'additional_content'				=> array('type' => 'content',	'label' => 'Content', 'content_types' => array('event', 'text', 'images', 'chess', 'newests', 'cards')),
			'seo_title'				=> array('type' => 'text', 		'label' => 'SEO Title', 'tab' => 'info'),
			'seo_keywords'			=> array('type' => 'text', 		'label' => 'SEO Keywords', 'tab' => 'info'),
			'seo_description'		=> array('type' => 'text', 		'label' => 'SEO Description', 'tab' => 'info')
		);

		$this->fields_tabs[] = array('name' => 'Custom location', 'alias' => 'location');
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
	public function copy($id = '')
	{
		require('common/copy.php');
	}
	public function delete($id = '')
	{
		require('common/delete.php');
	}
}
