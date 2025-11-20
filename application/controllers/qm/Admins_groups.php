<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Admins_groups extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->sort_info 			= array('field' => 'id', 'type' => 'ASC');
		$this->controller_name		= 'Admins groups';
		$this->general_fields		= array();
		require('common/construct_2.php');
		$this->fields		= array(
			'name'			=> array('type' => 'text', 	'label' => 'Name', 		'required' => true, 'table_show' => true),
			'description'	=> array('type' => 'text', 	'label' => 'Description', 'required' => true, 'table_show' => true),
		);
		require('common/construct_3.php');
		if (!$this->admin_auth_model->is_admin) {
			$this->privileges = false;
			redirect('/');
		}
	}

	public function index($num = '')
	{
		require('common/index.php');
	}
	public function create()
	{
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
							$_POST['item'][$name] = strtotime($_POST['item'][$name]);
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
					$insert_array[$name]			=	@$_POST['item'][$name];
				}
				$insert_array['privileges'] = json_encode(@$_POST['privileges']);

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
	}
	public function edit($id = '')
	{
		if (@$this->privileges['edit']) {
			////////START////////
			if (correct_array(@$this->langs) and correct_array(@$this->fields_lang)) {
				$this->multi_language = true;
			}
			$data['unit'] 				= $this->unit;
			$data['item'] 				= $this->autoload_model->get_item($data['unit'], $id);
			if ($data['item']) {

				$data['item']['privileges']	= json_decode($data['item']['privileges'], true);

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
						if ($data['item'][$name] > 0) {
							$data['item'][$name] = date('d.m.Y', $data['item'][$name]);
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

				if ($can_edit) {
					foreach ($this->fields as $name => $field) {
						if (isset($_POST['item'][$name])) {
							if ($field['type'] == 'datetime') {
								$_POST['item'][$name] = strtotime($_POST['item'][$name] . ':00');
							}
							if ($field['type'] == 'date') {
								$_POST['item'][$name] = strtotime($_POST['item'][$name]);
							}
							if ($field['type'] == 'time') {
								$_POST['item'][$name] = $this->autoload_model->time_to_float($_POST['item'][$name]);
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

					$_POST['item']['privileges']	=	json_encode(@$_POST['privileges']);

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
	}
	public function delete($id = '')
	{
		if (@$this->privileges['delete']) {
			if (count($this->fields_lang) > 0) {
				$this->multi_language = true;
			}
			if (!isset($this->view_folder)) {
				$this->view_folder = 'common';
			}
			////////START////////
			$data['unit'] = $this->unit;

			$data['item'] = $this->autoload_model->get_item($data['unit'], @$id);
			if ($data['item'] and @$data['item']['id'] != 1) {

				if (is_array(@$this->fields) and count(@$this->fields) > 0) {
					foreach ($this->fields as $name => $field) {
						if ($field['type'] == 'img') {
							if (!empty($data['item'][$name]) and file_exists($_SERVER["DOCUMENT_ROOT"] . $field['path'] . $data['item'][$name])) {
								unlink($_SERVER["DOCUMENT_ROOT"] . $field['path'] . $data['item'][$name]);
							}
							if (@$field['thumb'] and !empty($data['item'][$name]) and file_exists($_SERVER["DOCUMENT_ROOT"] . $field['path'] . 'small/' . $data['item'][$name])) {
								unlink($_SERVER["DOCUMENT_ROOT"] . $field['path'] . 'small/' . $data['item'][$name]);
							}
						}
					}
				}

				if (@$this->multi_language == true) {
					$data['item_langs'] = $this->autoload_model->get_item_langs($data['unit'], $data['item']['id']);
					if (is_array(@$this->fields_langs) and count(@$this->fields_langs) > 0) {
						foreach ($this->fields_langs as $name => $field) {
							foreach ($this->langs as $lang) {
								if ($field['type'] == 'img') {
									if (!empty($data['item_langs'][$lang['id']][$name]) and file_exists($_SERVER["DOCUMENT_ROOT"] . $field['path'] . 'big/' . $data['item_langs'][$lang['id']][$name])) {
										unlink($_SERVER["DOCUMENT_ROOT"] . $field['path'] . 'big/' . $data['item_langs'][$lang['id']][$name]);
									}
									if (@$field['thumb'] and !empty($data['item_langs'][$lang['id']][$name]) and file_exists($_SERVER["DOCUMENT_ROOT"] . $field['path'] . 'small/' . $data['item_langs'][$lang['id']][$name])) {
										unlink($_SERVER["DOCUMENT_ROOT"] . $field['path'] . 'small/' . $data['item_langs'][$lang['id']][$name]);
									}
								}
							}
						}
					}
				}
				$this->autoload_model->delete_item($data['unit'], $id);
			}

			if (@$this->multi_language == true) {
				$this->autoload_model->delete_item($data['unit'] . '_texts', $id);
			}
			$this->session->set_flashdata('deleted_item', @$data['item']['id']);
			if (!empty($_SERVER['HTTP_REFERER'])) {
				redirect($_SERVER['HTTP_REFERER']);
			} else {
				redirect('/' . @$GLOBALS['admin_root_url'] . $this->unit);
			}
			////////FINISH////////
		} else {
			redirect('/' . @$GLOBALS['admin_root_url'] . $this->unit);
		}
	}
}
