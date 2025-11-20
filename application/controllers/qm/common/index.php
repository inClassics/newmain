<?php
////////START////////
if (correct_array(@$this->langs) and correct_array(@$this->fields_lang)) {
	$this->multi_language = true;
}
$this->breadcrumbs[]		=	array('name' => $this->controller_name, 'link' => '/' . @$GLOBALS['admin_root_url'] . $this->router->fetch_class());
$data['unit']				= 	$this->unit;
$data['title_head'] 		= 	$this->controller_name;
$cond_array					=	array();
$join_array 				=	array();

if (@$this->multi_language == true) {
	$join_array[] = array(
		'table'		=>	$data['unit'] . '_texts',
		'condition'	=>	$data['unit'] . '.id = ' . $data['unit'] . '_texts.id AND ' . $data['unit'] . '_texts.langs_id=' . intval(@$GLOBALS['default_lang']['id']),
		'condition'	=>	$data['unit'] . '.id = ' . $data['unit'] . '_texts.id AND ' . $data['unit'] . '_texts.status_lang = 1',
		'type'		=>	'left'
	);
}
if (isset($_GET['search']) and is_array($_GET['search'])) {
	foreach ($_GET['search'] as $key => $value) {
		if ($value != '' and $value != '-1') {
			if (@$this->fields[$key]['type'] == 'date') {
				$cond_array[$key . ' >='] = strtotime($value);
				$cond_array[$key . ' <='] = strtotime($value) + 86400;
			} else {
				$cond_array[$key] = urlencode($value);
			}
		}
	}
}

$this->load->library('pagination');
$limit					=	((is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0);
$config['suffix']		=	'?' . urldecode($_SERVER['QUERY_STRING']);

if (@$this->multi_language == true) {
	$this->db->order_by(' (CASE ' . $data['unit'] . '_texts.langs_id WHEN ' . intval(@$GLOBALS['default_lang']['id']) . ' THEN 1 ELSE 2 END) ASC');
	$this->db->group_by($data['unit'] . '.id');
}
$total					=	$this->autoload_model->get_items_total($data['unit'], $cond_array);
$config['suffix'] 		=	preg_replace('/^\&/', '?', $config['suffix']);
$config['base_url']		=	'/' . @$GLOBALS['admin_root_url'] . $data['unit'] . '/index/';
$config['uri_segment']	=	4;
$config['total_rows']	=	$total;
$data['total_items']	=	$total;
$data['counter']		=	$limit;
if ($total) {
	$config['per_page']		=	10;
	if (is_numeric(@$_GET['per_page']) and @$_GET['per_page'] > 0) {
		$config['per_page']	=	@$_GET['per_page'];
	}

	$config['first_url']	=	'/' . @$GLOBALS['admin_root_url'] . $data['unit'] . '/index/' . $config['suffix'];
	$this->pagination->initialize($config);

	if (isset($this->sort_info['field'])) {

		$sort_field	= $this->sort_info['field'];
	} else {
		$sort_field	= 'id';
	}
	if (isset($this->sort_info['type'])) {
		$sort_type	= $this->sort_info['type'];
	} else {
		$sort_type	= 'DESC';
	}


	$sort_array 		= array();
	$sort_array[] 		= array('field' => $sort_field, 'type' => $sort_type);

	if (@$this->multi_language == true) {
		$sort_array[] 	= array('field' => '(CASE ' . $data['unit'] . '_texts.langs_id WHEN ' . intval(@$GLOBALS['default_lang']['id']) . ' THEN 1 ELSE 2 END)', 'type' => 'ASC');
		$this->db->group_by($data['unit'] . '.id');
	}
	$data['items']		= $this->autoload_model->get_items($data['unit'], $cond_array, $join_array, $sort_array, $config['per_page'], $limit, ((@$this->multi_language == true) ? $data['unit'] . '_texts.*' . ', ' : '') . $data['unit'] . '.*');


	if (correct_array($data['items'])) {
		$data['items']	= $this->autoload_model->reverse_array($data['items']);

		if (@$this->multi_language == true) {
			$ids_array 		= array(0 => 0);
			$langs_array 	= array();
			foreach ($data['items'] as $i_i => $i_v) {
				$data['items'][$i_i]['langs'] = array();
				$ids_array[$i_v['id']] = $i_v['id'];
			}
			$langs_ids 	= $this->autoload_model->get_items($data['unit'] . '_texts', array('id' => $ids_array, 'status_lang' => 1), false, false, false, false, $data['unit'] . '_texts.id, ' . $data['unit'] . '_texts.langs_id' . ((@$this->fields_lang['alias']) ? ', ' . $data['unit'] . '_texts.alias' : ''));
			if ($langs_ids) {
				foreach ($langs_ids as $i_v) {
					$data['items'][$i_v['id']]['langs'][$i_v['langs_id']] = $i_v['langs_id'];
					$langs_array[$i_v['id']][$i_v['langs_id']] = $i_v;
				}
			}
		}
		if ($this->front_link) {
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
					$front_page = @$front_page_langs[@$GLOBALS['current_lang']['id']];
				} else {
					$front_page = $this->autoload_model->get_items('menus_items', array('controllers_id' => $this->front_controllers_id));
					if (!empty($front_page[0]['alias'])) {
						$front_page = @$front_page[0]['alias'];
					}
				}
			}
			foreach ($data['items'] as $i_i => $i_v) {
				preg_match_all('/\{(.*?)\}/', $this->front_link, $q_m);
				if (!empty($i_v['langs_id'])) {
					$data['items'][$i_i]['front_link'] 			= '/' . @$GLOBALS['langs'][$i_v['langs_id']]['alias_url'] . $this->front_link;
				} else {
					$data['items'][$i_i]['front_link'] 			= '/' . @$GLOBALS['current_lang']['alias_url'] . $this->front_link;
				}

				if (!empty($i_v['langs_id'])) {
					$data['items'][$i_i]['front_link'] 			= preg_replace('|{item_page_alias}/|', @$front_page_langs[$i_v['langs_id']] . ((!empty($front_page_langs[$i_v['langs_id']])) ? '/' : ''), $data['items'][$i_i]['front_link']);
				} else {
					$data['items'][$i_i]['front_link'] 			= preg_replace('|{item_page_alias}/|', @$front_page . ((!empty($front_page)) ? '/' : ''), $data['items'][$i_i]['front_link']);
				}

				if (correct_array($q_m[0])) {
					foreach ($q_m[0] as $var) {
						$data['items'][$i_i]['front_link'] 		= preg_replace('|' . $var . '|', @$i_v[preg_replace('/(\{|\})/', '', $var)], $data['items'][$i_i]['front_link']);
					}
				}

				if (!empty(@$data['items'][$i_i]['link'])) {
					$data['items'][$i_i]['front_link'] = @$data['items'][$i_i]['link'];
				}

				if (isset($i_v['name']) and !empty($data['items'][$i_i]['front_link'])) {
					$data['items'][$i_i]['name'] 				= '<a href="' . htmlspecialchars(preg_replace('/^\/\/$/', '/', $data['items'][$i_i]['front_link'])) . '" target="_blank"><i class="material-icons item_view_icon">visibility</i> ' . $data['items'][$i_i]['name'] . '</a>';
				}
			}
		}

		foreach ($this->fields as $field_name => $field) {
			if ($field['type'] == 'ajax_single') {
				$ids_ajax_single = array();
				foreach ($data['items'] as $i_i => $i_v) {
					if (empty($items_ajax_single[@$field['area']][@$i_v[$field_name]])) {
						$ids_ajax_single[$i_v[$field_name]] = $i_v[$field_name];
					}
				}
				if (correct_array($ids_ajax_single)) {
					$items_ajax_single_time = $this->autoload_model->reverse_array($this->autoload_model->get_items(@$field['area'], array('id' => $ids_ajax_single)));
					if (correct_array($items_ajax_single_time)) {
						foreach ($items_ajax_single_time as $itm) {
							$items_ajax_single[@$field['area']][$itm['id']] = $itm['name'];
						}
					}
				}
				foreach ($data['items'] as $i_i => $i_v) {
					if (!empty($items_ajax_single[@$field['area']][@$i_v[$field_name]])) {
						$data['items'][$i_i][$field_name] = $items_ajax_single[@$field['area']][@$i_v[$field_name]];
					}
				}
			}
		}
	}
}

if ($this->session->flashdata('deleted_item')) {
	$data['deleted_item'] = true;
}

if ($this->view_folder != 'common' and file_exists($_SERVER['DOCUMENT_ROOT'] . '/application/views/admin/' . $this->view_folder . '/list_view.php')) {
	$this->templates_admin->template_view($data, $this->view_folder . '/list_view');
} else {
	$this->templates_admin->template_view($data, 'common/list_view');
}
////////FINISH////////
