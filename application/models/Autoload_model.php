<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Autoload_model extends CI_Model
{

	function __construct()
	{
		parent::__construct();
	}

	/*************** Simple queries ***************/

	function sort_order($table = false)
	{
		if ($table) {
			$this->db->select('MAX(sort_order) as sort_order');
			$query = $this->db->get($table)->row_array();
			if (isset($query['sort_order'])) {
				return $query['sort_order'] + 1;
			} else {
				return 1;
			}
		} else {
			return 1;
		}
	}

	function table2table($table = false, $field1 = false, $field2 = false, $field1_id = false, $new_array = false)
	{
		$old_array_time = $this->db->where($field1, $field1_id)->get($table)->result_array();
		$old_array		= array();
		foreach ($old_array_time as $item) {
			$old_array[$item[$field2]] = $item['id'];
		}
		if (is_array($new_array) and count($new_array) > 0) {
			foreach ($new_array as $i => $v) {
				if (!isset($old_array[$i])) {
					$insert_array 	= array(
						$field1	=>	$field1_id,
						$field2	=>	$i
					);
					$insert = $this->db->insert($table, $insert_array);
				} else {
					unset($old_array[$i]);
				}
			}
		}
		if (count($old_array) > 0) {
			$this->db->where($field1, $field1_id)->where_in('id', $old_array)->delete($table);
		}
		return true;
	}

	function table2tablesortorder($table = false, $field1 = false, $field2 = false, $field1_id = false, $new_array = false)
	{
		$old_array_time = $this->db->where($field1, $field1_id)->get($table)->result_array();
		$old_array		= array();
		foreach ($old_array_time as $item) {
			$old_array[$item[$field2]] = $item;
		}

		$counter = 0;
		if (correct_array($new_array)) {
			foreach ($new_array as $i => $v) {
				$counter++;
				if (!isset($old_array[$i])) {
					$insert_array 	= array(
						$field1		=>	$field1_id,
						$field2		=>	$i,
						'sort_order' =>	$counter
					);
					$insert = $this->db->insert($table, $insert_array);
				} else {
					if (@$old_array[$i]['sort_order'] != $counter) {
						$update_array 	= array(
							'sort_order' =>	$counter
						);
						$update = $this->db->where('id', $old_array[$i]['id'])->update($table, $update_array);
					}
					unset($old_array[$i]);
				}
			}
		}

		if (count($old_array) > 0) {
			$ids_delete = array(0 => 0);
			foreach ($old_array as $i => $v) {
				$ids_delete[$v['id']] = $v['id'];
			}
			$this->db->where($field1, $field1_id)->where_in('id', $ids_delete)->delete($table);
		}

		return true;
	}

	function escapeString($val = '')
	{
		return $this->db->escape_str($val);
	}

	function children_ids($table = false, $id = false)
	{
		$return = array();
		$return[] = $id;
		if ($table and $id) {
			$level = array($id);
			$i = 0;
			while (count($level) > 0 and $i < 5) {
				$time_lvl = array();
				foreach ($level as $lvl) {
					$this->db->where('status', 1);
					$this->db->where('parent_id', $lvl);
					$this->db->select('id, parent_id');
					$array = $this->db->get($table)->result_array();
					foreach ($array as $item) {
						$time_lvl[] = $item['id'];
						$return[] = $item['id'];
					}
				}
				$level = $time_lvl;
				$i++;
			}
		}
		$return = array_unique($return);
		return $return;
	}

	function parents_ids($table = false, $id = false)
	{
		$return = array();
		if ($table and $id) {
			$this->db->where('status', 1);
			$this->db->where('id', $id);
			$this->db->select('id, parent_id');
			$array = $this->db->get($table)->row_array();
			if ($array) {
				$current_id = $array['parent_id'];
				$return[] 	= $array['id'];
				$i = 0;
				while ($i < 5) {
					$this->db->where('status', 1);
					$this->db->where('id', $current_id);
					$this->db->select('id, parent_id');
					$array = $this->db->get($table)->row_array();
					if ($array) {
						$current_id = $array['parent_id'];
						$return[] = $array['id'];
					}
					$i++;
				}
			}
		}
		$return = array_reverse($return);
		return $return;
	}

	/*************** Simple Item queries ***************/

	function get_item($table = false, $id = false, $status = -1)
	{
		if ($table and $id !== false) {
			if ($status == 0 or $status == 1) {
				$this->db->where('status', $status);
			}
			$this->db->where('id', $id);
			$query = $this->db->get($table)->result_array();
			if (correct_array($query) and count($query) == 1) {
				return @$query[0];
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	function get_item_alias($table = false, $alias = false, $status = -1)
	{
		if ($table and $alias) {
			if ($status == 0 or $status == 1) {
				$this->db->where('status', $status);
			}
			$this->db->where('alias', $alias);
			$query = $this->db->get($table)->result_array();
			if (correct_array($query) and count($query) == 1) {
				return @$query[0];
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	function get_items_conditions($table = false, $cond_array = false, $join_array = false)
	{
		if (!empty($table)) {
			if (correct_array($cond_array)) {
				foreach ($cond_array as $field => $ca) {
					if (preg_match_all('/.*?\..*?/', $field, $q_m)) {
						$table_name_add = '';
					} else {
						$table_name_add = $table . '.';
					}
					if (empty($field)) {
						$this->db->where($ca);
					} else if (is_array($ca)) {
						if (count($ca) > 0) {
							$this->db->where_in($table_name_add . $field, $ca);
						}
					} else if (is_numeric($ca) and !(isset($GLOBALS['search_' . $field]) and $GLOBALS['search_' . $field] == 'string')) {
						$this->db->where($table_name_add . $field, $ca);
					} else if (is_string($ca)) {
						$this->db->like($table_name_add . $field, $ca);
					} else {
						$this->db->where($table_name_add . $field, $ca);
					}
				}
			}
			if (correct_array($join_array)) {
				foreach ($join_array as $join) {
					$join_types = array('left', 'right', 'outer', 'inner', 'left outer', 'right outer');
					if (!in_array(@$join['type'], $join_types)) {
						$join['type'] = 'left';
					}
					$this->db->join($join['table'], @$join['condition'], @$join['type']);
				}
			}
		}
	}

	function get_items_sort_order($table = false, $sort_array = false)
	{
		if (!empty($table)) {
			if (correct_array($sort_array)) {
				foreach ($sort_array as $sort) {
					if (!empty($sort['field'])) {
						if (preg_match_all('/.*?\..*?/', $sort['field'], $q_m) or @$sort['no_table']) {
							$table_name_add = '';
						} else {
							$table_name_add = $table . '.';
						}
						if (@$sort['type'] != 'ASC' and @$sort['type'] != 'DESC' and $sort['type'] != 'RANDOM') {
							$sort['type'] = 'ASC';
						}
						$this->db->order_by($table_name_add . $sort['field'], $sort['type']);
					}
				}
			}
		}
	}

	function get_items_total($table = false, $cond_array = false, $join_array = false)
	{
		if ($table) {
			$this->get_items_conditions($table, $cond_array, $join_array);
			$this->db->from($table);
			return $this->db->count_all_results();
		} else {
			return 0;
		}
	}

	function get_items($table = false, $cond_array = false, $join_array = false, $sort_array = false, $limit = false, $from = false, $select = false)
	{
		if ($table) {
			$this->get_items_conditions($table, $cond_array, $join_array);
			$this->get_items_sort_order($table, $sort_array);

			if (is_numeric($limit) and is_numeric($from) and $limit > 0 and $from >= 0) {
				$this->db->limit($limit, $from);
			} else if (is_numeric($limit) and $limit > 0) {
				$this->db->limit($limit);
			}

			if (!empty($select)) {
				$this->db->select($select);
			}

			$this->db->from($table);
			$query = $this->db->get();
			if ($query) {
				return $query->result_array();
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	function get_sums($table = false, $cond_array = false, $join_array = false, $fields = false)
	{
		if ($table) {
			$this->get_items_conditions($table, $cond_array, $join_array);

			$select = 'COUNT(1) as total';
			if (correct_array($fields)) {
				foreach ($fields as $field) {
					$select .= ', SUM(' . $table . '.' . $field . ') as ' . $field . '';
				}
			}
			$this->db->select($select);
			$this->db->from($table);
			$return = $this->db->get()->row_array();
			return $return;
		} else {
			return false;
		}
	}

	public function get_limits($table = false, $cond_array = false, $fields = false)
	{
		if ($table) {
			$this->get_items_conditions($table, $cond_array, $join_array);

			$select = 'COUNT(1) as total';
			if (is_array($fields)) {
				foreach ($fields as $t => $field) {
					$type = 'MIN';
					$type_prefix = 'min';
					if ($t == 'MAX') {
						$type = 'MAX';
						$type_prefix = 'max';
					}
					$select .= ', ' . $type . '(' . $table . '.' . $field . ') as ' . $field . '_' . $type_prefix . '';
				}
			}
			$query 	= $this->db->select($select);
			$this->db->from($table);
			$return = $this->db->get()->row_array();
			return $return;
		} else {
			return false;
		}
	}

	function delete_item($table = false, $id = false, $field = 'id')
	{
		if ($table and $id) {
			$this->db->where($field, $id);
			$query = $this->db->delete($table);
			if ($query) {
				return true;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	/*************** Langs item queries ***************/

	function get_item_langs($table = false, $id = false)
	{
		if ($table and $id) {
			$this->db->where('id', $id);
			$query = $this->db->get($table . '_texts')->result_array();
			if (correct_array($query)) {
				$return = array();
				foreach ($query as $i) {
					$return[$i['langs_id']] = $i;
				}
				return $return;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	function get_item_lang($table = false, $id = false, $lang_id = false)
	{
		if (!$lang_id) {
			$lang_id = $GLOBALS['current_lang']['id'];
		}
		if ($table and $id) {
			$this->db->where('t.id', $id);
			$this->db->where('tt.status_lang', 1);
			$this->db->join($table . '_texts as tt', 't.id=tt.id AND tt.langs_id = ' . $lang_id);
			$this->db->from($table . ' as t');
			$query = $this->db->get();
			if (count($query->result_array()) == 1 and $query) {
				$return = $query->row_array();
				return $return;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	function get_items_total_lang($lang_id = false, $table = false, $cond_array = false, $join_array = false, $cond_t_array = false)
	{
		if (!$lang_id) {
			$lang_id = @$GLOBALS['current_lang']['id'];
		}
		if ($table and $lang_id) {
			$this->db->where('tt.status_lang', 1);
			$this->get_items_conditions('t', $cond_array, $join_array);

			$this->db->join($table . '_texts as tt', 't.id=tt.id AND tt.langs_id = ' . $lang_id);
			$this->db->from($table . ' as t');
			return $this->db->count_all_results();
		} else {
			return 0;
		}
	}

	function get_items_lang($lang_id = false, $table = false, $cond_array = false, $join_array = false, $sort_array = false, $limit = false, $from = false, $select = false)
	{
		if (!$lang_id) {
			$lang_id = $GLOBALS['current_lang']['id'];
		}
		if ($table) {
			if (is_numeric($limit) and is_numeric($from) and $limit > 0 and $from >= 0) {
				$this->db->limit($limit, $from);
			} else if (is_numeric($limit) and $limit > 0) {
				$this->db->limit($limit);
			}

			$this->db->where('tt.status_lang', 1);
			$this->get_items_conditions('t', $cond_array, $join_array);
			$this->get_items_sort_order('t', $sort_array);

			$this->db->join($table . '_texts as tt', 't.id=tt.id AND tt.langs_id = ' . $lang_id);
			$this->db->from($table . ' as t');

			if (!empty($select)) {
				$this->db->select($select);
			}

			$query = $this->db->get();
			if ($query) {
				return $query->result_array();
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	function get_item_alias_lang($table = false, $alias = false, $lang_id = false)
	{
		if (!$lang_id) {
			$lang_id = $GLOBALS['current_lang']['id'];
		}
		if ($table and $alias) {
			$this->db->where('tt.alias', $alias);
			$this->db->where('tt.status_lang', 1);
			$this->db->where('t.status', 1);
			$this->db->join($table . '_texts as tt', 't.id=tt.id AND tt.langs_id = ' . intval($lang_id));
			$this->db->from($table . ' as t');
			$this->db->limit(1);
			$query = $this->db->get();
			if (count($query->result_array()) == 1 and $query) {
				$return = $query->row_array();
				return $return;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	function get_item_alias__lang($table = false, $alias = false, $lang_id = false, $lang_id_2 = false)
	{
		if (!$lang_id) {
			$lang_id = $GLOBALS['current_lang']['id'];
		}
		if ($table and $alias) {
			$this->db->where('tt.alias', $alias);
			$this->db->where('t.status', 1);
			$this->db->where('tt.status_lang', 1);
			$this->db->join($table . '_texts as tt', 't.id=tt.id AND tt.langs_id IN (' . intval($lang_id) . ',' . intval($lang_id_2) . ')');
			$this->db->order_by(' (CASE tt.langs_id WHEN ' . intval($lang_id) . ' THEN 1 WHEN ' . intval($lang_id_2) . ' THEN 2 END) ASC');
			$this->db->from($table . ' as t');
			$this->db->limit(1);
			$query = $this->db->get();
			if (count($query->result_array()) == 1 and $query) {
				$return = $query->row_array();
				return $return;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	function get_item__lang($table = false, $id = false, $lang_id = false, $lang_id_2 = false)
	{
		if (!$lang_id) {
			$lang_id = $GLOBALS['current_lang']['id'];
		}
		if ($table and $id) {
			$this->db->where('t.id', $id);
			$this->db->where('t.status', 1);
			$this->db->where('tt.status_lang', 1);
			$this->db->join($table . '_texts as tt', 't.id=tt.id AND tt.langs_id IN (' . intval($lang_id) . ',' . intval($lang_id_2) . ')');
			$this->db->order_by(' (CASE tt.langs_id WHEN ' . intval($lang_id) . ' THEN 1 WHEN ' . intval($lang_id_2) . ' THEN 2 END) ASC');
			$this->db->from($table . ' as t');
			$this->db->limit(1);
			$query = $this->db->get();
			if (count($query->result_array()) == 1 and $query) {
				$return = $query->row_array();
				return $return;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	function get_items_total__lang($lang_id = false, $lang_id_2 = false, $table = false, $cond_array = false, $join_array = false)
	{
		if (!$lang_id) {
			$lang_id = $GLOBALS['current_lang']['id'];
		}
		if ($table) {
			if (is_array($cond_array)) {
				foreach ($cond_array as $field => $ca) {
					if (is_array($ca)) {
						if (count($ca) > 0) {
							$this->db->where_in('t.' . $field, $ca);
						}
					} else if (is_numeric($ca) and !(isset($GLOBALS['search_' . $field]) and $GLOBALS['search_' . $field] == 'string')) {
						$this->db->where('t.' . $field, $ca);
					} else if (is_string($ca)) {
						$this->db->like('t.' . $field, $ca);
					} else {
						$this->db->where('t.' . $field, $ca);
					}
				}
			}
			if (is_array($join_array)) {
				foreach ($join_array as $join) {
					$join_types = array('left', 'right', 'outer', 'inner', 'left outer', 'right outer');
					if (!in_array(@$join['type'], $join_types)) {
						$join['type'] = 'left';
					}
					//@$join['condition'] = preg_replace('');
					$this->db->join($join['table'], $join['condition'], $join['type']);
				}
			}
			$this->db->where('tt.status_lang', 1);
			$this->db->join($table . '_texts as tt', 't.id=tt.id AND tt.langs_id IN (' . intval($lang_id) . ',' . intval($lang_id_2) . ')');
			$this->db->group_by('tt.id');
			$this->db->from($table . ' as t');
			$this->db->select('tt.id, COUNT(1) AS `numrows`');
			$return = $this->db->get();
			$return = $return->result_array();
			return count($return);
		} else {
			return 0;
		}
	}

	function get_items__lang($lang_id = false, $lang_id_2 = false, $table = false, $order = false, $order_type = 'DESC', $limit = false, $from = false, $cond_array = false, $cond_t_array = false)
	{
		if (!$lang_id) {
			$lang_id = $GLOBALS['current_lang']['id'];
		}
		if ($order_type != 'ASC' and $order_type != 'DESC' and $order_type != 'RANDOM') {
			$order_type = 'ASC';
		}
		if ($table) {
			if ($order and $order != '') {
				$this->db->order_by('t.' . $order, $order_type);
			}
			if (
				is_numeric($limit) and
				is_numeric($from) and
				$limit > 0 and
				$from >= 0
			) {
				$this->db->limit($limit, $from);
			} else if (is_numeric($limit) and $limit > 0) {
				$this->db->limit($limit);
			}
			if (is_array($cond_array)) {
				foreach ($cond_array as $field => $ca) {
					if (is_array($ca)) {
						if (count($ca) > 0) {
							$this->db->where_in('t.' . $field, $ca);
						}
					} else if (is_numeric($ca)) {
						$this->db->where('t.' . $field, $ca);
					} else if (is_string($ca)) {
						$this->db->like('t.' . $field, $ca);
					} else {
						$this->db->where('t.' . $field, $ca);
					}
				}
			}
			$this->db->where('tt.status_lang', 1);
			$this->db->join($table . '_texts as tt', 't.id=tt.id AND tt.langs_id IN (' . intval($lang_id) . ',' . intval($lang_id_2) . ')');
			$this->db->group_by('tt.id');
			if (is_array($cond_t_array)) {
				foreach ($cond_t_array as $field => $ca) {
					if (is_array($ca)) {
						if (count($ca) > 0) {
							$this->db->where_in('tt.' . $field, $ca);
						}
					} else if (is_numeric($ca)) {
						$this->db->where('tt.' . $field, $ca);
					} else if (is_string($ca)) {
						$this->db->like('tt.' . $field, $ca);
					} else {
						$this->db->where('tt.' . $field, $ca);
					}
				}
			}
			$this->db->from($table . ' as t');
			$query = $this->db->get();
			if ($query) {
				$items = $query->result_array();
				$cond_t_array['status_lang'] = 1;
				$items_main_lang = $this->reverse_array($this->get_items_lang($lang_id, $table, $order, $order_type, $limit, $from, $cond_array, $cond_t_array));
				if ($items_main_lang) {
					foreach ($items as $i_i => $i_v) {
						if (isset($items_main_lang[$i_v['id']])) {
							$items[$i_i] = $items_main_lang[$i_v['id']];
						}
					}
				}
				return $items;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	public function langs_texts($table = false, $fields = false, $id = false)
	{
		if ($table and $id and is_array($fields) and count($fields) > 0) {
			if ($this->db->field_exists('status_lang', $table . '_texts')) {
				$status_lang = true;
			} else {
				$status_lang = false;
			}
			foreach ($this->langs as $lang) {
				$array_check = array(
					'id'		=>	$id,
					'langs_id'	=>	$lang['id'],
				);
				$array = $array_check;
				if ($status_lang) {
					$array['status_lang'] = intval(@$_POST['item_langs'][$lang['id']]['status_lang']);
				}
				foreach ($fields as $name => $field) {
					if ($field['type'] == 'date') {
						$_POST['item_langs'][$lang['id']][$name] = strtotime(@$_POST['item_langs'][$i['id']][$name] . '');
					}
					if ($field['type'] == 'time') {
						$_POST['item_langs'][$lang['id']][$name] = $this->autoload_model->time_to_float(@$_POST['item_langs'][$i['id']][$name] . '');
					}
					$array[$name] = @$_POST['item_langs'][$lang['id']][$name];
					if ($field['type'] == 'img' and empty($_POST['item_langs'][$lang['id']][$name])) {
						unset($array[$name]);
					}
				}
				if ($this->get_items_total($table . '_texts', $array_check) == 0) {
					$this->db->insert($table . '_texts', $array);
				} else {
					$this->db->where('id', $id);
					$this->db->where('langs_id', $lang['id']);
					$this->db->update($table . '_texts', $array);
				}
			}
		}
	}

	/*************** System info queries ***************/

	function get_settings($lang = false)
	{
		$query 	= $this->get_items('site_settings', array('status' => 1));
		$result = array();
		if ($query) {
			foreach ($query as $i) {
				if (@$i['type'] == 1) {
					$result[$i['alias']] = @$i['html'];
				} else if (@$i['type'] == 2) {
					$result[$i['alias']] = @$i['image'];
				} else if (@$i['type'] == 3) {
					$result[$i['alias']] = @$i['file'];
				} else if (@$i['type'] == 4) {
					$images_time		 = json_decode(@$i['images'], true);
					if (correct_array($images_time)) {
						$result[$i['alias']] = array_values($images_time);
					}
				} else {
					$result[$i['alias']] = @$i['text'];
				}
			}
		}
		return $result;
	}

	function get_options($lang = false)
	{
		$result = array();
		if (!$lang) {
			$lang = @$GLOBALS['current_lang']['id'];
		}
		if ($lang) {
			$query 	= $this->get_items_lang($lang, 'site_options', array('status' => 1));
			foreach ($query as $i) {
				if (!empty($i['value_html'])) {
					$result[$i['alias']] = @$i['value_html'];
				} else {
					$result[$i['alias']] = @$i['value'];
				}
			}
			return $result;
		}
	}

	function get_design_options($lang = false)
	{
		$query 	= $this->get_items('site_options_design', array('status' => 1));
		$result = array();

		if ($query) {
			foreach ($query as $i) {
				$alias = @$i['alias'];

				// Initialize alias container
				if (!isset($result[$alias])) {
					$result[$alias] = [];
				}

				// Store the main value depending on type
				switch (@$i['type']) {
					case 1:
						$result[$alias]['html'] = @$i['html'];
						break;
					case 2:
						$result[$alias]['image'] = @$i['image'];
						break;
					case 3:
						$result[$alias]['file'] = @$i['file'];
						break;
					case 4:
						$images = json_decode(@$i['images'], true);
						if (correct_array($images)) {
							$result[$alias]['images'] = array_values($images);
						}
						break;
					default:
						$result[$alias]['text'] = @$i['text'];
						break;
				}

				// Decode and assign custom_checkboxes
				if (!empty($i['custom_checkboxes'])) {
					$checkboxes = json_decode($i['custom_checkboxes'], true);
					if (is_array($checkboxes)) {
						$result[$alias] = array_merge($result[$alias], $checkboxes);
					}
				}
			}
		}

		return $result;
	}
	function get_translations($lang = false)
	{
		$result = array();
		if (!$lang) {
			$lang = @$GLOBALS['current_lang']['id'];
		}
		if ($lang) {
			$query 	= $this->get_items_lang($lang, 'translations', array('status' => 1));
			foreach ($query as $i) {
				if (!empty($i['value_html'])) {
					$result[$i['alias']] = @$i['value_html'];
				} else {
					$result[$i['alias']] = @$i['value'];
				}
			}
			return $result;
		}
	}

	/*************** Images and Files ***************/

	function water_mark($img = '', $water_mark = '')
	{
		if ($img != '' and file_exists($img) and $water_mark != '' and file_exists($water_mark)) {
			$img_type = mime_content_type($img);
			$water_mark_type = mime_content_type($water_mark);

			if ($img_type == 'image/gif') {
				$im = imagecreatefromgif($img);
			} else if ($img_type == 'image/png') {
				$im = imagecreatefrompng($img);
			} else if ($img_type == 'image/jpeg') {
				$im = imagecreatefromjpeg($img);
			} else {
				$img = false;
			}

			if ($water_mark_type == 'image/gif') {
				$water = imagecreatefromgif($water_mark);
			} else if ($water_mark_type == 'image/png') {
				$water = imagecreatefrompng($water_mark);
			} else if ($water_mark_type == 'image/jpeg') {
				$water = imagecreatefromjpeg($water_mark);
			} else {
				$water = false;
			}

			if ($water and $img) {
				$marge_right = 10;
				$marge_bottom = 10;
				$sx = imagesx($water);
				$sy = imagesy($water);

				//	imagecopy($im, $water, imagesx($im) - $sx - $marge_right, imagesy($im) - $sy - $marge_bottom, 0, 0, imagesx($water), imagesy($water));
				imagecopy($im, $water, 0, 0, 0, 0, imagesx($water), imagesy($water));

				if ($img_type == 'image/gif') {
					imagegif($im, $img);
				} else if ($img_type == 'image/png') {
					imagepng($im, $img);
				} else if ($img_type == 'image/jpeg') {
					imagejpeg($im, $img);
				} else {
					$img = false;
				}
			}
		}
	}

	function save_image($site = false, $image = false, $path = false, $delete = '')
	{
		$main_path = $_SERVER['DOCUMENT_ROOT'];
		$this->create_path($path);
		if (!preg_match_all('/http(s|)\:\/\/(.*?)\//', $image, $q_1)) {
			if (preg_match_all('/\/$/', $site, $q1) and preg_match_all('/^\//', $image, $q1)) {
				$link = $site . preg_replace('/^\//', '', $image);
			} else if (!preg_match_all('/\/$/', $site, $q1) and !preg_match_all('/^\//', $image, $q1)) {
				$link = $site . '/' . $image;
			} else {
				$link = $site . $image;
			}
		} else {
			$link = $image;
		}
		$image_name = $path . basename($image);
		if (!file_exists($main_path . $image_name)) {
			$get_image = @file_get_contents($link);
			if ($get_image and file_put_contents($main_path . $image_name, $get_image)) {
				if (!empty($delete)) {
					return preg_replace('/(\/|)' . $delete . '\//', '', $image_name);
				} else {
					return $image_name;
				}
			} else {
				return false;
			}
		} else {
			return $image_name;
		}
	}

	function create_path($path = false)
	{
		$main_path = $_SERVER['DOCUMENT_ROOT'] . '/';
		$path = preg_replace('/^\//', '', $path);
		$path = preg_replace('/\/$/', '', $path);
		//	echo $path .'<pre>';
		$array_time = explode('/', $path);
		$array = array();
		foreach ($array_time as $item) {
			if ($item != '') {
				$array[] = $item;
			}
		}
		$path_collect = '';
		foreach ($array as $item) {
			$path_collect .= $item . '/';
			if (!file_exists($main_path . $path_collect)) {
				mkdir($main_path . $path_collect, 0755, true);
			}
			if (!file_exists($main_path . $path_collect . 'index.html')) {
				$fp = fopen($main_path . $path_collect . 'index.html', 'w');
			}
		}
		return true;
	}

	function item_images($table = false, $images = false, $item_id = false)
	{
		$old_array	= $this->reverse_array($this->db->where('item_id', $item_id)->get($table)->result_array());
		$counter	= 0;
		if (correct_array($images)) {
			foreach ($images as $id) {
				$counter++;
				$update_array = array();
				if (empty($old_array[$id]['item_id'])) {
					$update_array['item_id'] = $item_id;
				}
				if (@$old_array[$id]['sort_order'] != $counter) {
					$update_array['sort_order'] = $counter;
				}
				if (!empty($update_array)) {
					$update = $this->db->where('id', intval(@$id))->update($table, $update_array);
				}
				unset($old_array[$id]);
			}
		}
		if (count($old_array) > 0) {
			$ids_delete = array(0 => 0);
			foreach ($old_array as $i => $v) {
				$ids_delete[$v['id']] = $v['id'];
			}
			$this->db->where('item_id', $item_id)->where_in('id', $ids_delete)->update($table, array('item_id' => null));
		}

		return true;
	}

	// only handles uploads without ckfinder
	function upload_image($field_input = false, $field_name = false, $field = array(), $old_image = false)
	{
		$return['status']		= 0;
		$return['image']		= ((!empty($old_image)) ? $old_image : null);
		$srcsets	= array(1280, 640, 320);
		if (empty($field['path'])) {
			$field['path'] = '/uploads/img/';
		}
		if ($field_input and $field_name and !empty($field['path'])) {
			if (@$_POST['delete_' . $field_input . $field_name] != 1) {
				if (@$_FILES[$field_input . $field_name]['error'] === 0) {
					$this->autoload_model->create_path($field['path']);
					$config['upload_path'] 		= $_SERVER["DOCUMENT_ROOT"] . $field['path'];
					$config['allowed_types'] 	= 'jpg|png|jpeg|bmp|gif';
					$config['max_size']			= ((!empty($field['max_size'])) ? $field['max_size'] : 0);
					$config['max_width'] 		= ((!empty($field['max_width'])) ? $field['max_width'] : 0);
					$config['max_height'] 		= ((!empty($field['max_height'])) ? $field['max_height'] : 0);
					$config['encrypt_name'] 	= TRUE;
					$lib_upload_name 			= 'upload_' . $field_name;
					$this->load->library('upload', $config, $lib_upload_name);
					$do_upload 					= $this->$lib_upload_name->do_upload($field_input . $field_name);
					if ($this->$lib_upload_name->display_errors()) {
						$this->session->set_flashdata($field_input . $field_name . '_upload_errors', $this->$lib_upload_name->display_errors());
					}
					if ($do_upload == true) {
						if (!empty($old_image) and file_exists($_SERVER["DOCUMENT_ROOT"] . $field['path'] . $old_image)) {
							unlink($_SERVER["DOCUMENT_ROOT"] . $field['path'] . $old_image);
						}
						$info['photo'] = $this->$lib_upload_name->data();
						$img = $info['photo']['file_name'];
						$this->autoload_model->compress_image($field['path'] . $img);
						if (isset($field['water_mark']) and file_exists(@$field['water_mark'])) {
							$this->admin_model->water_mark($_SERVER["DOCUMENT_ROOT"] . $field['path'] . $img, $field['water_mark']);
						}
						if (@$field['srcset']) {
							foreach ($srcsets as $srcset) {
								if (!empty($old_image) and file_exists($_SERVER["DOCUMENT_ROOT"] . $field['path'] . $srcset . 'w/' . $old_image)) {
									unlink($_SERVER["DOCUMENT_ROOT"] . $field['path'] . $srcset . 'w/' . $old_image);
								}
								$this->autoload_model->create_path($field['path'] . $srcset . 'w/');
								$config['image_library'] 	= 'gd2';
								$config['source_image']		= $_SERVER["DOCUMENT_ROOT"] . $field['path'] . $img;
								$config['new_image']		= $_SERVER["DOCUMENT_ROOT"] . $field['path'] . $srcset . 'w/' . $img;
								$config['create_thumb'] 	= FALSE;
								$config['maintain_ratio'] 	= TRUE;
								$config['width']			= $srcset;
								$reloaded_img_lib 			= md5($srcset . 'w_' . $field_name . '_' . $img);
								$this->load->library('image_lib', $config, $reloaded_img_lib);
								$do_resize 					= $this->$reloaded_img_lib->resize();
								if ($do_resize) {
									$this->autoload_model->compress_image($field['path'] . $srcset . 'w/' . $img);
								}
								$err = $this->$reloaded_img_lib->display_errors();
								echo $err;
							}
						}
						if (@$field['thumb']) {
							if (!empty($old_image) and file_exists($_SERVER["DOCUMENT_ROOT"] . $field['path'] . 'small/' . $old_image)) {
								unlink($_SERVER["DOCUMENT_ROOT"] . $field['path'] . 'small/' . $old_image);
							}
							$this->autoload_model->create_path($field['path'] . 'small/');
							$config['image_library'] 	= 'gd2';
							$config['source_image']		= $_SERVER["DOCUMENT_ROOT"] . $field['path'] . $img;
							$config['new_image']		= $_SERVER["DOCUMENT_ROOT"] . $field['path'] . 'small/' . $img;
							$config['create_thumb'] 	= FALSE;
							$config['maintain_ratio'] 	= TRUE;
							$config['width']			= $field['width'];
							$config['height']			= $field['height'];
							$reloaded_img_lib 			= md5('thumb_' . $field_name . '_' . $img);
							$this->load->library('image_lib', $config, $reloaded_img_lib);
							$do_resize 					= $this->$reloaded_img_lib->resize();
							if ($do_resize) {
								$this->autoload_model->compress_image($field['path'] . 'small/' . $img);
							}
						}
						$return['image'] 		= $img;
						$return['image_path'] 	= $field['path'] . $img;
						$return['status']		= 1;
					}
				}
			} else {
				if (!empty($old_image)) {
					if (!empty($old_image) and file_exists($_SERVER["DOCUMENT_ROOT"] . $field['path'] . $old_image)) {
						unlink($_SERVER["DOCUMENT_ROOT"] . $field['path'] . $old_image);
					}
					if (@$field['thumb'] and !empty($old_image) and file_exists($_SERVER["DOCUMENT_ROOT"] . $field['path'] . 'small/' . $old_image)) {
						unlink($_SERVER["DOCUMENT_ROOT"] . $field['path'] . 'small/' . $old_image);
					}
					if (@$field['srcset']) {
						foreach ($srcsets as $srcset) {
							if (!empty($old_image) and file_exists($_SERVER["DOCUMENT_ROOT"] . $field['path'] . $srcset . 'w/' . $old_image)) {
								unlink($_SERVER["DOCUMENT_ROOT"] . $field['path'] . $srcset . 'w/' . $old_image);
							}
						}
					}
				}
				$return['image'] = null;
			}
		}

		return $return;
	}

	function compress_image($image = false, $quality_0 = 60)
	{
		$return = false;
		$ext_arr = array('jpg', 'jpeg', 'png', 'bmp', 'gif');

		$pathinfo = pathinfo($image);
		if (
			is_file($_SERVER["DOCUMENT_ROOT"] . $image) and
			file_exists($_SERVER["DOCUMENT_ROOT"] . $image) and
			in_array(mb_strtolower($pathinfo['extension']), $ext_arr)
		) {
			$this->load->library('compress');
			$file_0						= base_url($image); // file that you wanna compress
			$new_name_image_0			= $pathinfo['basename']; // name of new file compressed
			$destination_0				= base_url('/uploads/compress_temp/'); // This destination must be exist on your project

			$compress_0					= new Compress();
			$compress_0->file_url		= $file_0;
			$compress_0->new_name_image = $new_name_image_0;
			$compress_0->quality		= $quality_0;
			$compress_0->destination	= $destination_0;

			$result_0					= $compress_0->compress_image();
			if ($result_0) {
				copy($_SERVER["DOCUMENT_ROOT"] . '/uploads/compress_temp/' . $pathinfo['basename'], $_SERVER["DOCUMENT_ROOT"] . $image);
				$return = true;
			}
			if (
				is_file($_SERVER["DOCUMENT_ROOT"] . '/uploads/compress_temp/' . $pathinfo['basename']) and
				file_exists($_SERVER["DOCUMENT_ROOT"] . '/uploads/compress_temp/' . $pathinfo['basename'])
			) {
				unlink($_SERVER["DOCUMENT_ROOT"] . '/uploads/compress_temp/' . $pathinfo['basename']);
			}
		}
		return $return;
	}


	/* OLD */


	function get_item_langs_all($table = false)
	{
		if ($table) {
			$this->db->join($table . '_texts', $table . '_texts.id=' . $table . '.id');
			$this->db->order_by($table . '.sort_order', 'ASC');
			$query = $this->db->get($table);
			if (count($query->result_array()) > 1 and $query) {
				$temp = $query->result_array();
				$return = array();
				foreach ($temp as $i) {
					$return[$i['id']][$i['langs_id']] = $i;
				}
				return $return;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	function get_items_parents_array($array = false)
	{
		$result = array();
		if (is_array($array) and count($array) > 0) {
			foreach ($array as $item) {
				$result[intval(@$item['parent_id'])][@$item['id']] = $item;
			}
		}
		return $result;
	}

	function get_items_parents_column_array($array = false, $parent_id = 0, $result = array(), $level = 0, $set_parents = true)
	{
		if ($set_parents) {
			$array = $this->get_items_parents_array($array);
		}
		if (is_array(@$array[$parent_id]) and count($array[$parent_id]) > 0) {
			foreach (@$array[$parent_id] as $item) {
				$level_i = $level;
				while ($level_i-- > 0) {
					if ($level_i + 1 == $level) {
						$item['name'] = '- ' . $item['name'];
					} else {
						$item['name'] = '-' . $item['name'];
					}
				}
				$result[$item['id']] 	= $item;
				$parent_id 				= $item['id'];
				$result 				= $this->get_items_parents_column_array($array, $parent_id, $result, $level + 1, false);
			}
		}
		return $result;
	}
	/* OLD */

	/*************** GENERAL ***************/

	function reverse_array($array = array())
	{
		if (is_array($array) and count($array) > 0) {
			$result = array();
			foreach ($array as $i) {
				$result[$i['id']] = $i;
			}
			return $result;
		} else {
			return $array;
		}
	}

	function randomString($length = 10)
	{
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[rand(0, $charactersLength - 1)];
		}
		return $randomString;
	}

	function object_to_array($data = false)
	{
		if (is_object($data)) {
			$data = get_object_vars($data);
		}
		if (is_array($data)) {
			$time = array();
			foreach ($data as $key => $item) {
				$time[$key] = $this->object_to_array($item);
			}
			return $time;
		} else {
			return $data;
		}
	}

	function float_to_time($time = false)
	{
		if (is_numeric($time) and $time >= 0 and $time <= 24) {
			$hours		=	floor($time);
			$minutes	=	$time - $hours;
			$minutes 	=	round($minutes * 60);
			if ($minutes < 10) {
				$minutes = '0' . $minutes;
			}
			if ($hours < 10) {
				$hours = '0' . $hours;
			}
			$time		=	$hours . ':' . $minutes;
		} else {
			$time = '00:00';
		}
		return $time;
	}

	function time_to_float($time = '')
	{
		$check = preg_match_all('/^(\d{1,2})\:(\d{2})$/', $time, $res);
		if ($check) {
			$time =	$res[1][0] + round($res[2][0] / 60, 10);
		} else {
			$time = 0;
		}
		return $time;
	}

	function translit($str)
	{
		$rus = array('А', 'Б', 'В', 'Г', 'Д', 'Е', 'Ё', 'Ж', 'З', 'И', 'Й', 'К', 'Л', 'М', 'Н', 'О', 'П', 'Р', 'С', 'Т', 'У', 'Ф', 'Х', 'Ц', 'Ч', 'Ш', 'Щ', 'Ъ', 'Ы', 'Ь', 'Э', 'Ю', 'Я', 'а', 'б', 'в', 'г', 'д', 'е', 'ё', 'ж', 'з', 'и', 'й', 'к', 'л', 'м', 'н', 'о', 'п', 'р', 'с', 'т', 'у', 'ф', 'х', 'ц', 'ч', 'ш', 'щ', 'ъ', 'ы', 'ь', 'э', 'ю', 'я', ' ');
		$lat = array('A', 'B', 'V', 'G', 'D', 'E', 'E', 'Gh', 'Z', 'I', 'Y', 'K', 'L', 'M', 'N', 'O', 'P', 'R', 'S', 'T', 'U', 'F', 'H', 'C', 'Ch', 'Sh', 'Sch', 'Y', 'Y', 'Y', 'E', 'Yu', 'Ya', 'a', 'b', 'v', 'g', 'd', 'e', 'e', 'gh', 'z', 'i', 'y', 'k', 'l', 'm', 'n', 'o', 'p', 'r', 's', 't', 'u', 'f', 'h', 'c', 'ch', 'sh', 'sch', 'y', 'y', 'y', 'e', 'yu', 'ya', '_');
		return str_replace($rus, $lat, $str);
	}

	public function ru_ua_to_en_translit($string = '')
	{
		$converter = array(
			'а' => 'a',
			'б' => 'b',
			'в' => 'v',
			'г' => 'g',
			'д' => 'd',
			'е' => 'e',
			'ё' => 'e',
			'ж' => 'zh',
			'з' => 'z',
			'и' => 'i',
			'й' => 'y',
			'к' => 'k',
			'л' => 'l',
			'м' => 'm',
			'н' => 'n',
			'о' => 'o',
			'п' => 'p',
			'р' => 'r',
			'с' => 's',
			'т' => 't',
			'у' => 'u',
			'ф' => 'f',
			'х' => 'h',
			'ц' => 'c',
			'ч' => 'ch',
			'ш' => 'sh',
			'щ' => 'sch',
			'ь' => '\'',
			'ы' => 'y',
			'ъ' => '\'',
			'э' => 'e',
			'ю' => 'yu',
			'я' => 'ya',

			'А' => 'A',
			'Б' => 'B',
			'В' => 'V',
			'Г' => 'G',
			'Д' => 'D',
			'Е' => 'E',
			'Ё' => 'E',
			'Ж' => 'Zh',
			'З' => 'Z',
			'И' => 'I',
			'Й' => 'Y',
			'К' => 'K',
			'Л' => 'L',
			'М' => 'M',
			'Н' => 'N',
			'О' => 'O',
			'П' => 'P',
			'Р' => 'R',
			'С' => 'S',
			'Т' => 'T',
			'У' => 'U',
			'Ф' => 'F',
			'Х' => 'H',
			'Ц' => 'C',
			'Ч' => 'Ch',
			'Ш' => 'Sh',
			'Щ' => 'Sch',
			'Ь' => '\'',
			'Ы' => 'Y',
			'Ъ' => '\'',
			'Э' => 'E',
			'Ю' => 'Yu',
			'Я' => 'Ya',
		);
		return strtr($string, $converter);
	}

	public function str2url($str = '')
	{

		$str = $this->ru_ua_to_en_translit($str);

		$str = strtolower($str);

		$str = preg_replace('~[^-a-z0-9_]+~u', '-', $str);
		$str = preg_replace('/\-\-/', '-', $str);
		$str = preg_replace('/\-\-/', '-', $str);

		$str = trim($str, "-");
		return $str;
	}

	public function transform_to_utf8($text = '')
	{
		if (!empty($text)) {
			$utflower  = 7;
			$utfupper  = 5;
			$lowercase = 3;
			$uppercase = 1;
			$last_simb = 0;
			$charsets = array(
				'UTF-8'       => 0,
				'CP1251'      => 0,
				'KOI8-R'      => 0,
				'IBM866'      => 0,
				'ISO-8859-5'  => 0,
				'MAC'         => 0,
			);
			for ($a = 0; $a < strlen($text); $a++) {
				$char = ord($text[$a]);

				// non-russian characters
				if ($char < 128 || $char > 256)
					continue;

				// UTF-8
				if (($last_simb == 208) && (($char > 143 && $char < 176) || $char == 129))
					$charsets['UTF-8'] += ($utfupper * 2);
				if ((($last_simb == 208) && (($char > 175 && $char < 192) || $char == 145))
					|| ($last_simb == 209 && $char > 127 && $char < 144)
				)
					$charsets['UTF-8'] += ($utflower * 2);

				// CP1251
				if (($char > 223 && $char < 256) || $char == 184)
					$charsets['CP1251'] += $lowercase;
				if (($char > 191 && $char < 224) || $char == 168)
					$charsets['CP1251'] += $uppercase;

				// KOI8-R
				if (($char > 191 && $char < 224) || $char == 163)
					$charsets['KOI8-R'] += $lowercase;
				if (($char > 222 && $char < 256) || $char == 179)
					$charsets['KOI8-R'] += $uppercase;

				// IBM866
				if (($char > 159 && $char < 176) || ($char > 223 && $char < 241))
					$charsets['IBM866'] += $lowercase;
				if (($char > 127 && $char < 160) || $char == 241)
					$charsets['IBM866'] += $uppercase;

				// ISO-8859-5
				if (($char > 207 && $char < 240) || $char == 161)
					$charsets['ISO-8859-5'] += $lowercase;
				if (($char > 175 && $char < 208) || $char == 241)
					$charsets['ISO-8859-5'] += $uppercase;

				// MAC
				if ($char > 221 && $char < 255)
					$charsets['MAC'] += $lowercase;
				if ($char > 127 && $char < 160)
					$charsets['MAC'] += $uppercase;
				$last_simb = $char;
			}

			arsort($charsets);
			$c = key($charsets);
			switch ($c) {
				case 'UTF-8':
					$c1 = "utf-8";
					break;
				case 'CP1251':
					$c1 = "windows-1251";
					break;
				case 'KOI8-R':
					$c1 = "koi8-r";
					break;
				case 'IBM866':
					$c1 = "IBM866";
					break;
				case 'ISO-8859-5':
					$c1 = "ISO-8859-5";
					break;
				case 'MAC':
					$c1 = "MAC";
					break;
				default:
					$c1 = "utf-8";
					break;
			}

			return iconv($c1, 'utf-8', $text);
		}
	}

	public function email_to($email = false, $title = false, $text = false, $files = false, $email_from = '', $name_from = '', $reply_to = false)
	{
		$return = false;
		if (!empty($email) and filter_var($email . '', FILTER_VALIDATE_EMAIL) and !empty($title)) {
			if (!empty($text) or (is_array($files) and count($files) > 0)) {
				if (empty($email_from)) {
					$email_from = 'no-replay@' . @$_SERVER['HTTP_HOST'];
				}
				if (empty($name_from)) {
					$name_from = @$GLOBALS['site_name'];
				}
				$data_send['email_content']['title'] = $title;
				$data_send['email_content']['text'] = $text;
				$this->load->library('email');
				if (!empty($text)) {
					$this->email->initialize(array('mailtype' => 'html'));
				}
				$this->email->to($email);
				if (!empty($reply_to)) {
					$this->email->reply_to($email_from);
				} else {
					if (!empty($email_from) and !empty($name_from)) {
						$this->email->from($email_from, @$name_from);
					}
				}
				if (!empty($email_from) and !empty($name_from)) {
					$this->email->from($email_from, @$name_from);
				}
				$this->email->subject($title);
				if (!empty($text)) {
					$this->email->message($this->load->view('site/email_view.php', $data_send, true));
				} else {
					$this->email->message('');
				}
				if (is_array($files) and count($files) > 0) {
					foreach ($files as $f) {
						$this->email->attach($f, 'attachment', $f, 'application/pdf');
					}
				}
				$return = $this->email->send();
			}
		}
		return $return;
	}

	function seo($info = '')
	{
		$return = array();
		$items = array('h1', 'seo_title', 'seo_keywords', 'seo_description', 'og_title', 'og_description', 'og_image');
		foreach ($items as $itm) {
			if (isset($info[$itm]) and @$info[$itm] != '') {
				$return[$itm] = $info[$itm];
			}
		}
		if (!empty($info['name']) and empty($return['seo_title'])) {
			$return['seo_title'] = $info['name'];
		}
		if (!empty($info['name']) and empty($return['h1'])) {
			$return['h1'] = $info['name'];
		}
		if (!empty($return['seo_title']) and empty($return['og_title'])) {
			$return['og_title'] = $return['seo_title'];
		}
		if (!empty($return['seo_description']) and empty($return['og_description'])) {
			$return['og_description'] = $return['seo_description'];
		}
		if (!empty($info['image']) and empty($return['og_image'])) {
			$return['og_image'] = base_url($info['image']);
		}
		if (count($return) > 0) {
			return $return;
		} else {
			return false;
		}
	}

	public function item_images_ckfinder($table, $images, $item_id)
	{
		// Always remove old images first
		$this->db->delete($table, ['item_id' => $item_id]);

		// If no new images, stop execution after deletion
		if (!correct_array($images)) return true;

		// Get alt texts from POST
		$alt_texts = $this->input->post('images_images_ckfinder_alt');
		if (!is_array($alt_texts)) $alt_texts = [];

		foreach ($images as $index => $path) {
			$alt = isset($alt_texts[$index]) ? trim($alt_texts[$index]) : '';

			// Save the image + alt
			$this->db->insert($table, [
				'item_id'    => $item_id,
				'image'      => $path,
				'alt'        => $alt, // ✅ Save alt text
				'sort_order' => $index,
				'status'     => 1
			]);

			// Generate thumbnail
			$url_path = parse_url($path, PHP_URL_PATH);
			$folder_path = dirname($url_path);
			$filename_encoded = basename($url_path);
			$filename_decoded = urldecode($filename_encoded);
			$thumb_folder = $folder_path . '/thumb';

			$source = $_SERVER['DOCUMENT_ROOT'] . ltrim($folder_path, '/') . '/' . $filename_decoded;
			$thumb_path = $_SERVER['DOCUMENT_ROOT'] . ltrim($thumb_folder, '/') . '/' . $filename_decoded;

			if (!is_dir($_SERVER['DOCUMENT_ROOT'] . ltrim($thumb_folder, '/'))) {
				mkdir($_SERVER['DOCUMENT_ROOT'] . ltrim($thumb_folder, '/'), 0755, true);
			}
			if (!file_exists($thumb_path)) {
				create_thumb($source, $thumb_path, 400, 300);
			}
		}

		return true;
	}

	public function get_full_events_query($controller, $join_array_events, $per_page = 12, $limit = 0)
	{
		$controller->load->library('pagination');

		$cond_array = ['status' => 1];

		if (@$_GET['countries_id']) {
			$cond_array[] = '(t.countries_id = ' . intval(@$_GET['countries_id']) . ' OR el.countries_id = ' . intval(@$_GET['countries_id']) . ')';
		}

		$now = strtotime(date('Y-m-d 00:00:00'));

		$controller->db->group_by('t.id');
		$controller->db->select("COUNT(t.id) as total");
		$total = $controller->autoload_model->get_items_total_lang(@$GLOBALS['current_lang']['id'], 'events', $cond_array, $join_array_events);

		$controller->db->reset_query();
		// Setup pagination config
		$config['use_page_numbers'] = true;
		$config['page_query_string'] = true;
		$config['query_string_segment'] = 'page';
		$config['per_page'] = $per_page;
		$limit_offset = (intval(@$_GET[$config['query_string_segment']]) - 1) * $per_page;

		$suffix = $_SERVER['QUERY_STRING'];
		$suffix = preg_replace('/(\&|)' . $config['query_string_segment'] . '\=(\d+|)/', '', $suffix);
		$suffix = preg_replace('/^\&/', '', $suffix);
		$config['suffix'] = ((!empty($suffix)) ? '?' . $suffix : '');
		$config['suffix'] = preg_replace('/^\?/', '&', $config['suffix']);
		$config['base_url'] = '/' . @$GLOBALS['current_lang']['alias_url'] . $controller->uri->uri_string();
		$config['first_url'] = $config['base_url'];
		$config['total_rows'] = $total;

		$controller->pagination->initialize($config);

		// Main query
		$controller->db->group_by('t.id');
		$controller->db->select("
        t.*, tt.*, el.city as location_city, ct.name as country,
        IF (((t.inc_date_start > {$now})), 1, IF (t.inc_date_start > 0, 0, -1)) as period_type,
        IF ((t.inc_date_start > {$now}), t.inc_date_start, -t.inc_date_start) as period_date
    ");
		$controller->db->order_by('period_type', 'DESC');
		$controller->db->order_by('period_date', 'ASC');

		$limit_offset = (intval(@$_GET['page']) - 1) * $per_page;

		$events = $controller->autoload_model->get_items_lang(
			@$GLOBALS['current_lang']['id'],
			'events',
			$cond_array,
			$join_array_events,
			[],
			$per_page,
			$limit_offset
		);

		$pagination_links = $controller->pagination->create_links();

		return [$events, $pagination_links];
	}
}
