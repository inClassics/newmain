<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Admins extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		require('common/construct.php');
		$this->controller_name				= 'Admins';
		$this->sort_info 					= array('field' => 'ID', 'type' => 'ASC');
		$this->sortable 					= false;
		$this->view_folder 					= $this->unit;
		$this->depends_array 				= array('admins_groups' => array());
		require('common/construct_2.php');

		$this->fields = array(
			'last_name'		=> array('type' => 'text', 	'label' => 'Last name', 'required' => true, 'table_show' => true),
			'first_name'	=> array('type' => 'text', 	'label' => 'First name', 'required' => true, 'table_show' => true),
			'email'			=> array('type' => 'text', 	'label' => 'E-mail', 'required' => true, 'table_show' => true),
			'groups_id'		=> array('type' => 'select',	'label' => 'Group', 'required' => true, 'table_show' => true, 'options' => @$this->fields_depends['admins_groups']),
			'password'		=> array('type' => 'text', 	'label' => 'Password'),
		);
		require('common/construct_3.php');
	}

	public function index($num = '')
	{
		require('common/index.php');
	}
	public function create()
	{
		if (@$this->privileges['create']) {
			$this->fields['password']['required'] = true;
			////////START////////
			$this->breadcrumbs[]		= array('name' => $this->controller_name, 'link' => '/' . @$GLOBALS['admin_root_url'] . $this->router->fetch_class());
			$this->breadcrumbs[]		= array('name' => @$this->lang->line('adm_controller_create'), 'link' => '/' . @$GLOBALS['admin_root_url'] . $this->router->fetch_class() . '/create');
			if (count($this->fields_lang) > 0) {
				$this->multi_language = true;
			}
			$data['unit'] = $this->unit;
			$data['title_head'] = $this->controller_name . ' (' . @$this->lang->line('adm_controller_create') . ')';
			if ($this->session->flashdata('added')) {
				$data['added'] = $this->session->flashdata('added');
			}
			if (isset($_POST['item'])) {
				$can_create = true;
			} else {
				$can_create = false;
			}
			foreach ($this->fields as $name => $field) {
				if (!isset($_POST['item'][$name]) and @$field['required'] == true) {
					$can_create = false;
				}
			}
			if ($can_create) {
				$additional_fields = array('first_name', 'last_name');

				$create = $this->admin_auth_model->create_user($_POST['item'], array(@$_POST['item']['groups_id'] => @$_POST['item']['groups_id']));
				if (@$create['status'] == 1) {
					$this->session->set_flashdata('added', true);
					redirect(current_url(), 'refresh');
				} else {
					$data['added']				=	false;
					$data['error']				=	@$create['error'];
					$data['item']				=	@$_POST['item'];
				}
			}
			if ($this->view_folder != 'common' and file_exists($_SERVER['DOCUMENT_ROOT'] . '/application/views/admin/' . $this->view_folder . '/item_view.php')) {
				$this->templates_admin->template_view($data, $this->view_folder . '/item_view');
			} else {
				$this->templates_admin->template_view($data, 'common/item_view');
			}
			////////FINISH////////
		} else {
			redirect('/' . $this->config->item('administrator_folder') . $this->unit);
		}
	}
	public function edit($id = '')
	{
		if (@$this->privileges['edit']) {
			////////START////////
			if (count($this->fields_lang) > 0) {
				$this->multi_language = true;
			}
			$data['unit'] = $this->unit;
			$data['item'] = $this->autoload_model->get_item('admins', $id);
			if ($data['item'] and @$data['item']['groups_id'] == @$this->groups_id) {
				unset($data['item']['password']);
				if (@$this->multi_language == true) {
					$data['item_langs'] = $this->autoload_model->get_item_langs($data['unit'], $data['item']['id']);
				}

				$data['title_head'] 	=	'#' . @$data['item']['id'] . ' - ' . @$data['item']['last_name'] . ' ' . @$data['item']['first_name'] . ' - (' . $this->controller_name . ')';
				$data['title_breadcrumbs'] 	= '#' . @$data['item']['id'] . ' - ' . @$data['item']['last_name'] . ' ' . @$data['item']['first_name'];

				if ($this->session->flashdata('updated')) {
					$data['updated'] = $this->session->flashdata('updated');
				}
				if ($this->session->flashdata('error')) {
					$data['error'] = $this->session->flashdata('error');
				}
				$admins2groups				= $this->autoload_model->get_items('admins2groups', array('admins_id' => $data['item']['id']));
				$data['item']['groups_id']	= @$admins2groups[0]['groups_id'];

				if (isset($_POST['item'])) {
					$can_edit = true;
				} else {
					$can_edit = false;
				}
				foreach ($this->fields as $name => $field) {
					if (!isset($_POST['item'][$name]) and @$field['required'] == true) {
						$can_edit = false;
					}
				}
				if (!empty($_POST['item']['password'])) {
					$salt       		= rand(10000, 99999);
					$_POST['item']['password']  = $this->admin_auth_model->hash_password($_POST['item']['password'], $salt);
				} else {
					unset($_POST['item']['password']);
				}

				if (!empty($_POST['item']['email'])) {
					$check_email = $this->admin_auth_model->check_admins_identity('admins', 'email', $_POST['item']['email'], $data['item']['id']);
					if (!$check_email['status']) {
						unset($_POST['item']['email']);
						$this->session->set_flashdata('error', @$this->lang->line('adm_email_is_already_taken'));
					}
				} else {
					unset($_POST['item']['email']);
				}

				if ($can_edit) {
					$groups_id = $_POST['item']['groups_id'];
					unset($_POST['item']['groups_id']);
					if (@$this->general_fields['update_date']) {
						$_POST['item']['update_date'] = time();
					}
					$this->db->where('id', $data['item']['id']);
					$edit = $this->db->update('admins', $_POST['item']);
					if (@$edit) {
						$groups = $this->db->where('admins_id', $data['item']['id'])->get('admins2groups')->result_array();
						if (!empty($this->fields_depends['admins_groups'][$groups_id])) {
							if (correct_array($groups)) {
								$this->db->where('admins_id', $data['item']['id'])->update('admins2groups', array('groups_id' => intval(@$groups_id)));
								if (count($groups) > 1) {
									$this->db->where('admins_id', $data['item']['id'])->where('id >', @$groups[0]['id'])->delete('admins2groups');
								}
							} else {
								$this->db->insert('admins2groups', array('admins_id' => intval(@$data['item']['id']), 'groups_id' => intval(@$groups_id)));
							}
						}

						$this->session->set_flashdata('updated', true);
						redirect(current_url(), 'refresh');
					} else {
						$data['updated'] = false;
					}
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
			////////START////////
			$data['unit'] = $this->unit;
			$data['item'] = $this->autoload_model->get_item('admins', $id);
			if (@$data['item']['id'] != @$this->current_user['id']) {
				$this->autoload_model->delete_item('admins', $data['item']['id']);
				$this->session->set_flashdata('deleted_item', @$data['item']['id']);
			}
			if (!empty($_SERVER['HTTP_REFERER'])) {
				redirect($_SERVER['HTTP_REFERER']);
			} else {
				redirect('/' . $this->config->item('administrator_folder') . $this->unit);
			}
			////////FINISH////////
		} else {
			redirect('/' . $this->config->item('administrator_folder') . $this->unit);
		}
	}
}
