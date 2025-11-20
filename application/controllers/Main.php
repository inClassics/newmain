<?php if (! defined('BASEPATH')) exit('No direct script access allowed');
require_once(APPPATH . 'controllers/main_parts/events_method.php');
require_once(APPPATH . 'controllers/main_parts/events_item_method.php');
require_once(APPPATH . 'controllers/main_parts/simple_page_method.php');


class Main extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		if (!@$GLOBALS['current_user']) {
			if (@$_GET['activate'] == 1) {
				if (!empty($_GET['code']) and !empty($_GET['code2'])) {
					if (is_string($_GET['code']) and is_string($_GET['code'])) {
						$user 		= explode('a', base64_decode($_GET['code']));
						$user_id 	= intval(@$user[0]);
						$user 		= $this->db->where('email_confirm', 0)->where('id', $user_id)->limit(1)->get('users')->row_array();
						if (@$user['activation_code'] == $_GET['code2'] and @$user['status'] != 1) {
							$update_array 						= array();
							$update_array['email_confirm']		= 1;
							$update_array['status']				= 1;
							$update_array['activation_code']	= null;
							$update = $this->db->where('id', $user_id)->update('users', $update_array);
							$this->account_activated = true;
						}
					}
				}
			} else if (!@$GLOBALS['current_user']) {
				if (@$_GET['recovery_password'] == 1 and !empty($_GET['user']) and !empty($_GET['code'])) {
					if (is_string($_GET['code']) and is_string($_GET['user'])) {
						$user		= explode('a', base64_decode($_GET['user']));
						$user_id	= intval(@$user[0]);
						$user		= $this->db->where('forgotten_password_code', @$_GET['code'])->where('id', $user_id)->limit(1)->get('users')->row_array();
						if (!empty($user)) {
							$this->account_restore		= true;
							if ($user['forgotten_password_code_date'] > (time() - @$GLOBALS['restore_link_term'] * 60)) {
								$this->account_restore_id	= $user['id'];
							}
						}
					}
				}
			}
		}
	}

	public function index()
	{
		$home_item 						= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'menus_items', array('controllers_id' => 1), false, false, 1);
		$data['item_page'] 				= @$home_item[0];
		if (!@$data['item_page']) {
			show_404();
		}
		$data['item_page']['content'] 	= json_decode($data['item_page']['content'], true);
		$data['article'] 				= $data['item_page'];
		$data['article']['image'] 		= @$data['item_page']['images'][0]['image'];
		$data['article']['image_mobile'] = @$data['item_page']['images'][1]['image'];
		$data['admin_area'] 			= 'menus_items';
		$data['admin_area_item']		= $data['item_page'];

		$data['seo'] = $this->autoload_model->seo($data['item_page']);



		$this->templates->template_view($data, 'home_view');
	}

	public function simple_page($id = false)
	{
		return simple_page_method($this, $id);
	}

	public function quotes($id = false)
	{
		$data['item_page'] 	= $this->autoload_model->get_item_lang('menus_items', @$id, @$GLOBALS['current_lang']['id']);
		if (!$data['item_page'] or @$data['item_page']['status'] != 1) {
			show_404();
		}
		$data['admin_area'] 			= 'info_quotes';
		$data['admin_area_item']		= $data['item_page'];

		$data['seo'] = $this->autoload_model->seo($data['item_page']);
		$data['item_page']['images'] = $this->autoload_model->get_items('menus_items_images', array('status' => 1, 'item_id' => $data['item_page']['id']), false, array(array('field' => 'sort_order', 'type' => 'ASC')));

		if (count($GLOBALS['langs']) > 1) {
			$data['langs_menu'] = array();
			foreach ($GLOBALS['langs'] as $l) {
				//	$item_page = $this->autoload_model->get_item__lang('menus_items', @$id, @$l['id'], intval(@$GLOBALS['settings']['default_langs_id']));
				$item_page = $this->autoload_model->get_item_lang('menus_items', @$data['item_page']['id'], @$l['id']);
				if ($item_page) {
					$data['langs_menu'][@$l['id']] = $item_page['alias'];
				}
			}
		}

		$data['item_page']['content'] 	= json_decode($data['item_page']['content'], true);
		$data['article'] 				= $data['item_page'];
		$data['article']['image'] 		= @$data['item_page']['images'][0]['image'];

		$this->templates->template_view($data, 'pages/quotes_view');
	}

	public function news_events($id = false)
	{
		$data['item_page'] = $this->autoload_model->get_item_lang('menus_items', @$id, @$GLOBALS['current_lang']['id']);
		if (!$data['item_page'] or @$data['item_page']['status'] != 1) {
			show_404();
		}
		$data['item_news_page'] = $data['item_page'];
		$data['admin_area'] 	= 'news';

		if (count($GLOBALS['langs']) > 1) {
			$data['langs_menu'] = array();
			foreach ($GLOBALS['langs'] as $l) {
				$item_page = $this->autoload_model->get_item_lang('menus_items', @$id, @$l['id']);
				if ($item_page) {
					$data['langs_menu'][@$l['id']] = $item_page['alias'];
				}
			}
		}

		$cond_array							= array('status' => 1);
		$data['news_labels']				= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'news_labels', $cond_array);
		$GLOBALS['news_labels']				= $this->autoload_model->reverse_array($data['news_labels']);

		$this->load->library('pagination');
		$cond_array				=	array('status' => 1, 'date < ' => time());

		if (@$_GET['labels_id']) {
			$cond_array['news_labels_id'] = intval(@$_GET['labels_id']);
		}
		$config['use_page_numbers'] 		=	true;
		$config['page_query_string']		=	true;
		$config['query_string_segment'] 	=	'page';
		$config['per_page']					=	((is_numeric(@$data['item_page']['per_page']) and intval(@$data['item_page']['per_page']) > 0) ? intval($data['item_page']['per_page']) : ((@$GLOBALS['per_page']) ? @$GLOBALS['per_page'] : 12));
		$limit								=	(intval(@$_GET[$config['query_string_segment']]) - 1) * $config['per_page'];
		$data['counter']					=	intval(@$_GET[$config['query_string_segment']]);
		$total								=	$this->autoload_model->get_items_total_lang(@$GLOBALS['current_lang']['id'], 'news', $cond_array);

		$suffix								=	$_SERVER['QUERY_STRING'];
		$suffix								=	preg_replace('/(\&|)' . $config['query_string_segment'] . '\=(\d+|)/', '', $suffix);
		$suffix								=	preg_replace('/^\&/', '', $suffix);
		$config['suffix']					=	((!empty($suffix)) ? '?' . $suffix : '');
		$config['suffix'] 					=	preg_replace('/^\?/', '&', $config['suffix']);
		$config['base_url']					=	'/' . @$GLOBALS['current_lang']['alias_url'] . $data['item_page']['alias'];
		$config['first_url']				=	$config['base_url'];
		$config['total_rows']				=	$total;
		$this->pagination->initialize($config);

		if (intval(@$_GET[$config['query_string_segment']]) > 1) {
			if (intval(@$_GET[$config['query_string_segment']]) > 2) {
				$data['meta_prev_page']		=	$config['base_url'] . '?' . $config['query_string_segment'] . '=' . (intval(@$_GET[$config['query_string_segment']]) - 1);
			} else {
				$data['meta_prev_page']		=	$config['base_url'];
			}
		}

		$data['news']						= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'news', $cond_array, false, array(array('field' => 'on_top', 'type' => 'DESC'), array('field' => 'date', 'type' => 'DESC')), $config['per_page'], $limit);

		$data['seo'] = $this->autoload_model->seo($data['item_page']);

		$this->templates->template_view($data, 'pages/news_events_view');
	}

	public function news($id = false)
	{
		$data['item_page'] = $this->autoload_model->get_item_lang('menus_items', @$id, @$GLOBALS['current_lang']['id']);
		if (!$data['item_page'] or @$data['item_page']['status'] != 1) {
			show_404();
		}
		$data['item_news_page'] = $data['item_page'];
		$data['admin_area'] 	= 'news';

		if (count($GLOBALS['langs']) > 1) {
			$data['langs_menu'] = array();
			foreach ($GLOBALS['langs'] as $l) {
				$item_page = $this->autoload_model->get_item_lang('menus_items', @$id, @$l['id']);
				if ($item_page) {
					$data['langs_menu'][@$l['id']] = $item_page['alias'];
				}
			}
		}

		$cond_array							=	array('status' => 1);
		$join_array							=	array();

		$join_array[] = array(
			'table'		=>	'news as n',
			'condition'	=>	't.id = n.news_labels_id AND n.status = 1',
			'type'		=>	'inner'
		);
		$join_array[] = array(
			'table'		=>	'news_texts as nt',
			'condition'	=>	'n.id = nt.id AND nt.status_lang = 1',
			'type'		=>	'inner'
		);

		$this->db->select('t.*, tt.*');
		$this->db->group_by('t.id');
		$this->db->order_by('tt.name');
		$data['news_labels']				= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'news_labels', $cond_array, $join_array);
		$data['news_labels']				= $this->autoload_model->reverse_array($data['news_labels']);

		$GLOBALS['news_labels'] 			= $data['news_labels'];

		$this->load->library('pagination');
		$cond_array				=	array('status' => 1, 'date < ' => time());

		if (@$_GET['labels_id']) {
			$cond_array['news_labels_id'] = intval(@$_GET['labels_id']);
		}
		$config['use_page_numbers'] 		=	true;
		$config['page_query_string']		=	true;
		$config['query_string_segment'] 	=	'page';
		$config['per_page']					=	((is_numeric(@$data['item_page']['per_page']) and intval(@$data['item_page']['per_page']) > 0) ? intval($data['item_page']['per_page']) : ((@$GLOBALS['per_page']) ? @$GLOBALS['per_page'] : 12));
		$limit								=	(intval(@$_GET[$config['query_string_segment']]) - 1) * $config['per_page'];
		$data['counter']					=	intval(@$_GET[$config['query_string_segment']]);
		$total								=	$this->autoload_model->get_items_total_lang(@$GLOBALS['current_lang']['id'], 'news', $cond_array);

		$suffix								=	$_SERVER['QUERY_STRING'];
		$suffix								=	preg_replace('/(\&|)' . $config['query_string_segment'] . '\=(\d+|)/', '', $suffix);
		$suffix								=	preg_replace('/^\&/', '', $suffix);
		$config['suffix']					=	((!empty($suffix)) ? '?' . $suffix : '');
		$config['suffix'] 					=	preg_replace('/^\?/', '&', $config['suffix']);
		$config['base_url']					=	'/' . @$GLOBALS['current_lang']['alias_url'] . $data['item_page']['alias'];
		$config['first_url']				=	$config['base_url'];
		$config['total_rows']				=	$total;
		$this->pagination->initialize($config);

		if (intval(@$_GET[$config['query_string_segment']]) > 1) {
			if (intval(@$_GET[$config['query_string_segment']]) > 2) {
				$data['meta_prev_page']		=	$config['base_url'] . '?' . $config['query_string_segment'] . '=' . (intval(@$_GET[$config['query_string_segment']]) - 1);
			} else {
				$data['meta_prev_page']		=	$config['base_url'];
			}
		}

		$data['news']						= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'news', $cond_array, false, array(array('field' => 'on_top', 'type' => 'DESC'), array('field' => 'date', 'type' => 'DESC')), $config['per_page'], $limit);

		$data['seo'] = $this->autoload_model->seo($data['item_page']);

		$this->templates->template_view($data, 'pages/news_view');
	}

	public function news_item($id = false, $alias_url = false)
	{
		$data['item_page'] = $this->autoload_model->get_item_lang('menus_items', @$id, @$GLOBALS['current_lang']['id']);
		if (!$data['item_page'] or @$data['item_page']['status'] != 1) {
			show_404();
		}

		$data['new'] = $this->autoload_model->get_item_alias_lang('news', $alias_url, @$GLOBALS['current_lang']['id']);
		if (
			!$data['new'] or @$data['new']['status_lang'] != 1 or
			!empty($data['new']['link']) or @$data['new']['status'] != 1 or
			$data['new']['date'] > time()
		) {
			show_404();
		}

		$GLOBALS['news_labels'] = $this->autoload_model->reverse_array($this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'news_labels', array('status' => 1)));

		$data['new']['content'] = json_decode($data['new']['content'], true);
		$data['article'] 			= $data['new'];
		$data['article']['label'] 	= $data['item_page']['name'];
		$data['admin_area'] 		= 'news';
		$data['admin_area_item']	= $data['new'];

		if (count($GLOBALS['langs']) > 1) {
			$data['langs_menu'] = array();
			foreach ($GLOBALS['langs'] as $l) {
				$item_page	= $this->autoload_model->get_item_lang('menus_items', @$id, @$l['id']);
				if ($item_page) {
					$data['langs_menu'][@$l['id']] = $item_page['alias'];
					$new		= $this->autoload_model->get_item_lang('news', @$data['new']['id'], @$l['id']);
					if ($new) {
						$data['langs_menu'][@$l['id']] = $item_page['alias'] . '/' . $new['alias'];
					}
				}
			}
		}

		$cond_array					= array('status' => 1, 'date < ' => $data['new']['date']);
		$data['news']			= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'news', $cond_array, false, array(array('field' => 'date', 'type' => 'DESC')), 6);
		if ($data['news'] and count($data['news']) < 6) {
			$cond_array				= array('status' => 1, 'id > ' => @$data['new']['id']);
			$data['news_more']	= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'news', $cond_array, false, array(array('field' => 'date', 'type' => 'DESC')), 6 - count($data['news']));
			if ($data['news_more'] and count($data['news_more']) > 0) {
				$data['news'] 	= array_merge(array_reverse($data['news_more']), $data['news']);
			}
		} else if (!$data['news'] or count($data['news']) == 0) {
			$cond_array				= array('status' => 1, 'id > ' => @$data['new']['id']);
			$data['news_more']	= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'news', $cond_array, false, array(array('field' => 'date', 'type' => 'DESC')), 6);
			if ($data['news_more'] and count($data['news_more']) > 0) {
				$data['news'] 	= array_reverse($data['news_more']);
			}
		}

		$data['comments_script'] = @$GLOBALS['settings']['news_comments_script'];

		$data['seo'] = $this->autoload_model->seo($data['new']);
		$data['page_item'] = $data['new'];

		$this->templates->template_view($data, 'pages/article_view');
	}

	public function events($id = false)
	{
		return events_method($this, $id);
		function load_past_events($controller)
		{
			$controller->load->helper('url');
			$controller->load->helper('form');
			$controller->load->model('your_model'); // adjust if needed

			$cond = ['status' => 1];
			$join = [];

			$controller->db->select('t.*, tt.*');
			$controller->db->order_by('t.date', 'DESC');

			$cond['(t.date <'] = time();

			$past_events = $controller->autoload_model->get_items_lang(
				$GLOBALS['current_lang']['id'],
				'events',
				$cond,
				$join,
				array(),
				1000, // or paginate separately
				0
			);

			$html = '';
			foreach ($past_events as $event) {
				ob_start();
				$events_item = $event;
				include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/events_item.php');
				$html .= ob_get_clean();
			}

			echo json_encode(['html' => $html]);
		}
	}

	public function events_item($id = false, $alias_url = false)
	{
		return events_item_method($this, $id, $alias_url);
	}

	public function medias($id = false)
	{
		$data['item_page'] = $this->autoload_model->get_item_lang('menus_items', @$id, @$GLOBALS['current_lang']['id']);
		if (!$data['item_page'] or @$data['item_page']['status'] != 1) {
			show_404();
		}
		$data['item_medias_page'] = $data['item_page'];
		$data['admin_area'] 	= 'medias';

		if (count($GLOBALS['langs']) > 1) {
			$data['langs_menu'] = array();
			foreach ($GLOBALS['langs'] as $l) {
				$item_page = $this->autoload_model->get_item_lang('menus_items', @$id, @$l['id']);
				if ($item_page) {
					$data['langs_menu'][@$l['id']] = $item_page['alias'];
				}
			}
		}

		$this->load->library('pagination');
		$cond_array				=	array('status' => 1, 'date < ' => time());

		$config['use_page_numbers'] 		=	true;
		$config['page_query_string']		=	true;
		$config['query_string_segment'] 	=	'page';
		$config['per_page']					=	((is_numeric(@$data['item_page']['per_page']) and intval(@$data['item_page']['per_page']) > 0) ? intval($data['item_page']['per_page']) : ((@$GLOBALS['per_page']) ? @$GLOBALS['per_page'] : 12));
		$limit								=	(intval(@$_GET[$config['query_string_segment']]) - 1) * $config['per_page'];
		$data['counter']					=	intval(@$_GET[$config['query_string_segment']]);
		$total								=	$this->autoload_model->get_items_total_lang(@$GLOBALS['current_lang']['id'], 'medias', $cond_array);

		$suffix								=	$_SERVER['QUERY_STRING'];
		$suffix								=	preg_replace('/(\&|)' . $config['query_string_segment'] . '\=(\d+|)/', '', $suffix);
		$suffix								=	preg_replace('/^\&/', '', $suffix);
		$config['suffix']					=	((!empty($suffix)) ? '?' . $suffix : '');
		$config['suffix'] 					=	preg_replace('/^\?/', '&', $config['suffix']);
		$config['base_url']					=	'/' . @$GLOBALS['current_lang']['alias_url'] . $data['item_page']['alias'];
		$config['first_url']				=	$config['base_url'];
		$config['total_rows']				=	$total;
		$this->pagination->initialize($config);

		if (intval(@$_GET[$config['query_string_segment']]) > 1) {
			if (intval(@$_GET[$config['query_string_segment']]) > 2) {
				$data['meta_prev_page']		=	$config['base_url'] . '?' . $config['query_string_segment'] . '=' . (intval(@$_GET[$config['query_string_segment']]) - 1);
			} else {
				$data['meta_prev_page']		=	$config['base_url'];
			}
		}

		$data['medias']					= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'medias', $cond_array, false, array(array('field' => 'date', 'type' => 'DESC')), $config['per_page'], $limit);






		$data['seo'] = $this->autoload_model->seo($data['item_page']);

		$this->templates->template_view($data, 'pages/medias_view');
	}

	public function medias_item($id = false, $alias_url = false)
	{
		$data['item_page'] = $this->autoload_model->get_item_lang('menus_items', @$id, @$GLOBALS['current_lang']['id']);
		if (!$data['item_page'] or @$data['item_page']['status'] != 1) {
			show_404();
		}
		$data['media'] = $this->autoload_model->get_item_alias_lang('medias', $alias_url, @$GLOBALS['current_lang']['id']);
		if (!$data['media'] or @$data['media']['status'] != 1) {
			show_404();
		}
		$data['admin_area'] 	= 'medias';
		$data['admin_area_item'] = $data['media'];

		$data['media']['images'] = $this->autoload_model->get_items('medias_images', array('status' => 1, 'item_id' => $data['media']['id']), false, array(array('field' => 'sort_order', 'type' => 'ASC')));

		$data['media']['images_ckfinder'] = $this->autoload_model->get_items(
			'medias_ckfinder_images',
			array('status' => 1, 'item_id' => $data['media']['id']),
			false,
			array(array('field' => 'sort_order', 'type' => 'ASC'))
		);

		if (count($GLOBALS['langs']) > 1) {
			$data['langs_menu'] = array();
			foreach ($GLOBALS['langs'] as $l) {
				$item_page	= $this->autoload_model->get_item_lang('menus_items', @$id, @$l['id']);
				if ($item_page) {
					$data['langs_menu'][@$l['id']] = $item_page['alias'];
					$media		= $this->autoload_model->get_item_lang('medias', @$data['media']['id'], @$l['id']);
					if ($media) {
						$data['langs_menu'][@$l['id']] = $item_page['alias'] . '/' . $media['alias'];
					}
				}
			}
		}

		$cond_array					= array('status' => 1, 'id < ' => $data['media']['id']);
		$data['medias']			= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'medias', $cond_array, false, array(array('field' => 'id', 'type' => 'DESC')), 6);
		if ($data['medias'] and count($data['medias']) < 6) {
			$cond_array				= array('status' => 1, 'id > ' => @$data['media']['id']);
			$data['medias_more']	= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'medias', $cond_array, false, array(array('field' => 'id', 'type' => 'DESC')), 6 - count($data['medias']));
			if ($data['medias_more'] and count($data['medias_more']) > 0) {
				$data['medias'] 	= array_merge(array_reverse($data['medias_more']), $data['medias']);
			}
		} else if (!$data['medias'] or count($data['medias']) == 0) {
			$cond_array				= array('status' => 1, 'id > ' => @$data['media']['id']);
			$data['medias_more']	= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'medias', $cond_array, false, array(array('field' => 'id', 'type' => 'DESC')), 6);
			if ($data['medias_more'] and count($data['medias_more']) > 0) {
				$data['medias'] 	= array_reverse($data['medias_more']);
			}
		}

		$data['seo'] = $this->autoload_model->seo($data['media']);
		$data['page_item']	= $data['media'];


		$this->templates->template_view($data, 'pages/media_view');
	}

	public function galleries($id = false)
	{
		$data['item_page'] = $this->autoload_model->get_item_lang('menus_items', @$id, @$GLOBALS['current_lang']['id']);
		if (!$data['item_page'] or @$data['item_page']['status'] != 1) {
			show_404();
		}
		$data['item_galleries_page'] = $data['item_page'];
		$data['admin_area'] 	= 'galleries';

		if (count($GLOBALS['langs']) > 1) {
			$data['langs_menu'] = array();
			foreach ($GLOBALS['langs'] as $l) {
				$item_page = $this->autoload_model->get_item_lang('menus_items', @$id, @$l['id']);
				if ($item_page) {
					$data['langs_menu'][@$l['id']] = $item_page['alias'];
				}
			}
		}

		$this->load->library('pagination');
		$cond_array				=	array('status' => 1);

		$config['use_page_numbers'] 		=	true;
		$config['page_query_string']		=	true;
		$config['query_string_segment'] 	=	'page';
		$config['per_page']					=	((is_numeric(@$data['item_page']['per_page']) and intval(@$data['item_page']['per_page']) > 0) ? intval($data['item_page']['per_page']) : ((@$GLOBALS['per_page']) ? @$GLOBALS['per_page'] : 12));
		$limit								=	(intval(@$_GET[$config['query_string_segment']]) - 1) * $config['per_page'];
		$data['counter']					=	intval(@$_GET[$config['query_string_segment']]);
		$total								=	$this->autoload_model->get_items_total_lang(@$GLOBALS['current_lang']['id'], 'galleries', $cond_array);

		$suffix								=	$_SERVER['QUERY_STRING'];
		$suffix								=	preg_replace('/(\&|)' . $config['query_string_segment'] . '\=(\d+|)/', '', $suffix);
		$suffix								=	preg_replace('/^\&/', '', $suffix);
		$config['suffix']					=	((!empty($suffix)) ? '?' . $suffix : '');
		$config['suffix'] 					=	preg_replace('/^\?/', '&', $config['suffix']);
		$config['base_url']					=	'/' . @$GLOBALS['current_lang']['alias_url'] . $data['item_page']['alias'];
		$config['first_url']				=	$config['base_url'];
		$config['total_rows']				=	$total;
		$this->pagination->initialize($config);

		if (intval(@$_GET[$config['query_string_segment']]) > 1) {
			if (intval(@$_GET[$config['query_string_segment']]) > 2) {
				$data['meta_prev_page']		=	$config['base_url'] . '?' . $config['query_string_segment'] . '=' . (intval(@$_GET[$config['query_string_segment']]) - 1);
			} else {
				$data['meta_prev_page']		=	$config['base_url'];
			}
		}

		$data['header_images_desktop'] = $this->autoload_model->get_items(
			'menu_items_ckfinder_images',
			array('status' => 1, 'item_id' => $data['item_page']['id']),
			false,
			array(array('field' => 'sort_order', 'type' => 'ASC'))
		);

		$data['header_images_mobile'] = $this->autoload_model->get_items(
			'menu_items_ckfinder_images_mobile',
			array('status' => 1, 'item_id' => $data['item_page']['id']),
			false,
			array(array('field' => 'sort_order', 'type' => 'ASC'))
		);

		$data['galleries']					= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'galleries', $cond_array, false, array(array('field' => 'sort_order', 'type' => 'DESC')), $config['per_page'], $limit);
		$data['item_page']['content'] 	= json_decode($data['item_page']['content'], true);

		$data['article'] 				= $data['item_page'];

		$data['seo'] = $this->autoload_model->seo($data['item_page']);

		$this->templates->template_view($data, 'pages/galleries_view');
	}

	public function galleries_item($id = false, $alias_url = false)
	{
		$data['item_page'] = $this->autoload_model->get_item_lang('menus_items', @$id, @$GLOBALS['current_lang']['id']);
		if (!$data['item_page'] or @$data['item_page']['status'] != 1) {
			show_404();
		}

		$data['gallery'] = $this->autoload_model->get_item_alias_lang('galleries', $alias_url, @$GLOBALS['current_lang']['id']);
		if (!$data['gallery'] or @$data['gallery']['status'] != 1) {
			show_404();
		}
		$data['admin_area'] 	= 'galleries';
		$data['admin_area_item'] = $data['gallery'];

		$data['gallery']['images'] = $this->autoload_model->get_items('galleries_images', array('status' => 1, 'item_id' => $data['gallery']['id']), false, array(array('field' => 'sort_order', 'type' => 'ASC')));

		if (count($GLOBALS['langs']) > 1) {
			$data['langs_menu'] = array();
			foreach ($GLOBALS['langs'] as $l) {
				$item_page	= $this->autoload_model->get_item_lang('menus_items', @$id, @$l['id']);
				if ($item_page) {
					$data['langs_menu'][@$l['id']] = $item_page['alias'];
					$gallery		= $this->autoload_model->get_item_lang('galleries', @$data['gallery']['id'], @$l['id']);
					if ($gallery) {
						$data['langs_menu'][@$l['id']] = $item_page['alias'] . '/' . $gallery['alias'];
					}
				}
			}
		}

		$cond_array					= array('status' => 1, 'id < ' => $data['gallery']['id']);
		$data['galleries']				= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'galleries', $cond_array, false, array(array('field' => 'id', 'type' => 'DESC')), 6);
		if ($data['galleries'] and count($data['galleries']) < 6) {
			$cond_array				= array('status' => 1, 'id > ' => @$data['gallery']['id']);
			$data['galleries_more']	= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'galleries', $cond_array, false, array(array('field' => 'id', 'type' => 'DESC')), 6 - count($data['galleries']));
			if ($data['galleries_more'] and count($data['galleries_more']) > 0) {
				$data['galleries'] 	= array_merge(array_reverse($data['galleries_more']), $data['galleries']);
			}
		} else if (!$data['galleries'] or count($data['galleries']) == 0) {
			$cond_array				= array('status' => 1, 'id > ' => @$data['gallery']['id']);
			$data['galleries_more']	= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'galleries', $cond_array, false, array(array('field' => 'id', 'type' => 'DESC')), 6);
			if ($data['galleries_more'] and count($data['galleries_more']) > 0) {
				$data['galleries'] 	= array_reverse($data['galleries_more']);
			}
		}

		$data['seo'] = $this->autoload_model->seo($data['gallery']);
		$data['page_item']	= $data['gallery'];

		$this->templates->template_view($data, 'pages/gallery_view');
	}

	public function albums($id = false)
	{
		$data['item_page'] = $this->autoload_model->get_item_lang('menus_items', @$id, @$GLOBALS['current_lang']['id']);
		if (!$data['item_page'] or @$data['item_page']['status'] != 1) {
			show_404();
		}
		$data['item_albums_page'] = $data['item_page'];
		$data['admin_area'] 	= 'albums';

		if (count($GLOBALS['langs']) > 1) {
			$data['langs_menu'] = array();
			foreach ($GLOBALS['langs'] as $l) {
				$item_page = $this->autoload_model->get_item_lang('menus_items', @$id, @$l['id']);
				if ($item_page) {
					$data['langs_menu'][@$l['id']] = $item_page['alias'];
				}
			}
		}

		$this->load->library('pagination');
		$cond_array				=	array('status' => 1);

		$config['use_page_numbers'] 		=	true;
		$config['page_query_string']		=	true;
		$config['query_string_segment'] 	=	'page';
		$config['per_page']					=	((is_numeric(@$data['item_page']['per_page']) and intval(@$data['item_page']['per_page']) > 0) ? intval($data['item_page']['per_page']) : ((@$GLOBALS['per_page']) ? @$GLOBALS['per_page'] : 12));
		$limit								=	(intval(@$_GET[$config['query_string_segment']]) - 1) * $config['per_page'];
		$data['counter']					=	intval(@$_GET[$config['query_string_segment']]);
		$total								=	$this->autoload_model->get_items_total_lang(@$GLOBALS['current_lang']['id'], 'albums', $cond_array);

		$suffix								=	$_SERVER['QUERY_STRING'];
		$suffix								=	preg_replace('/(\&|)' . $config['query_string_segment'] . '\=(\d+|)/', '', $suffix);
		$suffix								=	preg_replace('/^\&/', '', $suffix);
		$config['suffix']					=	((!empty($suffix)) ? '?' . $suffix : '');
		$config['suffix'] 					=	preg_replace('/^\?/', '&', $config['suffix']);
		$config['base_url']					=	'/' . @$GLOBALS['current_lang']['alias_url'] . $data['item_page']['alias'];
		$config['first_url']				=	$config['base_url'];
		$config['total_rows']				=	$total;
		$this->pagination->initialize($config);

		if (intval(@$_GET[$config['query_string_segment']]) > 1) {
			if (intval(@$_GET[$config['query_string_segment']]) > 2) {
				$data['meta_prev_page']		=	$config['base_url'] . '?' . $config['query_string_segment'] . '=' . (intval(@$_GET[$config['query_string_segment']]) - 1);
			} else {
				$data['meta_prev_page']		=	$config['base_url'];
			}
		}

		$data['albums']					= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'albums', $cond_array, false, array(array('field' => 'date', 'type' => 'DESC')), $config['per_page'], $limit);

		$data['seo'] = $this->autoload_model->seo($data['item_page']);

		if (!empty(@$GLOBALS['settings']['alternative_albums_page'])) {
			$this->templates->template_view($data, 'pages/inc/pages/albums/' . @$GLOBALS['settings']['alternative_albums_page'] . '.php');
		} else {
			$this->templates->template_view($data, 'pages/albums_view');
		}
	}

	public function albums_item($id = false, $alias_url = false)
	{
		$data['item_page'] = $this->autoload_model->get_item_lang('menus_items', @$id, @$GLOBALS['current_lang']['id']);
		if (!$data['item_page'] or @$data['item_page']['status'] != 1) {
			show_404();
		}

		$data['album'] = $this->autoload_model->get_item_alias_lang('albums', $alias_url, @$GLOBALS['current_lang']['id']);
		if (!$data['album'] or @$data['album']['status'] != 1) {
			show_404();
		}
		$data['admin_area'] 	= 'albums';
		$data['admin_area_item'] = $data['album'];

		if (count($GLOBALS['langs']) > 1) {
			$data['langs_menu'] = array();
			foreach ($GLOBALS['langs'] as $l) {
				$item_page	= $this->autoload_model->get_item_lang('menus_items', @$id, @$l['id']);
				if ($item_page) {
					$data['langs_menu'][@$l['id']] = $item_page['alias'];
					$album		= $this->autoload_model->get_item_lang('albums', @$data['album']['id'], @$l['id']);
					if ($album) {
						$data['langs_menu'][@$l['id']] = $item_page['alias'] . '/' . $album['alias'];
					}
				}
			}
		}

		$data['album']['performers_ids'] = json_decode($data['album']['performers_ids'], true);
		$persons_ids = array(0 => 0);
		if (correct_array($data['album']['performers_ids'])) {
			foreach ($data['album']['performers_ids'] as $itm) {
				$persons_ids[$itm] = $itm;
			}
			$cond_array			= array('status' => 1, 'id' => $persons_ids);
			$data['persons']	= $this->autoload_model->reverse_array($this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'persons', $cond_array, false, array(array('field' => 'sort_order', 'type' => 'ASC'))));
			if (!empty(@$data['persons'])) {
				$persons_item_page = $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'menus_items', array('status' => 1, 'controllers_id' => 11));
				if ($persons_item_page) {
					$data['persons_page_alias'] = @$persons_item_page[0]['alias'];
				}
			}
		}

		$data['album']['services'] 	= $this->site_model->albums_services(@$data['album']['services']);
		$data['album']['accordions'] = array();

		$accordions_tabs = array('performers', 'tracks');
		foreach ($accordions_tabs as $accordions_tab) {
			if (!empty($data['album'][$accordions_tab]) or ($accordions_tab == 'performers' and correct_array(@$data['persons']))) {
				$data['album']['accordions'][$accordions_tab] = array('name' => @$GLOBALS['translations'][$accordions_tab . '_title'], 'content' => @$data['album'][$accordions_tab]);
			}
		}

		if (!empty($data['album']['quotes'])) {
			$data['album']['quotes']	= preg_replace('/\<hr(\s+|)(\/|)(\s+|)\>/', '<hr>', $data['album']['quotes']);
			$data['album']['quotes']	= explode("<hr>", $data['album']['quotes']);
		}

		$cond_array					= array('status' => 1, 'id < ' => $data['album']['id']);
		$data['albums']				= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'albums', $cond_array, false, array(array('field' => 'id', 'type' => 'DESC')), 6);
		if ($data['albums'] and count($data['albums']) < 6) {
			$cond_array				= array('status' => 1, 'id > ' => @$data['album']['id']);
			$data['albums_more']	= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'albums', $cond_array, false, array(array('field' => 'id', 'type' => 'DESC')), 6 - count($data['albums']));
			if ($data['albums_more'] and count($data['albums_more']) > 0) {
				$data['albums'] 	= array_merge(array_reverse($data['albums_more']), $data['albums']);
			}
		} else if (!$data['albums'] or count($data['albums']) == 0) {
			$cond_array				= array('status' => 1, 'id > ' => @$data['album']['id']);
			$data['albums_more']	= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'albums', $cond_array, false, array(array('field' => 'id', 'type' => 'DESC')), 6);
			if ($data['albums_more'] and count($data['albums_more']) > 0) {
				$data['albums'] 	= array_reverse($data['albums_more']);
			}
		}

		$data['seo'] = $this->autoload_model->seo($data['album']);
		$data['page_item']	= $data['album'];

		if (!empty(@$GLOBALS['settings']['alternative_albums_item'])) {
			$this->templates->template_view($data, 'pages/inc/pages/albums/' . @$GLOBALS['settings']['alternative_albums_item'] . '.php');
		} else {
			$this->templates->template_view($data, 'pages/album_view');
		}
	}

	public function singles($id = false)
	{
		$data['item_page'] = $this->autoload_model->get_item_lang('menus_items', @$id, @$GLOBALS['current_lang']['id']);


		if (!$data['item_page'] or @$data['item_page']['status'] != 1) {
			show_404();
		}
		$data['item_single_page'] = $data['item_page'];
		$data['admin_area'] 	= 'singles';

		if (count($GLOBALS['langs']) > 1) {
			$data['langs_menu'] = array();
			foreach ($GLOBALS['langs'] as $l) {
				$item_page = $this->autoload_model->get_item_lang('menus_items', @$id, @$l['id']);
				if ($item_page) {
					$data['langs_menu'][@$l['id']] = $item_page['alias'];
				}
			}
		}

		$this->load->library('pagination');
		$cond_array				=	array('status' => 1);

		$config['use_page_numbers'] 		=	true;
		$config['page_query_string']		=	true;
		$config['query_string_segment'] 	=	'page';
		$config['per_page']					=	((is_numeric(@$data['item_page']['per_page']) and intval(@$data['item_page']['per_page']) > 0) ? intval($data['item_page']['per_page']) : ((@$GLOBALS['per_page']) ? @$GLOBALS['per_page'] : 12));
		$limit								=	(intval(@$_GET[$config['query_string_segment']]) - 1) * $config['per_page'];
		$data['counter']					=	intval(@$_GET[$config['query_string_segment']]);
		$total								=	$this->autoload_model->get_items_total_lang(@$GLOBALS['current_lang']['id'], 'singles', $cond_array);

		$suffix								=	$_SERVER['QUERY_STRING'];
		$suffix								=	preg_replace('/(\&|)' . $config['query_string_segment'] . '\=(\d+|)/', '', $suffix);
		$suffix								=	preg_replace('/^\&/', '', $suffix);
		$config['suffix']					=	((!empty($suffix)) ? '?' . $suffix : '');
		$config['suffix'] 					=	preg_replace('/^\?/', '&', $config['suffix']);
		$config['base_url']					=	'/' . @$GLOBALS['current_lang']['alias_url'] . $data['item_page']['alias'];
		$config['first_url']				=	$config['base_url'];
		$config['total_rows']				=	$total;
		$this->pagination->initialize($config);

		if (intval(@$_GET[$config['query_string_segment']]) > 1) {
			if (intval(@$_GET[$config['query_string_segment']]) > 2) {
				$data['meta_prev_page']		=	$config['base_url'] . '?' . $config['query_string_segment'] . '=' . (intval(@$_GET[$config['query_string_segment']]) - 1);
			} else {
				$data['meta_prev_page']		=	$config['base_url'];
			}
		}

		$data['singles']					= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'singles', $cond_array, false, array(array('field' => 'date', 'type' => 'DESC')), $config['per_page'], $limit);




		$data['seo'] = $this->autoload_model->seo($data['item_page']);


		// Group singles by albums_id
		$grouped_singles = [];
		foreach ($data['singles'] as $single) {
			$grouped_singles[$single['albums_id']][] = $single;
		}
		$data['grouped_singles'] = $grouped_singles;

		// Fetch album data
		$album_count = 1;
		foreach ($grouped_singles as $album_id => $singles_in_album) {
			if (!empty($album_id)) {
				$cond_array = ['status' => 1, 'id' => $album_id];
				$data['albums'][$album_id] = $this->autoload_model->reverse_array(
					$this->autoload_model->get_items_lang(
						@$GLOBALS['current_lang']['id'],
						'albums',
						$cond_array,
						false,
						[['field' => 'sort_order', 'type' => 'ASC']]
					)
				);
			}
			$album_count++;
		}

		// Pass all required data to the view
		$data['album_count'] = $album_count;


		$this->templates->template_view($data, 'pages/singles_view');
	}

	public function singles_item($id = false, $alias_url = false)
	{

		$data['item_page'] = $this->autoload_model->get_item_lang('menus_items', @$id, @$GLOBALS['current_lang']['id']);
		if (!$data['item_page'] or @$data['item_page']['status'] != 1) {
			show_404();
		}


		$data['single'] = $this->autoload_model->get_item_alias_lang('singles', $alias_url, @$GLOBALS['current_lang']['id']);
		if (!$data['single'] or @$data['single']['status'] != 1) {
			show_404();
		}
		$data['admin_area'] 	= 'singles';
		$data['admin_area_item'] = $data['single'];

		if (count($GLOBALS['langs']) > 1) {
			$data['langs_menu'] = array();
			foreach ($GLOBALS['langs'] as $l) {
				$item_page	= $this->autoload_model->get_item_lang('menus_items', @$id, @$l['id']);
				if ($item_page) {
					$data['langs_menu'][@$l['id']] = $item_page['alias'];
					$single		= $this->autoload_model->get_item_lang('singles', @$data['single']['id'], @$l['id']);
					if ($single) {
						$data['langs_menu'][@$l['id']] = $item_page['alias'] . '/' . $single['alias'];
					}
				}
			}
		}

		$data['score']['images'] = $this->autoload_model->get_items('singles_images', array('status' => 1, 'item_id' => $data['single']['id']), false, array(array('field' => 'sort_order', 'type' => 'ASC')));


		$data['single']['performers_ids'] = json_decode($data['single']['performers_ids'], true);


		$persons_ids = array(0 => 0);
		if (correct_array($data['single']['performers_ids'])) {
			foreach ($data['single']['performers_ids'] as $itm) {
				$persons_ids[$itm] = $itm;
			}
			$cond_array			= array('status' => 1, 'id' => $persons_ids);
			$data['persons']	= $this->autoload_model->reverse_array($this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'persons', $cond_array, false, array(array('field' => 'sort_order', 'type' => 'ASC'))));
			if (!empty(@$data['persons'])) {
				$persons_item_page = $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'menus_items', array('status' => 1, 'controllers_id' => 11));
				if ($persons_item_page) {
					$data['persons_page_alias'] = @$persons_item_page[0]['alias'];
				}
			}
		}


		$data['single']['services'] 	= $this->site_model->albums_services(@$data['single']['services']);
		$data['single']['accordions'] = array();




		if (!empty($data['single']['quotes'])) {
			$data['single']['quotes']	= preg_replace('/\<hr(\s+|)(\/|)(\s+|)\>/', '<hr>', $data['single']['quotes']);
			$data['single']['quotes']	= explode("<hr>", $data['single']['quotes']);
		}

		$cond_array					= array('status' => 1, 'id < ' => $data['single']['id']);
		$data['singles']				= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'singles', $cond_array, false, array(array('field' => 'id', 'type' => 'DESC')), 6);
		if ($data['singles'] and count($data['singles']) < 6) {
			$cond_array				= array('status' => 1, 'id > ' => @$data['single']['id']);
			$data['singles_more']	= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'singles', $cond_array, false, array(array('field' => 'id', 'type' => 'DESC')), 6 - count($data['singles']));
			if ($data['singles_more'] and count($data['singles_more']) > 0) {
				$data['singles'] 	= array_merge(array_reverse($data['singles_more']), $data['singles']);
			}
		} else if (!$data['singles'] or count($data['singles']) == 0) {
			$cond_array				= array('status' => 1, 'id > ' => @$data['single']['id']);
			$data['singles_more']	= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'singles', $cond_array, false, array(array('field' => 'id', 'type' => 'DESC')), 6);
			if ($data['singles_more'] and count($data['singles_more']) > 0) {
				$data['singles'] 	= array_reverse($data['singles_more']);
			}
		}

		$data['seo'] = $this->autoload_model->seo($data['single']);
		$data['page_item']	= $data['single'];



		$data['inc_quote_text'] = array(); // Initialize the array
		$data['quote_auth'] = array(); // Initialize the array
		$data['quote_count'] =
			is_array($data['single']['quotes']) ? count($data['single']['quotes']) : 0;



		if (is_array($data['single']['quotes'])) {
			// Loop through the quotes
			foreach ($data['single']['quotes'] as $index => $quote) {
				// Add each $quote to the $inc_quote_text array
				$data['inc_quote_text'][] = $quote;

				// Create a new DOMDocument instance
				$dom = new DOMDocument;
				libxml_use_internal_errors(true); // Suppress warnings for malformed HTML
				$dom->loadHTML($quote);
				libxml_clear_errors();

				// Get all <em> elements
				$emTags = $dom->getElementsByTagName('em');

				// If no <em> tag is found, add an empty string to $quote_auth
				if ($emTags->length === 0) {
					$data['quote_auth'][] = ''; // No <em> tag, add empty string
				} else {
					// Extract the text within the <em> tags
					foreach ($emTags as $tag) {
						$data['quote_auth'][] = $tag->nodeValue;
					}
				}
			}
		}

		$this->templates->template_view($data, 'pages/single_view');
	}

	public function press_files($id = false)
	{
		$data['item_page'] = $this->autoload_model->get_item_lang('menus_items', @$id, @$GLOBALS['current_lang']['id']);
		if (!$data['item_page'] or @$data['item_page']['status'] != 1) {
			show_404();
		}
		$data['admin_area'] 	= 'press_files';

		$data['item_page']['content'] 	= json_decode($data['item_page']['content'], true);
		$data['item_page']['images'] 	= $this->autoload_model->get_items('menus_items_images', array('status' => 1, 'item_id' => $data['item_page']['id']), false, array(array('field' => 'sort_order', 'type' => 'ASC')));

		if (count($GLOBALS['langs']) > 1) {
			$data['langs_menu'] = array();
			foreach ($GLOBALS['langs'] as $l) {
				$item_page = $this->autoload_model->get_item_lang('menus_items', @$id, @$l['id']);
				if ($item_page) {
					$data['langs_menu'][@$l['id']] = $item_page['alias'];
				}
			}
		}

		$this->load->library('pagination');
		$cond_array				=	array('status' => 1);

		$config['use_page_numbers'] 		=	true;
		$config['page_query_string']		=	true;
		$config['query_string_segment'] 	=	'page';
		$config['per_page']					=	((is_numeric(@$data['item_page']['per_page']) and intval(@$data['item_page']['per_page']) > 0) ? intval($data['item_page']['per_page']) : ((@$GLOBALS['per_page']) ? @$GLOBALS['per_page'] : 12));
		$limit								=	(intval(@$_GET[$config['query_string_segment']]) - 1) * $config['per_page'];
		$data['counter']					=	intval(@$_GET[$config['query_string_segment']]);
		$total								=	$this->autoload_model->get_items_total_lang(@$GLOBALS['current_lang']['id'], 'press_files', $cond_array);

		$suffix								=	$_SERVER['QUERY_STRING'];
		$suffix								=	preg_replace('/(\&|)' . $config['query_string_segment'] . '\=(\d+|)/', '', $suffix);
		$suffix								=	preg_replace('/^\&/', '', $suffix);
		$config['suffix']					=	((!empty($suffix)) ? '?' . $suffix : '');
		$config['suffix'] 					=	preg_replace('/^\?/', '&', $config['suffix']);
		$config['base_url']					=	'/' . @$GLOBALS['current_lang']['alias_url'] . $data['item_page']['alias'];
		$config['first_url']				=	$config['base_url'];
		$config['total_rows']				=	$total;
		$this->pagination->initialize($config);

		if (intval(@$_GET[$config['query_string_segment']]) > 1) {
			if (intval(@$_GET[$config['query_string_segment']]) > 2) {
				$data['meta_prev_page']		=	$config['base_url'] . '?' . $config['query_string_segment'] . '=' . (intval(@$_GET[$config['query_string_segment']]) - 1);
			} else {
				$data['meta_prev_page']		=	$config['base_url'];
			}
		}

		$sort_array = array(array('field' => 'pinned', 'type' => 'DESC'), array('field' => 'id', 'type' => 'DESC'));

		$data['press_files']					= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'press_files', $cond_array, false, $sort_array, $config['per_page'], $limit);

		$data['seo'] = $this->autoload_model->seo($data['item_page']);

		$this->templates->template_view($data, 'pages/press_files_view');
	}

	public function person($id = false, $alias_url = false)
	{
		$data['item_page'] = $this->autoload_model->get_item_lang('menus_items', @$id, @$GLOBALS['current_lang']['id']);
		if (!$data['item_page'] or @$data['item_page']['status'] != 1) {
			show_404();
		}
		$data['admin_area'] 	= 'persons';

		$data['person'] = $this->autoload_model->get_item_alias_lang('persons', $alias_url, @$GLOBALS['current_lang']['id']);
		if (!$data['person'] or @$data['person']['status'] != 1 or !empty($data['person']['link'])) {
			show_404();
		} // or @$data['person']['type']!=1

		$data['admin_area_item'] = $data['person'];

		if (count($GLOBALS['langs']) > 1) {
			$data['langs_menu'] = array();
			foreach ($GLOBALS['langs'] as $l) {
				$item_page = $this->autoload_model->get_item_lang('menus_items', @$id, @$l['id']);
				if ($item_page) {
					$person		= $this->autoload_model->get_item_lang('persons', @$data['person']['id'], @$l['id']);
					if ($person) {
						$data['langs_menu'][@$l['id']] = $item_page['alias'] . '/' . $person['alias'];
					}
				}
			}
		}

		$data['person']['socials'] 	= $this->site_model->persons_socials(@$data['person']['socials']);

		$data['total_events'] 	= 0;
		$item_page_events		= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'menus_items', array('status' => 1, 'controllers_id' => 4));
		if ($item_page_events) {
			$data['item_page_events'] = $item_page_events[0];

			$this->load->library('pagination');
			$cond_array							=	array('status' => 1);
			$join_array							=	array();

			$join_array[] = array(
				'table'		=>	'events2persons as e2p',
				'condition'	=>	't.id = e2p.events_id AND e2p.persons_id = ' . intval(@$data['person']['id']),
				'type'		=>	'inner'
			);
			$join_array[] = array(
				'table'		=>	'events_locations as el',
				'condition'	=>	't.locations_id = el.id AND el.status = 1',
				'type'		=>	'left'
			);

			$join_array[] = array(
				'table'		=>	'countries as c',
				'condition'	=>	'((c.id = t.countries_id AND t.countries_id > 0) OR (c.id = el.countries_id AND t.countries_id IS NULL)) AND c.status = 1',
				'type'		=>	'left'
			);
			$join_array[] = array(
				'table'		=>	'countries_texts as ct',
				'condition'	=>	'ct.id = c.id AND ct.langs_id = ' . @$GLOBALS['current_lang']['id'],
				'type'		=>	'left'
			);

			$config['use_page_numbers'] 		=	true;
			$config['page_query_string']		=	true;
			$config['query_string_segment'] 	=	'page';
			$config['per_page']					=	((is_numeric(@$data['item_page']['per_page']) and intval(@$data['item_page']['per_page']) > 0) ? intval($data['item_page']['per_page']) : ((@$GLOBALS['per_page']) ? @$GLOBALS['per_page'] : 12));
			$limit								=	(intval(@$_GET[$config['query_string_segment']]) - 1) * $config['per_page'];
			$data['counter']					=	intval(@$_GET[$config['query_string_segment']]);
			$this->db->select('COUNT(t.id) as total');
			$this->db->group_by('t.id');
			$total								=	$this->autoload_model->get_items_total_lang(@$GLOBALS['current_lang']['id'], 'events', $cond_array, $join_array);

			if ($total > 0) {
				$suffix								=	$_SERVER['QUERY_STRING'];
				$suffix								=	preg_replace('/(\&|)' . $config['query_string_segment'] . '\=(\d+|)/', '', $suffix);
				$suffix								=	preg_replace('/^\&/', '', $suffix);
				$config['suffix']					=	((!empty($suffix)) ? '?' . $suffix : '');
				$config['suffix'] 					=	preg_replace('/^\?/', '&', $config['suffix']);
				$config['suffix'] 					=	'#events';
				$config['base_url']					=	'/' . @$GLOBALS['current_lang']['alias_url'] . $data['item_page']['alias'] . '/' . $alias_url;
				$config['first_url']				=	$config['base_url'];
				$config['total_rows']				=	$total;
				$data['total_events']				=	$total;
				$this->pagination->initialize($config);

				if (intval(@$_GET[$config['query_string_segment']]) > 1) {
					if (intval(@$_GET[$config['query_string_segment']]) > 2) {
						$data['meta_prev_page']		=	$config['base_url'] . '?' . $config['query_string_segment'] . '=' . (intval(@$_GET[$config['query_string_segment']]) - 1);
					} else {
						$data['meta_prev_page']		=	$config['base_url'];
					}
				}

				$this->db->group_by('t.id');
				$this->db->select('t.*, tt.*, el.city as location_city, ct.name as country, IF (t.date > 0 AND t.date > ' . (time() - 86400) . ', 1, IF (t.date > 0, 0, -1)) as period_type, IF (t.date > ' . (time() - 86400) . ', t.date, ' . time() * 2 . '/t.date) as period_date');

				$this->db->order_by('period_type', 'DESC');
				$this->db->order_by('period_date', 'ASC');

				$data['events']					= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'events', $cond_array, $join_array, array(), $config['per_page'], $limit);

				if (correct_array($data['events'])) {
					$persons_ids = array(0 => 0);
					foreach ($data['events'] as $event) {
						$event['content'] = json_decode($event['content'], true);
						if (correct_array($event['content'])) {
							foreach ($event['content'] as $block) {
								if (correct_array(@$block['persons'])) {
									foreach ($block['persons'] as $person) {
										$persons_ids[$person] = $person;
									}
								}
							}
						}
					}

					$cond_array	= array('status' => 1, 'id' => $persons_ids);
					$persons	= $this->autoload_model->reverse_array($this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'persons', $cond_array, false, array(array('field' => 'sort_order', 'type' => 'ASC'))));

					foreach ($data['events'] as $i => $event) {
						$persons_time = array();
						$event['content'] = json_decode($event['content'], true);
						if (correct_array($event['content'])) {
							foreach ($event['content'] as $block) {
								if (correct_array(@$block['persons'])) {
									foreach ($block['persons'] as $person) {
										if (@$persons[$person]) {
											$persons_time[$person] = $persons[$person]['name'];
										}
									}
								}
							}
						}
						$data['events'][$i]['persons'] = implode(', ', $persons_time);
					}
				}
			}
		}

		$data['seo'] = $this->autoload_model->seo($data['person']);
		$data['page_item'] = $data['person'];

		$this->templates->template_view($data, 'pages/person_view');
	}
}
