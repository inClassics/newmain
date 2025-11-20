<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Admin extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('admin_model');
	}

	public function index()
	{
		////////START////////
		$data['title_head'] = $this->lang->line('adm_seo_title');
		$data['current_user'] = $GLOBALS['current_admin'];
		if (isset($_POST)) {
			$data['errors'] = array();
			$update_array = array();
			if (!empty($_POST['email'])) {
				if (filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
					$check_email = $this->admin_auth_model->check_admins_identity('admins', 'email', $_POST['email'], $data['current_user']['id']);
					if ($check_email['status']) {
						$update_array['email'] = $_POST['email'];
					} else {
						$data['update_errors'][] = $this->lang->line('adm_login_exist');
					}
				} else {
					$data['update_errors'][] = $this->lang->line('adm_wrong_email');
				}
			}
			if (!empty($_POST['first_name'])) {
				$update_array['first_name'] = $_POST['first_name'];
			}
			if (!empty($_POST['last_name'])) {
				$update_array['last_name'] = $_POST['last_name'];
			}
			if (@$_POST['password']['old'] != '' and @$_POST['password']['new'] != '' and @$_POST['password']['confirm'] != '') {
				$data['updated']['error'] = '';
				$data['updated'] = false;
				$old_password_matches = $this->admin_auth_model->hash_password_db($data['current_user']['id'], @$_POST['password']['old']);
				if ($old_password_matches === TRUE) {
					if (@$_POST['password']['new'] == @$_POST['password']['confirm']) {
						if (mb_strlen($_POST['password']['new']) >= $this->config->item('password_length')) {
							$salt = rand(10000, 99999);
							$hashed_new_password  = $this->admin_auth_model->hash_password($_POST['password']['new'], $salt);

							$update_array['password'] = $hashed_new_password;
							$update_array['salt'] = $salt;
							$update_array['remember_code'] = NULL;
						} else {
							$data['update_errors'][] = $this->lang->line('adm_password_too_short');
						}
					} else {
						$data['update_errors'][] = $this->lang->line('adm_passwords_not_match');
					}
				} else {
					$data['update_errors'][] = $this->lang->line('adm_wrong_old_password');
				}
			}

			if (count($update_array) > 0) {
				$this->db->where('id', $data['current_user']['id']);
				$update = $this->db->update('admins', $update_array);
				if ($update) {
					$data['updated'] = true;
				}
			}
		}

		$data['current_user'] = $GLOBALS['current_admin'];
		$this->templates_admin->template_view($data, 'home_view');
		////////FINISH////////
	}
}
