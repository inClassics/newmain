<?php
if (@$this->privileges['delete']) {
	if (count($this->fields_lang) > 0) {
		$this->multi_language = true;
	}
	if (!isset($this->view_folder)) {
		$this->view_folder = 'common';
	}
	////////START////////
	$data['unit'] = $this->unit;

	$data['item'] = $this->autoload_model->get_item($data['unit'], @$id);
	if ($data['item']) {
		if (is_array(@$this->fields) and count(@$this->fields) > 0) {
			foreach ($this->fields as $name => $field) {
				if ($field['type'] == 'img') {
					if (!empty($data['item'][$name]) and file_exists($_SERVER["DOCUMENT_ROOT"] . $field['path'] . $data['item'][$name])) {
						unlink($_SERVER["DOCUMENT_ROOT"] . $field['path'] . $data['item'][$name]);
					}
					if (@$field['thumb'] and !empty($data['item'][$name]) and file_exists($_SERVER["DOCUMENT_ROOT"] . $field['path'] . 'small/' . $data['item'][$name])) {
						unlink($_SERVER["DOCUMENT_ROOT"] . $field['path'] . 'small/' . $data['item'][$name]);
					}
				}
			}
		}

		if (@$this->multi_language == true) {
			$data['item_langs'] = $this->autoload_model->get_item_langs($data['unit'], $data['item']['id']);
			if (is_array(@$this->fields_langs) and count(@$this->fields_langs) > 0) {
				foreach ($this->fields_langs as $name => $field) {
					foreach ($this->langs as $lang) {
						if ($field['type'] == 'img') {
							if (!empty($data['item_langs'][$lang['id']][$name]) and file_exists($_SERVER["DOCUMENT_ROOT"] . $field['path'] . 'big/' . $data['item_langs'][$lang['id']][$name])) {
								unlink($_SERVER["DOCUMENT_ROOT"] . $field['path'] . 'big/' . $data['item_langs'][$lang['id']][$name]);
							}
							if (@$field['thumb'] and !empty($data['item_langs'][$lang['id']][$name]) and file_exists($_SERVER["DOCUMENT_ROOT"] . $field['path'] . 'small/' . $data['item_langs'][$lang['id']][$name])) {
								unlink($_SERVER["DOCUMENT_ROOT"] . $field['path'] . 'small/' . $data['item_langs'][$lang['id']][$name]);
							}
						}
					}
				}
			}
		}
	}

	foreach ($this->fields as $name => $field) {
		if (in_array($field['type'], ['images', 'images_ckfinder']) && !empty($field['table'])) {
			$this->db->delete($field['table'], ['item_id' => $id]);
		}
	}
	$this->autoload_model->delete_item($data['unit'], $id);
	if (@$this->multi_language == true) {
		$this->autoload_model->delete_item($data['unit'] . '_texts', $id);
	}
	$this->session->set_flashdata('deleted_item', @$data['item']['id']);
	if (!empty($_SERVER['HTTP_REFERER'])) {
		redirect($_SERVER['HTTP_REFERER']);
	} else {
		redirect('/' . @$GLOBALS['admin_root_url'] . $this->unit);
	}
	////////FINISH////////
} else {
	redirect('/' . @$GLOBALS['admin_root_url'] . $this->unit);
}
