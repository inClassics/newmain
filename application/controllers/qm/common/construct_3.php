<?php
$tabs_time 	= array();
if (correct_array(@$this->fields_tabs)) {
	foreach ($this->fields_tabs as $tabs_id => $tab) {
		$tabs_time[$tab['alias']] = $tab;
	}
}
if (correct_array(@$this->fields_tabs)) {
	if (correct_array(@$this->fields)) {
		foreach ($this->fields as $field_name => $field_array) {
			$tabs_time[@$field_array['tab'] . '']['fields'] = true;
		}
	}
	if (correct_array(@$this->fields_lang)) {
		foreach ($this->fields_lang as $field_name => $field_array) {
			$tabs_time[@$field_array['tab'] . '']['fields_lang'] = true;
		}
	}
}
$this->fields_tabs = array();
foreach ($tabs_time as $tab_alias => $tab) {
	if (@$tab['fields'] or @$tab['fields_lang']) {
		$tab['alias'] = $tab_alias;
		$this->fields_tabs[$tab_alias] = $tab;
	}
}
