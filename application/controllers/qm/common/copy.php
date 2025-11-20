<?php
////////START////////
$data['unit'] = $this->unit;
if (@$this->privileges['create']) {
	if (correct_array(@$this->langs) and correct_array(@$this->fields_lang)) {
		$this->multi_language = true;
	}
	$data['unit'] = $this->unit;
	$data['item'] = $this->autoload_model->get_item($data['unit'], $id);
	if ($data['item']) {
		$old_id = $data['item']['id'];

		$insert_array = $data['item'];

		unset($insert_array['id']);
		unset($insert_array['update_date']);
		if (@$this->sortable) {
			$insert_array['sort_order'] 	= $this->autoload_model->sort_order($data['unit']);
		}

		if (isset($this->fields['name'])) {
			$copy_counter_text 	= '';
			$item_counter 		= 1;
			$field_exist 		= 1;
			$field_clear 		= preg_replace('/(\s+|)\(copy(\s+|)(\d+|)\)/', '', $insert_array['name']);
			while ($field_exist > 0) {
				$insert_array['name'] = $field_clear . ' (copy' . $copy_counter_text . ')';
				$field_exist = count($this->db->where('name', $insert_array['name'])->get($data['unit'])->result_array());
				$copy_counter_text = ' ' . $item_counter++;
			}
		}

		if (isset($this->fields['alias'])) {
			$copy_counter_text 	= '';
			$item_counter 		= 1;
			$field_exist 		= 1;
			$field_clear 		= preg_replace('/(\-|)copy(\-|)(\d+|)/', '', $insert_array['alias']);
			while ($field_exist > 0) {
				$insert_array['alias'] = $field_clear . '-copy' . $copy_counter_text;
				$field_exist = count($this->db->where('alias', $insert_array['alias'])->get($data['unit'])->result_array());
				$copy_counter_text = '-' . $item_counter++;
			}
		}

		$insert = $this->db->insert($data['unit'], $insert_array);
		if (@$insert) {
			$id = $this->db->insert_id();

			if ($this->multi_language) {
				$item_langs = $this->autoload_model->get_item_langs($data['unit'], $data['item']['id']);
				foreach ($item_langs as $item_lang) {
					$insert_text_array			= $item_lang;
					$insert_text_array['id']	= @$id;

					if (isset($this->fields_lang['name'])) {
						$copy_counter_text 	= '';
						$item_counter 		= 1;
						$field_exist 		= 1;
						$field_clear 		= preg_replace('/(\s+|)\(copy(\s+|)(\d+|)\)/', '', $insert_text_array['name']);
						while ($field_exist > 0) {
							$insert_text_array['name'] = $field_clear . ' (copy' . $copy_counter_text . ')';
							$field_exist = count($this->db->where('name', $insert_text_array['name'])->where('langs_id', $item_lang['langs_id'])->get($data['unit'] . '_texts')->result_array());
							$copy_counter_text = ' ' . $item_counter++;
						}
					}

					if (isset($this->fields_lang['alias'])) {
						$copy_counter_text 	= '';
						$item_counter 		= 1;
						$field_exist 		= 1;
						$field_clear 		= preg_replace('/(\-|)copy(\-|)(\d+|)/', '', $insert_text_array['alias']);
						while ($field_exist > 0) {
							$insert_text_array['alias'] = $field_clear . '-copy' . $copy_counter_text;
							$field_exist = count($this->db->where('alias', $insert_text_array['alias'])->where('langs_id', $item_lang['langs_id'])->get($data['unit'] . '_texts')->result_array());
							$copy_counter_text = '-' . $item_counter++;
						}
					}
					$insert = $this->db->insert($data['unit'] . '_texts', $insert_text_array);
				}
			}

			redirect('/' . @$GLOBALS['admin_root_url'] . $this->unit . '/edit/' . $id);
		}
	}
} else {
	redirect('/' . @$GLOBALS['admin_root_url'] . $this->unit);
}
////////FINISH////////
