<?php defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('admin_model');
		$this->lang->load('auth');
		unset($_SESSION['QM_PRODUCTION_KCF']);

		$this->auth_code = 'aD13OeFef';

		if (!@$GLOBALS['current_admin']) {
			if (@$_GET['recovery_password'] == 1 and !empty($_GET['admin']) and !empty($_GET['code'])) {
				if (is_string($_GET['code']) and is_string($_GET['admin'])) {
					$admin		= explode('a', base64_decode($_GET['admin']));

					$admin_id	= intval(@$admin[0]);
					$admin		= $this->db->where('forgotten_password_code', @$_GET['code'])->where('id', $admin_id)->limit(1)->get('admins')->row_array();
					if (!empty($admin)) {
						$this->account_restore			= true;
						if ($admin['forgotten_password_date'] > (time() - @$GLOBALS['admin_restore_link_term'] * 60)) {
							$this->account_restore_id	= $admin['id'];
						}
					} else {
						$this->db->where('id', $admin_id)->update('admins', array('forgotten_password_code' => null));
					}
				}
			}
		}
	}

	function index()
	{
		$data['seo_title'] = @$this->lang->line('auth_seo_title');
		if (!@$GLOBALS['current_admin']) {
			if (isset($_POST['login']) and isset($_POST['password'])) {
				$remember = (bool) $this->input->post('remember_me');
				if ($this->admin_auth_model->login($this->input->post('login'), $this->input->post('password'), $remember)) {
					$this->session->set_flashdata('message', $this->admin_auth_model->messages());
					redirect('/' . @$GLOBALS['admin_root_url'] . @$GLOBALS['admin_default_controller'], 'refresh');
				} else {
					$this->session->set_flashdata('message', $this->admin_auth_model->errors());
					$data['auth_error'] = true;
					$this->load->view('admin/login_view', $data);
				}
			} else {
				$this->load->view('admin/login_view', $data);
			}
		} else {
			if (isset($_GET['back_page'])) {
				redirect($_GET['back_page'], 'refresh');
			} else {
				redirect('/' . @$GLOBALS['admin_root_url'] . @$GLOBALS['admin_default_controller'], 'refresh');
			}
		}
	}

	function logout()
	{
		$this->admin_auth_model->logout();
		redirect('/' . @$GLOBALS['admin_root_url'] . 'login', 'refresh');
	}

	function ajax()
	{
		if (!empty(@$_POST)) {
			$return['status']	= 0;
			$return['html']		= '';
			$return['form_id']	= $_POST['form_id'];

			if (@$_POST['action'] == 'login') {
				$return['fields']	= array();
				$fields = array(
					'login' 		=> @$this->lang->line('auth_field_login'),
					'password' 		=> @$this->lang->line('auth_field_password'),
				);
				$can_login = true;

				foreach ($fields as $field => $field_name) {
					if (empty($_POST[$field])) {
						$return['html'] .= '<div class="form_result_error">' . @$this->lang->line('auth_fill_field') . ' ' . $field_name . '.</div>';
						$return['fields'][$field] = 'input_text_error';
						$can_login = false;
					} else {
						$return['fields'][$field] = "input_text_success";
					}
				}

				if ($can_login) {
					$account = $this->db->where('email', @$_POST['login'])->get('admins')->row_array();
					if (!empty($account)) {
						if (@$account['status'] == 1) {
							$login = $this->admin_auth_model->login(@$_POST['login'], @$_POST['password'], true);
							if ($login) {
								$return['html'] .= '<div class="form_result_success">' . @$this->lang->line('auth_result_login_success') . '</div>';
								$return['status'] = 1;
							} else {
								$return['html'] .= '<div class="form_result_error">' . @$this->lang->line('auth_result_login_error') . '</div>';
								$return['status'] = 0;
								$return['errors'] = $this->admin_auth_model->errors();
							}
						} else {
							$return['html'] .= '<div class="form_result_error">' . @$this->lang->line('auth_result_login_error') . '.</div>';
							$return['status'] = 0;
						}
					} else {
						$return['html'] .= '<div class="form_result_error">' . @$this->lang->line('auth_result_login_error') . '</div>';
						$return['status'] = 0;
					}
				}
			} else if (@$_POST['action'] == 'forgot') {
				$fields = array('email' => @$this->lang->line('auth_field_email'));

				$errors = false;

				foreach ($fields as $field => $field_name) {
					if (empty($_POST[$field])) {
						$return['html'] .= '<div class="form_result_error">' . @$this->lang->line('auth_fill_field') . ' ' . $field_name . '.</div>';
						$return['fields'][$field] = 'input_text_error';
						$can_login = false;
					} else {
						$return['fields'][$field] = "input_text_success";
					}
				}

				if (!$errors) {
					$admin = $this->db->query("SELECT * FROM admins WHERE email = " . $this->db->escape(@$_POST['email']) . " LIMIT 1")->row_array();
					if (!@$admin['id']) {
						$return['html'] .= '<div class="form_result_error">' . @$this->lang->line('auth_result_forgot_user_not_found') . '</div>';
						$return['fields']['email'] = 'input_text_error';
						$errors = true;
					} else {
						$return['fields']['email'] = 'input_text_success';
					}
				}

				if (!$errors and @$admin['id']) {
					$update_array['forgotten_password_code'] = generate_password(10);
					$update_array['forgotten_password_date'] = time();
					$link 	= base_url('/' . @$GLOBALS['admin_root_url'] . 'login') . "?recovery_password=1&admin=" . base64_encode($admin['id'] . @$this->auth_code) . "&code=" . $update_array['forgotten_password_code'];
					$update = $this->db->where('id', $admin['id'])->update('admins', $update_array);
					if ($update) {
						$email_title 	= preg_replace('/\{\$site_name\}/', @$email, @$this->lang->line('auth_email_forgot_title'));
						$email_text 	= preg_replace('/\{\$email\}/', @$email, @$this->lang->line('auth_email_forgot_text'));
						$email_text 	= preg_replace('/\{\$link\}/', @$link, $email_text);

						$this->settings['email_system_from'] 		= 'no-replay@' . @$_SERVER['HTTP_HOST'];
						$this->settings['email_sender_system_from'] = $GLOBALS['site_name'];

						$return['send'] 	= $this->autoload_model->email_to($admin['email'], $email_title, $email_text, false, @$this->settings['email_system_from'], @$this->settings['email_sender_system_from']);

						$return['email'] 	= $admin['email'];

						$return['status'] 	= 1;

						$return['html'] .= '<div class="form_result_success">' . @$this->lang->line('auth_result_forgot_success') . '</div>';
					} else {
						$return['html'] .= '<div class="form_result_error">' . @$this->lang->line('auth_fill_field') . ' ' . $field_name . '.</div>';
					}
				}
			} else if (@$_POST['action'] == 'restore') {
				if (is_string($_POST['code']) and is_string($_POST['admin'])) {
					$admin		= explode('a', base64_decode($_POST['admin']));
					$admin_id	= intval(@$admin[0]);
					$admin		= $this->db->where('forgotten_password_code', @$_POST['code'])->where('id', $admin_id)->limit(1)->get('admins')->row_array();
					if (!empty($admin)) {
						if (!empty($_POST['password']) and !empty($_POST['password_confirm'])) {
							if ($_POST['password'] == $_POST['password_confirm']) {
								if (mb_strlen($_POST['password']) >= @$GLOBALS['admin_password_length']) {
									$pass 									= $_POST['password'];
									$salt 									= rand(10000, 99999);
									$hashed_new_password 					= $this->admin_auth_model->hash_password($pass, $salt);
									$update_array['password']				= $hashed_new_password;
									$update_array['forgotten_password_code'] = null;
									$update_array['forgotten_password_date'] = null;
									$update_array['salt']					= $salt;
									$update = $this->db->where('id', $admin['id'])->update('admins', $update_array);

									$return['html']    .= '<div class="form_result_success">' . @$this->lang->line('auth_result_restore_success') . '</div>';
									$return['status']	= 1;
									$return['admin_id']	= $admin_id;
								} else {
									$return['html'] .= '<div class="form_result_error">' . preg_replace('/\{\$length\}/', @$GLOBALS['admin_password_length'], @$this->lang->line('auth_result_restore_error_1')) . '</div>';
								}
							} else {
								$return['html'] .= '<div class="form_result_error">' . @$this->lang->line('auth_result_restore_error_2') . '</div>';
							}
						} else {
							$return['html'] .= '<div class="form_result_error">' . @$this->lang->line('auth_result_restore_error_3') . '</div>';
						}
					}
				} else {
					$return['html'] .= '<div class="form_form_result_error">' . @$this->lang->line('auth_result_error') . '</div>';
				}
			} else {
				$return['html'] .= '<div class="form_form_result_error">' . @$this->lang->line('auth_result_error') . '</div>';
			}

			echo json_encode($return);
		} else {
			redirect('/' . @$GLOBALS['admin_root_url'] . @$GLOBALS['admin_default_controller'], 'refresh');
		}
	}
}
