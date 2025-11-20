<?php
if (@$this->privileges['edit']) {
	////////START////////
	if (correct_array(@$this->langs) and correct_array(@$this->fields_lang)) {
		$this->multi_language = true;
	}
	$data['unit'] 				= $this->unit;
	$data['item'] 				= $this->autoload_model->get_item($data['unit'], $id);

	if ($data['item']) {
		if (@$this->multi_language == true) {
			$data['item_langs'] = $this->autoload_model->get_item_langs($data['unit'], $data['item']['id']);
		}
		if (@$this->multi_language == true and @$data['item_langs'][1][$this->name_alias]) {
			$data['title_head'] 		= '#' . @$data['item']['id'] . ' - ' . @$data['item_langs'][1][$this->name_alias] . ' - (' . $this->controller_name . ')';


			$data['title_breadcrumbs'] 	= '#' . @$data['item']['id'] . ' - ' . @$data['item_langs'][1][$this->name_alias];
		} else {
			$data['title_head'] 		= '#' . @$data['item']['id'] . ' - ' . @$data['item'][$this->name_alias] . ' - (' . $this->controller_name . ')';
			$data['title_breadcrumbs'] 	= '#' . @$data['item']['id'] . ' - ' . @$data['item'][$this->name_alias];
		}
		if ($this->session->flashdata('updated')) {
			$data['updated'] = $this->session->flashdata('updated');
		}
		if ($this->session->flashdata('added')) {
			$data['added'] = $this->session->flashdata('added');
		}
		if (isset($_POST['item']) or (isset($_POST['item_langs']) and @$this->multi_language == true)) {
			$can_edit = true;
		} else {
			$can_edit = false;
		}
		foreach ($this->fields as $name => $field) {

			if ($field['type'] != 'img' and !isset($_POST['item'][$name]) and @$field['required'] == true) {
				$can_create = false;
			} else if ($field['type'] == 'img' and @$_FILES['img_' . $name]['error'] !== 0 and @$field['required'] == true) {

				$can_create = false;
			}
		}
		foreach ($this->fields as $name => $field) {
			if ($field['type'] == 'date') {
				$format = $GLOBALS['settings']['inc_date_format__admin'] ?? 'd m Y';

				if ($data['item'][$name] > 0) {
					$data['item'][$name] = date($format, $data['item'][$name]);
				} else {
					$data['item'][$name] = '';
				}
			}

			if ($field['type'] == 'inc__time') {
				$raw_time = $data['item'][$name];


				if (!empty($raw_time)) {
					$timestamp = strtotime($raw_time);

					if ($timestamp !== false) {
						// Save time consistently as 24h with seconds
						$data['item'][$name] = date('H:i:s', $timestamp);
					} else {
						$data['item'][$name] = $raw_time; // fallback in case of parse fail
					}
				} else {
					$data['item'][$name] = '';
				}
			}
			if ($field['type'] == 'checkbox') {
				$data['item'][$name] = json_decode($data['item'][$name], true);
			}
			if ($field['type'] == 'time') {

				if ($data['item'][$name] > 0) {
					$data['item'][$name] = $this->autoload_model->float_to_time($data['item'][$name]);
				} else {
					$data['item'][$name] = '';
				}
			}
		}
		if (@$this->multi_language == true and count(@$this->fields_lang) > 0 and is_array(@$this->fields_lang)) {
			foreach ($this->fields_lang as $name => $field) {
				foreach ($this->langs as $lang) {
					if ($field['type'] == 'date') {
						if ($data['item_langs'][$lang['id']][$name] > 0) {
							$data['item_langs'][$lang['id']][$name] = date('d.m.Y', $data['item'][$name]);
						} else {
							$data['item_langs'][$lang['id']][$name] = '';
						}
					}
					if ($field['type'] == 'checkbox') {
						$data['item_langs'][$lang['id']][$name] = json_decode($data['item_langs'][$lang['id']][$name], true);
					}
					if ($field['type'] == 'time') {
						if ($data['item_langs'][$lang['id']][$name] > 0) {
							$data['item_langs'][$lang['id']][$name] = $this->autoload_model->float_to_time($data['item_langs'][$lang['id']][$name]);
						} else {
							$data['item_langs'][$lang['id']][$name] = '';
						}
					}
				}
			}
		}

		if ($this->front_link) {
			if ($this->front_link) {
				$item_lang_id = false;
				foreach ($data['item_langs'] as $lang) {
					if (!$item_lang_id and @$lang['status_lang'] == 1) {
						$item_lang_id = @$lang['langs_id'];
					} else if ($item_lang_id and @$lang['status_lang'] == 1 and @$lang['id'] == @$GLOBALS['default_lang']['id']) {
						$item_lang_id = @$lang['langs_id'];
					}
				}
			}
			$front_langs_menu_item	= false;
			if (intval($this->front_controllers_id) > 0 and $this->db->table_exists('menus_items')) {
				if ($this->db->table_exists('menus_items_texts')) {
					$front_langs_menu_item	= true;
					$front_page_langs = array();
					foreach ($this->langs as $lang) {
						$join_array_lang = array(
							array(
								'table'		=>	'menus_items_texts',
								'condition'	=>	'menus_items.id = menus_items_texts.id AND menus_items_texts.langs_id=' . intval(@$lang['id']),
								'type'		=>	'inner'
							)
						);
						$front_page_lang = $this->autoload_model->get_items('menus_items', array('controllers_id' => $this->front_controllers_id), $join_array_lang);
						if (!empty($front_page_lang[0]['alias'])) {
							$front_page_langs[$lang['id']] = @$front_page_lang[0]['alias'];
						}
					}
					$front_page = @$front_page_langs[@$item_lang_id];
				} else {
					$front_page = $this->autoload_model->get_items('menus_items', array('controllers_id' => $this->front_controllers_id));
					if (!empty($front_page[0]['alias'])) {
						$front_page = @$front_page[0]['alias'];
					}
				}
			}

			preg_match_all('/\{(.*?)\}/', $this->front_link, $q_m);
			if (!empty($item_lang_id)) {
				$data['item']['front_link'] 			= '/' . @$GLOBALS['langs'][$item_lang_id]['alias_url'] . $this->front_link;
			} else {
				$data['item']['front_link'] 			= '/' . @$GLOBALS['current_lang']['alias_url'] . $this->front_link;
			}

			if (!empty($item_lang_id)) {
				$data['item']['front_link'] 			= preg_replace('|{item_page_alias}/|', @$front_page_langs[$item_lang_id] . ((!empty($front_page_langs[$item_lang_id])) ? '/' : ''), $data['item']['front_link']);
			} else {
				$data['item']['front_link'] 			= preg_replace('|{item_page_alias}/|', @$front_page . ((!empty($front_page)) ? '/' : ''), $data['item']['front_link']);
			}

			if (correct_array($q_m[0])) {
				foreach ($q_m[0] as $var) {
					$data['item']['front_link'] 		= preg_replace('|' . $var . '|', @$data['item_langs'][$item_lang_id][preg_replace('/(\{|\})/', '', $var)], $data['item']['front_link']);
				}
			}

			if (empty($data['item']['front_link'])) {
				unset($data['item']['front_link']);
			}

			if (!empty(@$data['item_langs'][$item_lang_id]['link'])) {
				$data['item']['front_link'] = @$data['item_langs'][$item_lang_id]['link'];
			}
		}

		if ($can_edit) {
			foreach ($this->fields as $name => $field) {
				if (isset($_POST['item'][$name])) {
					if ($field['type'] == 'datetime') {
						$_POST['item'][$name] = strtotime($_POST['item'][$name] . ':00');
					}
					if ($field['type'] == 'date') {
						$format = $GLOBALS['settings']['inc_date_format__admin'] ?? 'd m Y';
						$input = $_POST['item'][$name];

						$dt = DateTime::createFromFormat($format, $input);
						if ($dt && $dt->getTimestamp()) {
							$_POST['item'][$name] = $dt->getTimestamp();
						} else {
							$_POST['item'][$name] = null; // or fallback
						}
						// $_POST['item'][$name] = strtotime($_POST['item'][$name]);
					}
					if ($field['type'] == 'time') {
						$_POST['item'][$name] = $this->autoload_model->time_to_float($_POST['item'][$name]);
					}
					if ($field['type'] == 'inc__time') {
						$input = trim($_POST['item'][$name]);
						$format = $GLOBALS['settings']['inc_time_format__admin'] ?? 'H:i';

						// Try to parse the input
						$timestamp = strtotime($input);

						if ($timestamp !== false) {
							// Save in consistent format (e.g., always 24h with seconds)
							$_POST['item'][$name] = date('H:i:s', $timestamp);
						} else {
							$_POST['item'][$name] = $input; // fallback
						}
					}
				}

				if ($field['type'] == 'image' && !empty($_POST['item'][$name])) {
					$url_path = parse_url($_POST['item'][$name], PHP_URL_PATH);
					$folder_path = dirname($url_path);
					$filename = basename($url_path);
					$thumb_folder = $folder_path . '/thumb';

					$source = $_SERVER['DOCUMENT_ROOT'] . urldecode($url_path);
					$thumb_path = $_SERVER['DOCUMENT_ROOT'] . $thumb_folder . '/' . $filename;

					if (!is_dir($_SERVER['DOCUMENT_ROOT'] . $thumb_folder)) {
						mkdir($_SERVER['DOCUMENT_ROOT'] . $thumb_folder, 0755, true);
					}

					if (!file_exists($thumb_path)) {
						create_thumb($source, $thumb_path, 400, 300);
					}
				}
				if ($field['type'] == 'select_multiple' or $field['type'] == 'photos' or $field['type'] == 'content') {

					if (correct_array(@$_POST['item'][$name]) and $field['type'] == 'content') {
						$sort_order = array_column(@$_POST['item'][$name], 'sort_order');
						array_multisort($sort_order, SORT_DESC, @$_POST['item'][$name]);
						$time_array = array();
						$ic_block_counter = 1;
						foreach ($_POST['item'][$name] as $ic_block) {
							$ic_block['sort_order'] = $ic_block_counter;
							$time_array[$ic_block_counter] = $ic_block;
							$ic_block_counter++;
						}
						$_POST['item'][$name] = $time_array;
					}
					$_POST['item'][$name] = json_encode(@$_POST['item'][$name]);
				}
				if ($field['type'] == 'img') {

					$upload_image = $this->autoload_model->upload_image('img_', $name, $field, $data['item'][$name]);
					$_POST['item'][$name] = @$upload_image['image'];
				}
				if (@$field['nullified'] and empty($_POST['item'][$name])) {
					$_POST['item'][$name] = null;
				}
			}
			if (@$this->general_fields['update_date']) {
				$_POST['item']['update_date'] = time();
			}
			$this->db->where('id', $data['item']['id']);
			$edit = $this->db->update($data['unit'], $_POST['item']);
			if (@$edit) {
				foreach ($this->fields as $name => $field) {
					if ($field['type'] == 'select_multiple' and !empty($field['table2table']) and !empty($field['field_2'])) {
						if (!empty($_POST['item'][$name])) {
							$array_time = json_decode(@$_POST['item'][$name], true);
							$_POST['item'][$name] = array();
							if (correct_array($array_time)) {
								foreach ($array_time as $itm) {
									$_POST['item'][$name][$itm] = $itm;
								}
							}
						} else {
							$_POST['item'][$name] = array();
						}
						if ($this->db->field_exists('sort_order', $field['table2table'])) {
							$this->autoload_model->table2tablesortorder($field['table2table'], $this->unit . '_id', $field['field_2'], $data['item']['id'], @$_POST['item'][$name]);
						} else {
							$this->autoload_model->table2table($field['table2table'], $this->unit . '_id', $field['field_2'], $data['item']['id'], @$_POST['item'][$name]);
						}
					} else if ($field['type'] == 'images') {

						$this->autoload_model->item_images($field['table'], @$_POST['images_' . $name], $data['item']['id']);
					} else if ($field['type'] == 'images_ckfinder') {

						$this->autoload_model->item_images_ckfinder($field['table'], @$_POST['images_' . $name], $id);
					} else if ($field['type'] == 'content' and @$field['events2persons']) {
						$this->site_model->events2persons($data['item']['id'], @$_POST['item'][$name], null);
					}
				}

				if (@$this->multi_language == true) {
					if (count(@$this->fields_lang) > 0 and is_array(@$this->fields_lang)) {
						foreach ($this->fields_lang as $name => $field) {
							foreach ($this->langs as $lang) {
								if (isset($_POST['item_langs'][$lang['id']][$name])) {
									if ($field['type'] == 'date') {
										$_POST['item_langs'][$lang['id']][$name] = strtotime($_POST['item_langs'][$lang['id']][$name]);
									}
									if ($field['type'] == 'time') {
										$_POST['item_langs'][$lang['id']][$name] = $this->autoload_model->time_to_float($_POST['item_langs'][$lang['id']][$name]);
									}
								}
								if ($field['type'] == 'select_multiple' or $field['type'] == 'photos' or $field['type'] == 'content') {
									if (correct_array(@$_POST['item_langs'][$lang['id']][$name]) and $field['type'] == 'content') {
										$sort_order = array_column(@$_POST['item_langs'][$lang['id']][$name], 'sort_order');
										array_multisort($sort_order, SORT_DESC, @$_POST['item_langs'][$lang['id']][$name]);
										$time_array = array();
										$ic_block_counter = 1;
										foreach ($_POST['item_langs'][$lang['id']][$name] as $ic_block) {
											$ic_block['sort_order'] = $ic_block_counter;
											$time_array[$ic_block_counter] = $ic_block;
											$ic_block_counter++;
										}
										$_POST['item_langs'][$lang['id']][$name] = $time_array;
									}
									$_POST['item_langs'][$lang['id']][$name] = json_encode(@$_POST['item_langs'][$lang['id']][$name]);
								}
								if ($field['type'] == 'content' and @$field['events2persons']) {
									$this->site_model->events2persons($data['item']['id'], @$_POST['item_langs'][$lang['id']][$name], $lang['id']);
								}
								if ($field['type'] == 'img') {
									$upload_image = $this->autoload_model->upload_image('img_' . $lang['id'] . '_', $name, $field, $data['item_langs'][$lang['id']][$name]);
									$_POST['item_langs'][$lang['id']][$name] = @$upload_image['image'];
								}
								if (@$field['nullified'] and empty($_POST['item'][$name])) {
									$_POST['item_langs'][$lang['id']][$name] = null;
								}
							}
						}
					}

					$this->autoload_model->langs_texts($data['unit'], $this->fields_lang, $data['item']['id']);
				}

				$this->session->set_flashdata('updated', true);
				redirect(current_url(), 'refresh');
			} else {
				$data['updated'] = false;
			}
		}

		if ($this->router_filter_field and @$data['item'][$this->router_filter_field]) {
			$this->route_filter = '?search[' . $this->router_filter_field . ']=' . intval(@$data['item'][$this->router_filter_field]);
		}

		$this->breadcrumbs[]		= array('name' => $this->controller_name, 'link' => '/' . @$GLOBALS['admin_root_url'] . $this->router->fetch_class() . $this->route_filter);
		if ($data['item']) {
			$this->breadcrumbs[]	= array('name' => $data['title_breadcrumbs'], 'link' => '/' . @$GLOBALS['admin_root_url'] . $this->router->fetch_class() . '/edit/' . @$data['item']['id']);
		}
		if ($this->view_folder != 'common' and file_exists($_SERVER['DOCUMENT_ROOT'] . '/application/views/admin/' . $this->view_folder . '/item_view.php')) {
			$this->templates_admin->template_view($data, $this->view_folder . '/item_view');
		} else {
			$this->templates_admin->template_view($data, 'common/item_view');
		}
	} else {
		$this->breadcrumbs[]		= array('name' => $this->controller_name, 'link' => '/' . @$GLOBALS['admin_root_url'] . $this->router->fetch_class() . $this->route_filter);

		$data['title_head'] = $this->controller_name;
		$this->templates_admin->error_404_view($data);
	}
	////////FINISH////////
} else {
	redirect('/' . $this->config->item('administrator_folder') . $this->unit);
}
