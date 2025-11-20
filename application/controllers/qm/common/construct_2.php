<?php
$this->fields_depends['yes_no']			= array(0 => array('id' => 0, 'name' => @$this->lang->line('adm_no')),	1 => array('id' => 1, 'name' => @$this->lang->line('adm_yes')));
$this->fields_depends['yes__no']		= array(1 => array('id' => 1, 'name' => @$this->lang->line('adm_yes')),	0 => array('id' => 0, 'name' => @$this->lang->line('adm_no')));
if (is_array(@$this->depends_array) and count(@$this->depends_array) > 0) {
	foreach ($this->depends_array as $depends => $depends_array) {
		if (@$this->depends_array_lang[$depends] == true and @$GLOBALS['default_lang']['id']) {
			$this->fields_depends[$depends] = $this->autoload_model->reverse_array($this->autoload_model->get_items_lang(intval(@$GLOBALS['default_lang']['id']), $depends, $depends_array, false, @$this->depends_array_sorting_lang[$depends]));
		} else {
			$this->fields_depends[$depends] = $this->autoload_model->reverse_array($this->autoload_model->get_items($depends, $depends_array, false, @$this->depends_array_sorting[$depends]));
		}

		if (@$this->depends_array_parents[$depends] == true) {
			$this->fields_depends[$depends] = $this->autoload_model->get_items_parents_column_array($this->fields_depends[$depends]);
		}
	}
}
