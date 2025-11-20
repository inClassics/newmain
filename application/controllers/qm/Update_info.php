<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Update_info extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('admin_model');
	}

	public function index() {}

	public function switch_item()
	{
		$return['status'] = 0;
		$this->privileges = $this->admin_model->privileges($GLOBALS['current_admin'], @$_POST['table']);
		if (@$this->privileges['edit'] and $this->db->table_exists(@$_POST['table'])) {
			$do = true;
			if (@$_POST['status'] != 1 and @$_POST['status'] != 0) {
				$_POST['status'] = 1;
			}

			if (!empty($_POST['field'])) {
				$array[$_POST['field']] = $_POST['status'];
			} else {
				$array['status'] = $_POST['status'];
			}

			$this->db->where('id', intval(@$_POST['id']))->update($_POST['table'], $array);
			$return['status'] 	= 1;
		}
		echo json_encode($return);
	}

	public function switch_info()
	{
		$return['status'] = 0;
		$this->privileges = $this->admin_model->privileges($GLOBALS['current_admin'], @$_POST['table']);
		if (@$this->privileges['edit'] and $this->db->table_exists(@$_POST['table']) and !empty($_POST['field'])) {
			$do = true;
			$array[$_POST['field']] = null;
			if (!empty($_POST['value'])) {
				$array[$_POST['field']] = $_POST['value'];
			}

			$this->db->where('id', intval(@$_POST['id']))->update($_POST['table'], $array);
			$return['status'] 	= 1;
		}
		echo json_encode($return);
	}

	public function sort_order()
	{
		$return['status'] = 0;
		$this->privileges = $this->admin_model->privileges($GLOBALS['current_admin'], @$_POST['table']);
		if (@$this->privileges['edit'] and $this->db->field_exists('sort_order', @$_POST['table'])) {
			$n = 1;
			if (isset($_POST['counter']) and is_numeric($_POST['counter'])) {
				$n = $n + $_POST['counter'];
			}
			if (@$_POST['sort_type'] == 'DESC') {
				$_POST['array'] = array_reverse($_POST['array']);
			}
			foreach ($_POST['array'] as $id) {
				$array['sort_order'] = $n;
				$this->db->where('id', $id)->update($_POST['table'], $array);
				$n++;
			}

			$return['status'] = 1;
		}
		echo json_encode($return);
	}

	public function search_select2()
	{
		$return['table']		= @$_POST['table'];
		$return['status']		= 0;
		$return['total_count'] 	= 0;
		$return['results'] 		= array();

		$_POST['query']			= trim(@$_POST['query']);
		$_POST['ids']			= array(0 => 0);

		if (!empty($_POST['info'])) {
			parse_str(urldecode($_POST['info']), $_POST['info']);
		}

		if (isset($_POST['table']) and (!empty($_POST['query']) or (@$_POST['empty']))) {
			if (is_array(@$_POST['info'][$_POST['table']]) and count(@$_POST['info'][$_POST['table']]) > 0) {
				foreach ($_POST['info'][$_POST['table']] as $item) {
					$_POST['ids'][$item] = $item;
				}
			} else {
				$return['err']	= 0;
			}

			if ($this->db->table_exists(@$_POST['table'])) {
				preg_match_all('/\!(\d+)/', @$_POST['query'], $ids);
				if (!empty($ids[1][0])) {
					$search_line = "AND t.id = '" . $ids[1][0] . "' ";
				} else if (!empty($_POST['query'])) {
					if (@$_POST['table'] == 'compositions') {
						$search_line = " AND (tt.name LIKE '%" . $this->db->escape_str($_POST['query']) . "%' OR cct.name LIKE '%" . $this->db->escape_str($_POST['query']) . "%') ";
					} else {
						$search_line = " AND tt.name LIKE '%" . $this->db->escape_str($_POST['query']) . "%'";
					}
				} else {
					$search_line = "";
				}

				if (@$_POST['table'] == 'compositions') {

					// before your queries:
					$default_lang = (int) @$GLOBALS['default_lang']['id'];
					$q = isset($_POST['query']) ? $this->db->escape_str($_POST['query']) : '';

					$search_line = "";   // for non-compositions
					$whereLike   = "";   // for compositions only

					if (!empty($ids[1][0])) {
						$search_line = " AND t.id = '" . $ids[1][0] . "' ";
					} else if ($q !== '') {
						if (@$_POST['table'] == 'compositions') {
							// DO NOT put this in JOIN ... ON
							$whereLike = " AND (tt.name LIKE '%{$q}%' OR cct.name LIKE '%{$q}%') ";
						} else {
							$search_line = " AND tt.name LIKE '%{$q}%' ";
						}
					}


					$sql = "
        SELECT
            t.id,
            ttl.name,
            cct.name AS composer
        FROM compositions AS t
        JOIN compositions_texts AS tt
              ON t.id = tt.id
        LEFT JOIN compositions_composers AS cc
               ON cc.id = t.composers_id
        LEFT JOIN compositions_composers_texts AS cct
               ON cct.id = cc.id
              AND cct.langs_id = {$default_lang}
        JOIN compositions_texts AS ttl
              ON t.id = ttl.id
             AND ttl.langs_id = {$default_lang}
        WHERE t.id NOT IN (" . implode(',', $_POST['ids']) . ")
              {$whereLike}
        GROUP BY t.id
        ORDER BY CHAR_LENGTH(tt.name) ASC, tt.name ASC
        LIMIT 20
    ";
					$results = $this->db->query($sql)->result_array();

					$return['status']  = 1;
					$return['results'] = [];
					foreach ($results as $r) {
						$label = $r['name'];
						if (!empty($r['composer'])) $label .= ' (' . $r['composer'] . ')';
						$return['results'][] = ['id' => $r['id'], 'text' => $label];
					}

					// send JSON and STOP so the generic query below doesn’t run
					ob_clean();
					header('Content-Type: application/json');
					echo json_encode($return);
					return;   // <-- IMPORTANT
				}
				if (@$_POST['table'] == 'events') {
					$results = $this->db->query("
						SELECT 
							t.id, 
							t.city, 
							t.inc_date_start, 
							t.inc_time_start, 
							t.inc_date_end, 
							t.inc_time_end, 
							ttl.*
						FROM " . $_POST['table'] . " as t
						JOIN " . $_POST['table'] . "_texts as tt ON t.id = tt.id
							" . $search_line . "
						JOIN " . $_POST['table'] . "_texts as ttl ON t.id = ttl.id AND ttl.langs_id = " . intval(@$GLOBALS['default_lang']['id']) . "
						WHERE t.id NOT IN (" . implode(',', $_POST['ids']) . ")
						GROUP BY t.id
						ORDER BY CHAR_LENGTH(tt.name) ASC, tt.name ASC
						LIMIT 20
					")->result_array();
				} else if ($this->db->table_exists(@$_POST['table'] . '_texts')) {
					$results = $this->db->query("
						SELECT t.id, ttl.* FROM " . $_POST['table'] . " as t
						JOIN " . $_POST['table'] . "_texts as tt ON t.id = tt.id
							" . $search_line . "
						JOIN " . $_POST['table'] . "_texts as ttl ON t.id = ttl.id AND ttl.langs_id = " . intval(@$GLOBALS['default_lang']['id']) . "
						WHERE t.id NOT IN (" . implode(',', $_POST['ids']) . ")
						GROUP BY t.id
						ORDER BY CHAR_LENGTH(tt.name) ASC, tt.name ASC
						LIMIT 20
					")->result_array();
				} else {
					$results = $this->db->query("
						SELECT t.id, tt.* FROM " . $_POST['table'] . " as t
						JOIN " . $_POST['table'] . " as tt ON t.id = tt.id
							" . $search_line . "
						WHERE t.id NOT IN (" . implode(',', $_POST['ids']) . ")
						GROUP BY t.id
						ORDER BY CHAR_LENGTH(tt.name) ASC, tt.name ASC
						LIMIT 20
					")->result_array();
				}

				if (count($results) > 0 and is_array($results)) {
					$return['status']	= 1;
					$return['html']		= '';
					foreach ($results as $r) {
						$return['html'] .= '<div class="ajax_search_item" data-id="' . $r['id'] . '"><a data-id="' . $r['id'] . '">#' . @$r['id'] . ' ' . $r['name'] . '</a></div>';

						$full_name = @$r['first_name'] . ' ' . @$r['last_name'];
						$full_name = trim($full_name);
						if (@$_POST['table'] == 'compositions') {
							$full_name = trim(@$r['composer']);
						}

						if (@$_POST['table'] == 'events') {
							$event_date = '';
							if (!empty($r['inc_date_start'])) {

								$event_date = format_single_date($r['inc_date_start']);
								if (!empty($r['inc_time_start'])) {
									$event_date .= ' ' . format_single_time($r['inc_time_start']);
								}
							}
							$city = !empty($r['city']) ? $r['city'] : '';
							$return['results'][] = array(
								'id'    => $r['id'],
								'name'  => $r['name'],
								'date'  => $event_date,
								'city'  => !empty($r['city']) ? $r['city'] : '',
								'text'  => trim($r['name'] . ($event_date ? ' | ' . $event_date : '') . ($r['city'] ? ' | ' . $r['city'] : ''))
							);
						} else {
							$return['results'][] = array(
								'id'		=>	$r['id'],
								'text'		=>	$r['name'] . ((!empty($full_name)) ? ' (' . $full_name . ')' : '')
							);
						}
					}
				} else {
					$return['error'] = @$this->lang->line('adm_empty_results');
				}
			} else {
				$return['error'] = @$this->lang->line('adm_search_type_is_wrong');
			}
		} else {
			$return['error'] = @$this->lang->line('adm_empty_search_type_or_query');
		}

		if (@$_GET['text']) {
			echo '<pre>';
			print_r($_POST['info']);
			print_r($return);
			echo '</pre>';
		} else {
			ob_clean(); // Clear any unwanted output
			header('Content-Type: application/json');
			echo json_encode($return);
			// exit;
			// echo json_encode($return);
		}
	}
}
