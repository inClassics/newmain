<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Admin_model extends CI_Model
{

	function __construct()
	{
		parent::__construct();
		$GLOBALS['admin_mod'] 	= true;
		$this->lang->load('admin');
		$this->load->model('admin_auth_model');
		$this->load->library('templates_admin');

		unset($_SESSION['QM_PRODUCTION_KCF']);

		if ((!$this->admin_auth_model->logged_in() or (!$this->admin_auth_model->is_admin() and !$this->admin_auth_model->is_moderator())) and $this->uri->segment(2) != 'login') {
			redirect('/' . @$GLOBALS['admin_root_url'] . 'login', 'refresh');
		}
		if ($this->admin_auth_model->logged_in()) {
			$_SESSION['QM_PRODUCTION_KCF'] 	= true;
		}

		$GLOBALS['menu_array'] = array(
			'menu_1'	=>	array(
				'name' => 'Content',
				'link' => '#',
				'icon' => '<i class="material-icons">article</i>',
				'items'	=> array_merge(
					array(
						'menus'				=>	array('name' => 'Menu', 				'link' => '/{adm}menus', 			'icon' => '<i class="material-icons">dynamic_feed</i>', 'has_children' => true),
						'news'				=>	array('name' => 'News', 				'link' => '/{adm}news', 			'icon' => '<i class="material-icons">message</i>'),
						'events'			=>	array('name' => 'Events', 			'link' => '/{adm}events', 		'icon' => '<i class="material-icons">event</i>'),
						'medias'			=>	array('name' => 'Media', 				'link' => '/{adm}medias', 		'icon' => '<i class="material-icons">play_arrow</i>'),
						'galleries'			=>	array('name' => 'Galleries', 			'link' => '/{adm}galleries', 		'icon' => '<i class="material-icons">collections</i>'),
						'albums'			=>	array('name' => 'Albums', 			'link' => '/{adm}albums', 		'icon' => '<i class="material-icons">album</i>'),

						'persons'			=>	array('name' => 'Persons', 			'link' => '/{adm}persons', 		'icon' => '<i class="material-icons">people</i>'),
						'press_files'		=>	array('name' => 'For press', 			'link' => '/{adm}press_files', 	'icon' => '<i class="material-icons">campaign</i>'),
						'compositions_page'		=>	array('name' => 'Compositions (page)', 			'link' => '/{adm}compositions_page', 	'icon' => '<i class="material-icons">insert_drive_file</i>'),
						'singles' => array(
							'name' => 'Singles',
							'link' => '/{adm}singles',
							'icon' => '<i class="material-icons">mic</i>'
						)
					),


				)
			),
			'menu_2'	=>	array(
				'name' => 'Information',
				'link' => '#',
				'icon' => '<i class="material-icons">info</i>',
				'items'	=> array(
					'info_home_slides'			=>	array('name' => 'Home slides', 		'link' => '/{adm}info_home_slides', 		'icon' => '<i class="material-icons">image</i>'),
					'info_contacts'				=>	array('name' => 'Contacts', 			'link' => '/{adm}info_contacts', 			'icon' => '<i class="material-icons">call</i>'),
					'info_socials'				=>	array('name' => 'Socials', 			'link' => '/{adm}info_socials', 			'icon' => '<i class="material-icons">share</i>'),
					'info_quotes'				=>	array('name' => 'Quotes', 			'link' => '/{adm}info_quotes', 			'icon' => '<i class="material-icons">format_quote</i>'),
					'events_locations'			=>	array('name' => 'Locations', 			'link' => '/{adm}events_locations', 		'icon' => '<i class="material-icons">place</i>'),
					'albums_services'			=>	array('name' => 'Albums services', 	'link' => '/{adm}albums_services', 		'icon' => '<i class="material-icons">mic</i>'),
					'countries'					=>	array('name' => 'Countries', 			'link' => '/{adm}countries', 				'icon' => '<i class="material-icons">flag</i>'),
					'compositions'				=>	array('name' => 'Compositions', 		'link' => '/{adm}compositions', 			'icon' => '<i class="material-icons">audio_file</i>'),
					'compositions_composers'	=>	array('name' => 'Composers', 			'link' => '/{adm}compositions_composers', 'icon' => '<i class="material-icons">diversity_1</i>'),
					'news_labels'				=>	array('name' => 'News labels', 		'link' => '/{adm}news_labels', 			'icon' => '<i class="material-icons">label</i>'),
					'events_labels'				=>	array('name' => 'Events labels', 		'link' => '/{adm}events_labels', 			'icon' => '<i class="material-icons">label</i>'),
					'newsletter'				=>	array('name' => 'Newsletter Subscribers', 		'link' => '/{adm}newsletter', 			'icon' => '<i class="material-icons">group</i>'),

				)
			),
			'menu_5'	=>	array(
				'name' => 'Settings',
				'link' => '#',
				'icon' => '<i class="material-icons">settings</i>',
				'items'	=> array(
					'site_settings'		=>	array('name' => 'Settings', 				'link' => '/{adm}site_settings', 'icon' => '<i class="material-icons">settings</i>'),
					'site_options'		=>	array('name' => 'Options (langs)', 		'link' => '/{adm}site_options', 'icon' => '<i class="material-icons">settings_suggest</i>'),
					'site_options_design'		=>	array('name' => 'Options (design)', 		'link' => '/{adm}site_options_design', 'icon' => '<i class="material-icons">settings_suggest</i>'),
					'translations'		=>	array('name' => 'Translations', 			'link' => '/{adm}translations', 'icon' => '<i class="material-icons">translate</i>'),
					'langs'				=>	array('name' => 'Langs', 					'link' => '/{adm}langs', 'icon' => '<i class="material-icons">language</i>'),
					'admins'			=>	array('name' => 'Administrators', 		'link' => '/{adm}admins', 'icon' => '<i class="material-icons">admin_panel_settings</i>'),
					'admins_groups'		=>	array('name' => 'Administrators (groups)', 'link' => '/{adm}admins_groups', 'icon' => '<i class="material-icons">manage_accounts</i>'),
				)
			),
		);

		$GLOBALS['privileges_array'] = $GLOBALS['menu_array'];

		if (!$this->admin_auth_model->is_admin) {
			if (correct_array(@$GLOBALS['menu_array'])) {
				foreach ($GLOBALS['menu_array'] as $menu_alias => $menu) {
					if (correct_array(@$menu['items'])) {
						$hide_parent_menu = true;
						foreach ($menu['items'] as $menu_alias_ => $menu_) {
							if (!isset($GLOBALS['current_admin']['privileges'][$menu_alias_])) {
								unset($GLOBALS['menu_array'][$menu_alias]['items'][$menu_alias_]);
							} else {
								$hide_parent_menu = false;
							}
						}
						if ($hide_parent_menu) {
							unset($GLOBALS['menu_array'][$menu_alias]);
						}
					} else if (!isset($GLOBALS['current_admin']['privileges'][$menu_alias])) {
						unset($GLOBALS['menu_array'][$menu_alias]);
					}
				}
			}
		}

		if (correct_array(@$GLOBALS['menu_array'])) {
			foreach ($GLOBALS['menu_array'] as $menu_alias => $menu) {
				if (correct_array(@$menu['items'])) {
					foreach ($menu['items'] as $menu_alias_ => $menu_) {
						if ($this->uri->segment(2) == $menu_alias_ or (preg_match_all('|' . $menu_alias_ . '|', $this->uri->segment(2), $q_m) and @$menu_['has_children'])) {
							$GLOBALS['menu_array'][$menu_alias]['active'] = true;
							$GLOBALS['menu_array'][$menu_alias]['items'][$menu_alias_]['active'] = true;
						}
					}
				} else if ($this->uri->segment(2) == $menu_alias or preg_match_all('|' . $menu_alias . '|', $this->uri->segment(2), $q_m)) {
					$GLOBALS['menu_array'][$menu_alias]['active'] = true;
				}
			}
		}
	}

	function privileges($current_user = false, $unit = false)
	{
		if ($this->admin_auth_model->is_admin()) {
			$privileges = array('create' => true, 'edit' => true, 'delete' => true);
		} else {
			$privileges = @$current_user['privileges'][$unit];
			if (!is_array(@$current_user['privileges'][$unit])) {
				redirect('/' . @$GLOBALS['admin_root_url']);
			}
		}
		return $privileges;
	}
}
