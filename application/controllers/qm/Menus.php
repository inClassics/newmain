<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Menus extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->sort_info 			= array('field' => 'sort_order', 'type' => 'ASC');
		$this->sortable				= true;
		$this->controller_name		= 'Menus';
		require('common/construct_2.php');
		$this->fields		= array(
			'status'				=> array('type' => 'select',	'label' => 'Status', 'options' => @$this->fields_depends['yes__no'], 'null_option' => true)
		);

		$this->fields_lang	= array(
			'name'					=> array('type' => 'text', 'label' => 'Name', 'required' => true, 'table_show' => true)
		);
		require('common/construct_3.php');
	}

	public function index($num = '')
	{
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

			if (@$this->multi_language == true and correct_array(@$this->langs)) {
				$sort_array[] 	= array('field' => '(CASE ' . $data['unit'] . '_texts.langs_id WHEN ' . intval(@$GLOBALS['default_lang']['id']) . ' THEN 1 ELSE 2 END)', 'type' => 'ASC');
				$this->db->group_by($data['unit'] . '.id');
			}
			$data['items']		= $this->autoload_model->get_items($data['unit'], $cond_array, $join_array, $sort_array, $config['per_page'], $limit, ((@$this->multi_language == true) ? $data['unit'] . '_texts.*' . ', ' : '') . $data['unit'] . '.*');

			if (correct_array($data['items'])) {
				$data['items']	= $this->autoload_model->reverse_array($data['items']);
				if (@$this->multi_language == true) {
					$ids_array 	= array(0 => 0);
					foreach ($data['items'] as $i_i => $i_v) {
						$ids_array[$i_v['id']] = $i_v['id'];
					}
					$langs_ids 	= $this->autoload_model->get_items($data['unit'], array('id' => $ids_array), $join_array, false, false, false, $data['unit'] . '_texts.id, ' . $data['unit'] . '_texts.langs_id');
					if ($langs_ids) {
						foreach ($langs_ids as $i_v) {
							$data['items'][$i_v['id']]['langs'][$i_v['langs_id']] = $i_v['langs_id'];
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
			foreach ($data['items'] as $i_i => $i_v) {
				$data['items'][$i_i]['items'] = '<a href="/' . @$GLOBALS['admin_root_url'] . $this->unit . '_items/?search[' . $this->unit . '_id]=' . $i_v['id'] . '"><i class="material-icons">list</i></a>';
			}
		}
		$this->fields_lang['items'] = array('type' => 'text', 'label' => 'Items', 'required' => true, 'table_show' => true);
		if ($this->session->flashdata('deleted_item')) {
			$data['deleted_item'] = true;
		}

		if ($this->view_folder != 'common' and file_exists($_SERVER['DOCUMENT_ROOT'] . '/application/views/admin/' . $this->view_folder . '/list_view.php')) {
			$this->templates_admin->template_view($data, $this->view_folder . '/list_view');
		} else {
			$this->templates_admin->template_view($data, 'common/list_view');
		}
		////////FINISH////////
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
