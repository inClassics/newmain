<?php
if (@$this->privileges['create']) {
	if (correct_array(@$this->langs) and correct_array(@$this->fields_lang)) {
		$this->multi_language = true;
	}
	////////START////////
	$this->breadcrumbs[]		= array('name' => $this->controller_name, 'link' => '/' . @$GLOBALS['admin_root_url'] . $this->router->fetch_class());
	$this->breadcrumbs[]		= array('name' => @$this->lang->line('adm_controller_create'), 'link' => '/' . @$GLOBALS['admin_root_url'] . $this->router->fetch_class() . '/create');
	$data['unit'] 				= $this->unit;
	$data['title_head'] 		= $this->controller_name . ' (' . @$this->lang->line('adm_controller_create') . ')';
	if ($this->session->flashdata('added')) {
		$data['added'] = $this->session->flashdata('added');
	}
	if (isset($_POST['item']) or (isset($_POST['item_langs'])) and @$this->multi_language == true) {
		$can_create = true;
	} else {
		$can_create = false;
	}
	foreach ($this->fields as $name => $field) {
		if ($field['type'] != 'img' and !isset($_POST['item'][$name]) and @$field['required'] == true) {
			$can_create = false;
		} else if ($field['type'] == 'img' and @$_FILES['img_' . $name]['error'] !== 0 and @$field['required'] == true) {
			$can_create = false;
		}
	}
	if ($can_create) {
		foreach ($this->fields as $name => $field) {
			if (isset($_POST['item'][$name])) {
				if ($field['type'] == 'datetime') {
					if (!empty($_POST['item'][$name])) {
						$_POST['item'][$name] = strtotime($_POST['item'][$name] . ':00');
					} else if (@$field['date']) {
						$_POST['item'][$name] = time();
					}
				}
				if ($field['type'] == 'date') {
					$format = $GLOBALS['settings']['inc_date_format__admin'] ?? 'd m Y';
					$input = $_POST['item'][$name];
					$dt = DateTime::createFromFormat($format, $input);
					if ($dt && $dt->getTimestamp()) {
						$_POST['item'][$name] = $dt->getTimestamp();
					} else {
						$_POST['item'][$name] = null;
					}
				}
				if ($field['type'] == 'inc__time') {
					$input = trim($_POST['item'][$name]);
					$format = $GLOBALS['settings']['inc_time_format__admin'] ?? 'H:i';
					$timestamp = strtotime($input);
					if ($timestamp !== false) {
						$_POST['item'][$name] = date('H:i:s', $timestamp);
					} else {
						$_POST['item'][$name] = $input;
					}
				}
				if ($field['type'] == 'time') {
					$_POST['item'][$name] = $this->autoload_model->time_to_float($_POST['item'][$name]);
				}
			}
			if ($field['type'] == 'select_multiple' or $field['type'] == 'photos' or $field['type'] == 'content') {
				$_POST['item'][$name] = json_encode(@$_POST['item'][$name]);
			}
			if ($field['type'] == 'img') {
				$upload_image = $this->autoload_model->upload_image('img_', $name, $field);
				$_POST['item'][$name] = @$upload_image['image'];
			}
			if (@$field['nullified'] and empty($_POST['item'][$name])) {
				$_POST['item'][$name] = null;
			}
		}
		$insert_array = array();
		if (@$this->sortable) {
			$insert_array['sort_order'] 	= 	$this->autoload_model->sort_order($data['unit']);
		}
		if (@$this->general_fields['creation_date']) {
			$insert_array['creation_date']	=	time();
		}
		if (@$this->general_fields['status']) {
			$insert_array['status']		=	((@$_POST['draft']) ? 0 : 1);
		}
		foreach ($this->fields as $name => $field) {
			if (!empty($field['table']) && $field['table'] !== $data['unit']) {
				continue;
			}
			$insert_array[$name]			=	@$_POST['item'][$name];
		}
		$create = $this->db->insert($data['unit'], $insert_array);
		if ($create) {
			$id = $this->db->insert_id();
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
						$this->autoload_model->table2tablesortorder($field['table2table'], $this->unit . '_id', $field['field_2'], $id, @$_POST['item'][$name]);
					} else {
						$this->autoload_model->table2table($field['table2table'], $this->unit . '_id', $field['field_2'], $id, @$_POST['item'][$name]);
					}
				} else if ($field['type'] == 'images') {

					$this->autoload_model->item_images($field['table'], @$_POST['images_' . $name], $id);
				} else if ($field['type'] == 'images_ckfinder') {

					$this->autoload_model->item_images_ckfinder($field['table'], @$_POST['images_' . $name], $id);
				} else if ($field['type'] == 'content' and @$field['events2persons']) {
					$this->site_model->events2persons($id, @$_POST['item'][$name], null);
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
								$this->site_model->events2persons($id, @$_POST['item_langs'][$lang['id']][$name], $lang['id']);
							}
							if ($field['type'] == 'img') {
								$upload_image = $this->autoload_model->upload_image('img_' . $lang['id'] . '_', $name, $field);
								$_POST['item_langs'][$lang['id']][$name] = @$upload_image['image'];
							}
							if (@$field['nullified'] and empty($_POST['item'][$name])) {
								$_POST['item_langs'][$lang['id']][$name] = null;
							}
						}
					}
				}
				$this->autoload_model->langs_texts($data['unit'], $this->fields_lang, $id);
			}

			// foreach ($this->fields as $name => $field) {
			// 	if (!empty($field['table']) && $field['table'] !== $data['unit']) {

			// 		$this->autoload_model->item_images_ckfinder($field['table'], @$_POST['images_' . $name], $id);
			// 	}
			// }

			$this->session->set_flashdata('added', true);

			if (@$_POST['draft']) {
				redirect('/' . @$GLOBALS['admin_root_url'] . $this->unit . '/edit/' . $id, 'refresh');
			} else {
				redirect(current_url(), 'refresh');
			}
		} else {
			$data['added'] = false;
		}
	}
	if ($this->view_folder != 'common' and file_exists($_SERVER['DOCUMENT_ROOT'] . '/application/views/admin/' . $this->view_folder . '/item_view.php')) {
		$this->templates_admin->template_view($data, $this->view_folder . '/item_view');
	} else {
		$this->templates_admin->template_view($data, 'common/item_view');
	}
	////////FINISH////////
} else {
	redirect('/' . @$GLOBALS['admin_root_url'] . $this->unit);
}
