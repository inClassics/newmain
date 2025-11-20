<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Ajax_cabinet extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
	}

	public function index() {}

	public function login()
	{
		$return['status']		= 0;
		$return['redirect']		= false;
		$return['html'] 		= '';
		$return['form_id']		= @$_POST['form_id'];

		$fields = array(
			'login' 	=> 'Login',
			'password' 	=> 'Password'
		);

		$errors = false;

		foreach ($_POST as $field => $value) {
			if (isset($fields[$field])) {
				if ($value == '') {
					$return['html'] .= '<div class="form_result_error">' . @$this->lang->line('general_fill_field') . ' "' . $fields[$field] . '"</div>';
					$return['fields'][$field] = 'input_text_error';
					$errors = true;
				} else {
					$return['fields'][$field] = 'input_text_success';
				}
			}
		}

		if (!$errors) {
			$activated = $this->db->where('email', @$_POST['login'])->get('users')->row_array();
			if (!empty($activated) and @$activated['deleted'] != 1) {
				if ($activated['status'] == 1) {
					$login = $this->auth_model->login($_POST['login'], $_POST['password'], true);
					if (@$login) {
						$return['refresh']	= true;
						$return['status']	= 1;
						$return['html'] 	= '<div class="form_result_success">Success</div>';
					} else {
						$return['html'] 	= '<div class="form_result_error">Login or password are incorrect</div>';
					}
				} else {
					$return['html'] 	= '<div class="form_result_error">Account is not activated</div>';
				}
			} else {
				$return['html'] 	= '<div class="form_result_error">Account is not activated.</div>';
			}
		}

		echo json_encode($return);
	}

	public function forgot()
	{
		$return['status']	= 0;
		$return['html'] = '';
		$return['form_id']	= 'forgot_form';
		$return['fields']	= array();

		$fields = array(
			'email' 	=> 'E-mail'
		);

		$errors = false;

		foreach ($_POST as $field => $value) {
			if (isset($fields[$field])) {
				if ($value == '') {
					$return['html'] .= '<div class="form_result_error">Fill field "' . $fields[$field] . '"</div>';
					$return['fields'][$field] = 'input_text_error';
					$errors = true;
				} else {
					$return['fields'][$field] = 'input_text_success';
				}
			}
		}

		$email = trim(@$_POST['email']);

		if (!$errors) {
			if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
				$email_provment = $this->db->query("SELECT * FROM users WHERE email = " . $this->db->escape($email) . " ")->result_array();
				if (count($email_provment) == 0 or @$email_provment['deleted'][0] == 1) {
					$return['html'] .= '<div class="form_result_error">User is not found</div>';
					$return['fields']['email'] = 'input_text_error';
					$errors = true;
				} else {
					if ($email_provment[0]['status'] != 1) {
						$return['html'] .= '<div class="form_result_error">Account is not activated</div>';
						$return['fields']['email'] = 'input_text_error';
						$errors = true;
					} else {
						$return['fields']['email'] = 'input_text_success';
					}
				}
			} else {
				$return['html'] .= '<div class="form_result_error">E-mail is incorrect</div>';
				$return['fields']['email'] = 'input_text_error';
				$errors = true;
			}
		}

		if (!$errors) {
			$user 										= $this->db->query("SELECT * FROM users WHERE email=" . $this->db->escape(@$_POST['email']) . "")->row_array();

			$upd_data									= array();
			$upd_data['forgotten_password_code'] 		= generate_password(10);
			$upd_data['forgotten_password_code_date'] 	= time();

			$link = base_url("/cabinet/login?recovery_password=1&user=" . base64_encode($user['id'] . @$GLOBALS['auth_code']) . "&code=" . $upd_data['forgotten_password_code']);
			$update = $this->db->where('id', $user['id'])->update('users', $upd_data);
			if ($update) {
				$forgot_email_title	= 'Restoring access to ' . @$GLOBALS['site_name'];
				$forgot_email_text	= 'To restore access to ' . @$GLOBALS['site_name'] . ', follow <a href="{link}" target="_blank">link</a>';
				$email_text 		= preg_replace('/\{\email\}/', @$email, @$forgot_email_text);
				$email_text 		= preg_replace('/\{\link\}/', @$link, $email_text);

				$return['email']	= $this->autoload_model->email_to($email, @$forgot_email_title, $email_text, false, @$GLOBALS['email_system_from'], @$GLOBALS['email_system_from_sender']);

				$return['status']	= 1;
				$html				= 'Instructions for restoring access have been sent to your e-mail. The link is valid for {time} minutes';
				$return['html']    .= '<div class="form_result_success">' . preg_replace('/\{time\}/', @$GLOBALS['restore_link_term'], $html) . '</div>';
			} else {
				$return['status']	= 0;
				$return['html']    .= '<div class="form_result_error">Error</div>';
			}
		}
		echo json_encode($return);
	}

	public function restore()
	{
		$return['refresh']	= 1;
		$return['status']	= 0;
		$return['html'] 	= '';
		$return['form_id']	= 'restore_form';
		$return['fields']	= array();
		if (!empty($_POST['code']) and !empty($_POST['user'])) {
			$user		= explode('a', base64_decode($_POST['user']));
			$user_id	= intval(@$user[0]);
			$user		= $this->db->where('id', $user_id)->limit(1)->get('users')->row_array();
			if (!empty($user) and @$email_provment['deleted'] != 1) {
				if (@$user['forgotten_password_code'] == @$_POST['code']) {
					if ($user['status'] == 1) {
						$return['refresh']	= 0;
						if (!empty($_POST['password_new']) and !empty($_POST['password_new_confirm'])) {
							if ($_POST['password_new'] == $_POST['password_new_confirm']) {
								if (mb_strlen($_POST['password_new']) >= @$GLOBALS['password_min_lenght']) {
									$pass 									= $_POST['password_new'];
									$hashed_new_password 					= $this->auth_model->hash_password($pass);
									$update_array['password']				= $hashed_new_password;
									$update_array['forgotten_password_code'] = '';
									$update = $this->db->where('id', $user['id'])->update('users', $update_array);
									$return['html']    .= '<div class="form_result_success">Password is successfully changed</div>';
									$return['status']	= 1;
								} else {
									$return['html'] .= '<div class="form_result_error">Password too short</div>';
								}
							} else {
								$return['html'] .= '<div class="form_result_error">Passwords do not match</div>';
							}
						} else {
							$return['html'] .= '<div class="form_result_error">Fill form</div>';
						}
					} else {
						$return['html'] .= '<div class="form_result_error">Account is not activated</div>';
					}
				} else {
					$return['html'] .= '<div class="form_result_error">Restore link is incorrect</div>';
				}
			} else {
				$return['html'] .= '<div class="form_result_error">User is not found</div>';
			}
		} else {
			$return['html'] .= '<div class="form_result_error">Restore link is incorrect</div>';
		}

		echo json_encode($return);
	}
}
