<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Admin_auth_model extends CI_Model
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper('cookie');
		$this->load->library('bcrypt');
		$this->qm_code					= @$GLOBALS['auth_code'];
		$this->qm_session				= 'QM_am';
		$this->identity_column			= 'email';
		$this->hash_method				= 'bcrypt';
		$this->salt_length				= 22;
		$this->store_salt				= FALSE;
		$this->lockout_time				= 1000;
		$this->maximum_login_attempts   = 3;
		$this->track_login_attempts		= TRUE;
		$this->errors					= array();
		$this->messages					= array();
		$this->table_admins				= 'admins';
		$this->table_login_attempts		= 'admins_login_attempts';
		$this->table_admins2groups		= 'admins2groups';
		$this->table_admins_groups		= 'admins_groups';
		$this->is_admin					= false;
		$this->is_moderator				= false;

		$GLOBALS['current_admin'] 		= false;

		$user_info = get_cookie($this->qm_session);
		$user_info = base64_decode($user_info);
		$user_info = preg_replace('/^' . $this->qm_code . '/', '', $user_info);
		$user_info = json_decode($user_info, true);

		if (is_array($user_info) and isset($user_info['qm_admins_id'])) {
			$check_user = $this->db->where('id', $user_info['qm_admins_id'])
				->where('remember_code', $user_info['qm_code'])
				->limit(1)->get($this->table_admins)->result_array();
			if (@$check_user[0]['id'] == $user_info['qm_admins_id']) {
				$GLOBALS['current_admin'] = $check_user[0];
				$groups 	= $this->db->where('admins_id', $GLOBALS['current_admin']['id'])->get($this->table_admins2groups)->result_array();
				$group_info = $this->db->where('id', @$groups[0]['groups_id'])->get($this->table_admins_groups)->row_array();

				$GLOBALS['current_admin']['privileges'] 				= json_decode(@$group_info['privileges'], true);
				$GLOBALS['current_admin']['privileges']['menus_items'] 	= @$GLOBALS['current_admin']['privileges']['menus'];
				$GLOBALS['current_admin']['admin_type'] = $group_info['name'];

				foreach ($groups as $g) {
					if ($g['groups_id'] == 1) {
						$this->is_admin = true;
						$this->is_moderator = false;
					} else if ($g['groups_id'] != 1 and !$this->is_admin) {
						$this->is_admin = false;
						$this->is_moderator = true;
					}
				}
			} else {
				$error = 2;
			}
		} else {
			$error = 1;
		}

		//	exit();
	}

	public function is_admin($id = false)
	{
		return $this->is_admin;
	}

	public function is_moderator($id = false)
	{
		return $this->is_moderator;
	}

	public function logged_in()
	{
		if ($GLOBALS['current_admin']) {
			return true;
		} else {
			return false;
		}
	}

	public function login($identity = false, $password = false, $remember = FALSE)
	{
		$query = $this->db->where($this->identity_column, $identity)
			->limit(1)
			->order_by('id', 'desc')
			->get($this->table_admins);

		if ($this->is_time_locked_out($identity)) {
			$this->hash_password($password);
			return FALSE;
		}

		if ($query->num_rows() === 1) {
			$user = $query->row();

			$password = $this->hash_password_db($user->id, $password);

			if ($password === TRUE) {
				if ($user->status == 0) {
					return FALSE;
				}
				if (empty($user->remember_code)) {
					$salt = $this->salt();
				} else {
					$salt = $user->remember_code;
				}
				$this->db->where('id', $user->id)->update($this->table_admins, array('remember_code' => $salt));
				$user->salt = $salt;
				$this->set_session($user);

				if ($remember && $this->config->item('remember_admins', 'ion_auth_admin')) {
					//	$this->remember_user($user->id);
				}
				return TRUE;
			}
		}
		$this->hash_password($password);

		$this->increase_login_attempts($identity);

		$this->set_error('login_unsuccessful');

		return FALSE;
	}

	public function logout()
	{
		delete_cookie($this->qm_session);
		return TRUE;
	}

	public function set_session($user)
	{
		$session_data = array(
			'qm_email'                => $user->email,
			'qm_admins_id'            => $user->id, //everyone likes to overwrite id so we'll use admins_id
			'qm_code'                 => $user->salt
		);

		$info = array(
			'name'   => $this->qm_session,
			'value'  => base64_encode($this->qm_code . json_encode($session_data)),
			'expire' => 60 * 60 * 24 * 365
		);
		set_cookie($info);

		return TRUE;
	}

	public function hash_password($password = false, $salt = false, $use_sha1_override = FALSE)
	{
		if (empty($password)) {
			return FALSE;
		}
		if ($use_sha1_override === FALSE && $this->hash_method == 'bcrypt') {
			return $this->bcrypt->hash($password);
		}
		if ($this->store_salt && $salt) {
			return  sha1($password . $salt);
		} else {
			$salt = $this->salt();
			return  $salt . substr(sha1($salt . $password), 0, -$this->salt_length);
		}
	}

	public function hash_password_db($id = false, $password = false, $use_sha1_override = FALSE)
	{
		if (empty($id) || empty($password)) {
			return FALSE;
		}

		$query = $this->db->select('password, salt')
			->where('id', $id)
			->limit(1)
			->order_by('id', 'desc')
			->get($this->table_admins);

		$hash_password_db = $query->row();

		if ($query->num_rows() !== 1) {
			return FALSE;
		}

		// bcrypt
		if ($use_sha1_override === FALSE && $this->hash_method == 'bcrypt') {
			if ($this->bcrypt->verify($password, $hash_password_db->password)) {
				return TRUE;
			}
			return FALSE;
		}

		// sha1
		if ($this->store_salt) {
			$db_password = sha1($password . $hash_password_db->salt);
		} else {
			$salt = substr($hash_password_db->password, 0, $this->salt_length);
			$db_password =  $salt . substr(sha1($salt . $password), 0, -$this->salt_length);
		}

		if ($db_password == $hash_password_db->password) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function salt()
	{
		$raw_salt_len = 16;

		$buffer = '';
		$buffer_valid = false;

		if (function_exists('mcrypt_create_iv') && !defined('PHALANGER')) {
			$buffer = mcrypt_create_iv($raw_salt_len, MCRYPT_DEV_URANDOM);
			if ($buffer) {
				$buffer_valid = true;
			}
		}

		if (!$buffer_valid && function_exists('openssl_random_pseudo_bytes')) {
			$buffer = openssl_random_pseudo_bytes($raw_salt_len);
			if ($buffer) {
				$buffer_valid = true;
			}
		}

		if (!$buffer_valid && @is_readable('/dev/urandom')) {
			$f = fopen('/dev/urandom', 'r');
			$read = strlen($buffer);
			while ($read < $raw_salt_len) {
				$buffer .= fread($f, $raw_salt_len - $read);
				$read = strlen($buffer);
			}
			fclose($f);
			if ($read >= $raw_salt_len) {
				$buffer_valid = true;
			}
		}

		if (!$buffer_valid || strlen($buffer) < $raw_salt_len) {
			$bl = strlen($buffer);
			for ($i = 0; $i < $raw_salt_len; $i++) {
				if ($i < $bl) {
					$buffer[$i] = $buffer[$i] ^ chr(mt_rand(0, 255));
				} else {
					$buffer .= chr(mt_rand(0, 255));
				}
			}
		}

		$salt = $buffer;

		// encode string with the Base64 variant used by crypt
		$base64_digits   = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/';
		$bcrypt64_digits = './ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
		$base64_string   = base64_encode($salt);
		$salt = strtr(rtrim($base64_string, '='), $base64_digits, $bcrypt64_digits);

		$salt = substr($salt, 0, $this->salt_length);


		return $salt;
	}

	public function is_time_locked_out($identity)
	{
		$this->db->where('time <', time() - $this->lockout_time)->delete($this->table_login_attempts);
		$atempts = $this->db->where('login', $identity)
			->order_by('id', 'DESC')
			->get($this->table_login_attempts)->result_array();
		return ((count($atempts) >= $this->maximum_login_attempts) ? true : false);
	}

	public function increase_login_attempts($identity)
	{
		if ($this->track_login_attempts) {
			$ip_address = $_SERVER['REMOTE_ADDR'];
			return $this->db->insert($this->table_login_attempts, array('ip_address' => $ip_address, 'login' => $identity, 'time' => time()));
		}
		return FALSE;
	}

	public function set_error($error)
	{
		$this->errors[] = $error;
		return $error;
	}

	public function errors()
	{
		$_output = '';
		foreach ($this->errors as $error) {
			$errorLang = $this->lang->line($error) ? $this->lang->line($error) : '##' . $error . '##';
			$_output .=  $errorLang . '<br>';
		}
		return $_output;
	}

	public function set_message($message)
	{
		$this->messages[] = $message;
		return $message;
	}

	public function messages()
	{
		$_output = '';
		foreach ($this->messages as $message) {
			$messageLang = $this->lang->line($message) ? $this->lang->line($message) : '##' . $message . '##';
			$_output .=  $messageLang . '<br>';
		}
		return $_output;
	}

	function create_user($item = false, $groups = array())
	{
		$return['status'] = 0;
		$check_user = $this->check_admins_identity('admins', $this->identity_column, @$item[$this->identity_column]);
		if ($check_user['status'] == 1) {
			if (empty($item['password'])) {
				$item['password'] = rand(10000, 99999);
			}
			$salt       	= rand(10000, 99999);
			$password   	= $this->hash_password(@$item['password'], $salt);
			$insert_array 	= array(
				'password'					=>	$password,
				'salt'						=>	$salt,
				'email'						=>	@$item['email'],
				'last_name'					=>	@$item['last_name'],
				'first_name'				=>	@$item['first_name'],
				'info'						=>	@$item['info'],
				'phone'						=>	null,
				'privileges'				=>	@$item['privileges'],
				'remember_code'				=>	null,
				'creation_date'				=>	time(),
				'last_login'				=>	null,
				'status'					=>	1
			);
			$insert = $this->db->insert('admins', $insert_array);
			if ($insert) {
				$id = $this->db->insert_id();
				if (is_array($groups) and count($groups) > 0) {
					foreach ($groups as $g) {
						$insert_array 	= array(
							'admins_id'	=>	$id,
							'groups_id'	=>	$g,
						);
						$insert = $this->db->insert('admins2groups', $insert_array);
					}
				}
				$return['status'] = 1;
				$return['id'] = $id;
			} else {
				$return['error'] = @$this->lang->line('adm_error');
			}
		} else {
			$return = $check_user['error'];
		}
		return $return;
	}

	function check_admins_identity($table = 'admins', $field = 'email', $value = false, $id = 0)
	{
		$return['status'] = 0;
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
		return $return;
	}
}
