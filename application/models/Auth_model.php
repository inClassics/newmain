<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Auth_model extends CI_Model
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper('cookie');
		$this->auth_session				= 'QM_front_info';
		$this->identity_column			= 'email';
		$this->salt_length				= 22;
		$this->store_salt				= FALSE;
		$this->lockout_time				= 1000;
		$this->maximum_login_attempts   = 3;
		$this->track_login_attempts		= TRUE;
		$this->errors					= array();
		$this->messages					= array();
		$this->table_users				= 'users';
		$this->table_login_attempts		= 'users_login_attempts';

		$GLOBALS['current_user'] 		= false;

		$user_info = get_cookie($this->auth_session);
		$user_info = base64_decode($user_info);
		$user_info = preg_replace('/^' . @$GLOBALS['auth_code'] . '/', '', $user_info);
		$user_info = json_decode($user_info, true);

		if (is_array($user_info) and isset($user_info['auth_users_id'])) {
			$check_user = $this->db->where('id', @$user_info['auth_users_id'])
				->where('remember_code', @$user_info['auth_code'])
				->limit(1)->get($this->table_users)->result_array();
			if (@$check_user[0]['id'] == @$user_info['auth_users_id'] and $check_user[0]['status'] == 1) {
				$GLOBALS['current_user'] 						= $check_user[0];

				if (@$GLOBALS['current_user']['groups_id'] > 0) {
					$GLOBALS['current_user']['adm'] 				= true;
					$GLOBALS['current_user']['adm_a'] 				= true;

					$GLOBALS['current_user']['creating_items'] 		= json_decode(@$GLOBALS['current_user']['creating_items'], true);
					if (@$GLOBALS['current_user']['groups_id'] == 1) {
						$GLOBALS['current_user']['admin'] 			= true;
					}
				}
				if (@$GLOBALS['current_user']['referees_id'] > 0 and @$GLOBALS['current_user']['referees_date_end'] > time()) {
					$GLOBALS['current_user']['adm'] 	= true;
					$GLOBALS['current_user']['referee'] = true;
				}

				$this->db->where('id', $GLOBALS['current_user']['id'])->update('users', array('last_login' => time()));
			}
		}
	}

	public function logged_in()
	{
		if ($GLOBALS['current_user']) {
			return true;
		} else {
			return false;
		}
	}

	public function logout()
	{
		delete_cookie($this->auth_session);
		return TRUE;
	}

	public function hash_password($password = null)
	{
		return password_hash($password, PASSWORD_BCRYPT);
	}

	public function check_password($password = null, $hash = null)
	{
		return password_verify($password, $hash);
	}

	public function login($identity = false, $password = false, $remember = FALSE)
	{
		$user = $this->db->where($this->identity_column, $identity)->limit(1)->order_by('id', 'desc')->get($this->table_users)->row_array();

		if (!empty($user['id'])) {
			if ($this->check_password($password, $user['password'])) {
				if ($user['status'] != 1) {
					return FALSE;
				}
				if (empty($user['remember_code'])) {
					$remember_code = $this->autoload_model->randomString();
				} else {
					$remember_code = $user['remember_code'];
				}
				$this->db->where('id', $user['id'])->update($this->table_users, array('remember_code' => $remember_code));
				$user['remember_code'] = $remember_code;
				$this->set_session($user);

				return TRUE;
			}
		}

		return FALSE;
	}

	public function set_session($user)
	{
		$session_data = array(
			'auth_email'	=> $user['email'],
			'auth_users_id'	=> $user['id'],
			'auth_code'		=> $user['remember_code']
		);

		$info = array(
			'name'   => $this->auth_session,
			'value'  => base64_encode(@$GLOBALS['auth_code'] . json_encode($session_data)),
			'expire' => 60 * 60 * 24 * 365
		);
		set_cookie($info);

		return TRUE;
	}

	function create_user($item = false)
	{
		$return['status'] = 0;
		$check_client = $this->check_user_identity('users', 'email', @$item['email']);
		if ($check_client['status'] == 1) {
			$password   	= $this->hash_password(@$item['password']);
			$insert_array 	= array(
				'email'						=> @$item['email'],
				'password'					=> $password,
				'creation_date'				=>	time(),
				'last_login'				=>	null,
				'status'					=>	1
			);

			$user_registration_fields = $GLOBALS['user_registration_fields'];
			unset($user_registration_fields['email']);
			unset($user_registration_fields['password']);
			unset($user_registration_fields['password_confirm']);

			if (correct_array(@$user_registration_fields)) {
				foreach ($user_registration_fields as $field_name => $field) {
					$insert_array[$field_name] 	= @$item[$field_name];
				}
			}

			$insert = $this->db->insert('users', $insert_array);
			if ($insert) {
				$id = $this->db->insert_id();
				$return['status']	= 1;
				$return['id']		= $id;
			} else {
				$return['error'] = @$this->lang->line('adm_error');
			}
		} else {
			$return = $check_client;
		}
		return $return;
	}

	function check_user_identity($table = 'users', $field = 'email', $value = false, $id = 0)
	{
		$return['status'] = 0;
		if ($field == 'email') {
			if (filter_var($value, FILTER_VALIDATE_EMAIL)) {
				$check = $this->db->select('id')->where('id !=', $id)->where($field, $value)->get($table)->result_array();
				if (count($check) == 0) {
					$return['status'] = 1;
				} else {
					$return['error'] = @$this->lang->line('adm_email_is_already_taken');
				}
			} else {
				$return['error'] = @$this->lang->line('adm_wrong_email');
			}
		} else if ($field == 'name') {
			if (!empty($value)) {
				$check = $this->db->select('id')->where('id !=', $id)->where($field, $value)->get($table)->result_array();
				if (count($check) == 0) {
					$return['status'] = 1;
				} else {
					$return['error'] = @$this->lang->line('adm_login_exist');
				}
			} else {
				$return['error'] = @$this->lang->line('adm_empty');
			}
		}
		return $return;
	}
}
