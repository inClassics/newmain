<?php if (! defined('BASEPATH')) exit('No direct script access allowed');
require_once __DIR__ . '/info-partials/content-blocks/tabs.php';
class Info
{

	function form_input($name = false, $value = null, $f_opts = array())
	{
		$CI 	= &get_instance();
		$return = '';
		if (!isset($value)) {
			$value						= null;
		}
		if (empty($f_opts['label'])) {
			$f_opts['label']			= 'field';
		}
		if (empty($f_opts['label'])) {
			$f_opts['label']			= '';
		}
		if (empty($f_opts['required'])) {
			$f_opts['required']		= false;
		}
		if (empty($f_opts['class'])) {
			$f_opts['class']			= null;
		}
		if (empty($f_opts['type'])) {
			$f_opts['type']			= 'text';
		}
		if (empty($f_opts['required_switch'])) {
			$f_opts['required_switch']	= false;
		}
		$f_opts['required_label'] = $f_opts['required'];
		if ($f_opts['required_switch'] and !@$f_opts['status_lang']) {
			$f_opts['required'] = false;
		}
		if (!$f_opts['required_label']) {
			$f_opts['required_switch'] = false;
		}
		if (empty($f_opts['id'])) {
			@$GLOBALS['input_count']++;
			$f_opts['id'] = 'field_' . $GLOBALS['input_count'];
		}
		if (empty($f_opts['path'])) {
			$f_opts['path'] = '/uploads/img/';
		}

		if (@$f_opts['type'] == 'hidden') {
			// Hidden
			$return .= '<input type="hidden" id="' . $f_opts['id'] . '"' . (($name != null) ? ' name="' . @$name . '"' : '') . (($value != null) ? 'value="' . htmlspecialchars(@$value) . '"' : '') . '>';
		} else if (@$f_opts['type'] == 'checkboxes') {
			// checkboxes
			$values  = json_decode(@$value, true);
			$return .= '<div><label for="' . $f_opts['id'] . '">' . @$f_opts['label'] . ((@$f_opts['required_label']) ? ' <span class="required">*</span>' : '') . '</label></div>';
			$return .= '<div>';
			if (correct_array(@$f_opts['options'])) {
				foreach ($f_opts['options'] as $option) {
					$return .= '<label class="options_label">';
					$return .= '<input type="checkbox" name="' . @$name . '[' . @$option['id'] . ']" class="filled-in" value="' . @$option['id'] . '" ' . ((isset($values[@$option['id']]) and @$values[@$option['id']] == @$option['id']) ? ' checked' : '') . '>';
					$return .= '<span>' . @$option['name'] . '</span>';
					$return .= '</label>';
				}
			}
			$return .= '</div>';
		} else if (@$f_opts['type'] == 'select') {
			// Select
			$GLOBALS['materialize_select'] = true;
			$return .= '<div class="input-field form_input_item_js">';
			$return .= '<select class="autocomplete materialize_select_js ' . @$f_opts['class'] . '" id="' . $f_opts['id'] . '"' . (($name != null) ? ' name="' . @$name . '"' : '') . (($f_opts['required_switch']) ? 'data-required="1"' : '') . (($f_opts['required']) ? ' required' : '') . '>';
			if (!@$f_opts['null_option']) {
				$return .= '<option>' . @$f_opts['null_option_name'] . '</option>';
			}
			if (correct_array(@$f_opts['options'])) {
				foreach ($f_opts['options'] as $f_opt) {
					$return .= '<option value="' . @$f_opt['id'] . '"' . ((isset($value) and @$value == @$f_opt['id']) ? ' selected' : '') . '>' . @$f_opt['name'] . '</option>';
				}
			}
			$return .= '</select>';
			$return .= '<label for="' . $f_opts['id'] . '">' . @$f_opts['label'] . ((@$f_opts['required_label']) ? ' <span class="required">*</span>' : '') . '</label>';
			$return .= '</div>';
		} else if (@$f_opts['type'] == 'select_ajax') {
			// Select (Ajax)
			$GLOBALS['ajax_select'] = true;
			$option 				= '<option></option>';
			$table 					= @$f_opts['table'];
			$value_item 			= false;
			if (!empty($value)) {
				if ($CI->db->table_exists(@$table . '_texts')) {
					$value_item = $CI->autoload_model->get_item_lang($table, $value, intval(@$GLOBALS['default_lang']['id']));
				} else {
					$value_item = $CI->autoload_model->get_item($table, $value);
				}
			}

			if (@$value_item) {
				$option .= '<option value="' . @$value_item['id'] . '" selected="selected">' . @$value_item['name'] . '</option>';
			}

			$return .= '<div class="input-field form_input_item_js">';
			$return .= '<select class="js-data-example-ajax select_2_simple select_2_js ' . @$f_opts['class'] . '" name="' . $name . '" id="' . $f_opts['id'] . '" data-table="' . @$table . '" data-empty="' . ((@$f_opts['empty']) ? '1' : '0') . '">' . $option . '</select>';
			$return .= '<label for="' . $f_opts['id'] . '">' . @$f_opts['label'] . ((@$f_opts['required_label']) ? ' <span class="required">*</span>' : '') . '</label>';
			$return .= '</div>';
		} else if (@$f_opts['type'] == 'select_multiple') {
			// Select (Ajax multiple)
			$GLOBALS['ajax_select'] = true;
			$option 				= '';
			$table 					= @$f_opts['table'];
			$value_items 			= false;
			if (!empty($value)) {
				$value = json_decode($value, true);

				if (correct_array($value)) {
					if ($CI->db->table_exists(@$table . '_texts')) {
						$value_items = $CI->autoload_model->get_items_lang(intval(@$GLOBALS['default_lang']['id']), $table, array('id' => $value));
					} else {
						$value_items = $CI->autoload_model->get_items($table, array('id' => $value));
					}
				}
			}

			if (correct_array($value_items)) {
				$value_items = $CI->autoload_model->reverse_array($value_items);
				foreach ($value as $v) {
					if (isset($value_items[$v])) {
						$option .= '<option value="' . @$value_items[$v]['id'] . '" selected="selected">' . @$value_items[$v]['name'] . '</option>';
					}
				}
			}

			$return .= '<div class="input-field form_input_item_js">';
			$return .= '<select class="js-data-example-ajax select_2_simple select_2_js select_2_multiple_js ' . @$f_opts['class'] . '" name="' . $name . '[]" id="' . $f_opts['id'] . '" data-table="' . @$table . '" data-empty="' . ((@$f_opts['empty']) ? '1' : '0') . '" multiple>' . $option . '</select>';
			$return .= '<label for="' . $f_opts['id'] . '">' . @$f_opts['label'] . ((@$f_opts['required_label']) ? ' <span class="required">*</span>' : '') . '</label>';
			$return .= '</div>';
		} else if (@$f_opts['type'] == 'image' or @$f_opts['type'] == 'file') {
			// Image and File (ckFinder)
			$autocomplete = '';
			if (@$f_opts['autocomplete_off']) {
				$autocomplete = ' autocomplete="off"';
			}
			if (!empty($value) and file_exists(urldecode($_SERVER["DOCUMENT_ROOT"] . @$value))) {
				$value	= htmlspecialchars($value);
			} else {
				$value	= false;
			}
			$return .= '<div class="input_choice_wrapper form_input_item_js input_choice_block_js" data-type="' . $f_opts['type'] . '">';
			$return .= '<div class="input_choice">';
			$return .= '<div class="input_choice_buttons">';
			$return .= '<a href="#' . $f_opts['id'] . '" id="image_button_' . $f_opts['id'] . '" data-target="input_choice_modal" class="btn btn-simple modal-trigger input_choice_link_js"><i class="material-icons">folder</i></a>';
			$return .= '</div>';
			$return .= '<div class="input_choice_input">';
			$return .= '<div class="input-field input-field-narrow">';
			$return .= '<input type="text" id="' . $f_opts['id'] . '" class="autocomplete input_choice_input_js ' . @$f_opts['class'] . '" name="' . $name . '" ' . ((@$f_opts['path']) ? ' data-path="' . htmlspecialchars(@$f_opts['path']) . '"' : '') . (($value != null) ? 'value="' . htmlspecialchars(@$value) . '"' : '') . $autocomplete . (($f_opts['required_switch']) ? 'data-required="1"' : '') . (($f_opts['required']) ? ' required' : '') . '>';
			$return .= '<label for="' . $f_opts['id'] . '">' . @$f_opts['label'] . ((@$f_opts['required_label']) ? ' <span class="required">*</span>' : '') . '</label>';
			$return .= '</div>';
			$return .= '</div>';
			$return .= '<div class="input_choice_buttons">';
			$return .= '<a href="#" class="btn btn-danger input_choice_clear input_choice_clear_js"' . ((@$value) ? ' style="display:block;"' : '') . '><i class="material-icons">delete</i></a>';
			$return .= '</div>';
			$return .= '</div>';
			$return .= '<div class="input_choice_' . $f_opts['type'] . 's input_choice_' . $f_opts['type'] . '_js">';
			if ($value) {
				if (@$f_opts['type'] == 'image') {
					$return .= '<img src="' . htmlspecialchars($value) . '">';
				} else {
					$return .= '<a href="' . htmlspecialchars($value) . '" target="_blank" class="btn btn-simple"><i class="material-icons">link</i></a>';
				}
			}
			$return .= '</div>';
			$return .= '</div>';
		} else if (@$f_opts['type'] == 'images') {
			// Images multiple (upload)
			$return .= '<div class="input-field-image form_input_item_js">';
			$return .= '<div class="input-field-image-label">';
			$return .= '<label for="' . $f_opts['id'] . '">' . $f_opts['label'] . '' . (($f_opts['required']) ? ' <span class="required">*</span>' : '') . '</label>';
			if (@$f_opts['max_width'] > 0 or @$f_opts['max_width'] > 0 or @$f_opts['max_width'] > 0) {
				$return .= ' ( ';
				$return .= ((@$f_opts['max_width'] > 0) ? 'max-width: ' . @$f_opts['max_width'] . ' ' : '');
				$return .= ((@$f_opts['max_height'] > 0) ? 'max-height: ' . @$f_opts['max_height'] . ' ' : '');
				$return .= ((@$f_opts['max_size'] > 0) ? 'max-size: ' . @$f_opts['max_size'] . 'kb ' : '');
				$return .= ')';
			}
			$return .= '</div>';

			$images = $CI->autoload_model->reverse_array($CI->autoload_model->get_items(@$f_opts['table'], array('status' => 1, 'item_id' => intval(@$f_opts['item_id'])), false,  array(array('field' => 'sort_order', 'type' => 'ASC'))));

			$return .= '
				<div class="upload_images_wrapper">
					<div class="upload_images_items upload_images_items_js">
						<div class="upload_images_item upload_images_item_no_sort_js">
							<label class="upload_images_block upload_images_js">
								<div class="upload_image_info">
									<i class="material-icons">collections</i>
								</div>
								<i class="upload_loading"></i>
								<input type="file" data-name="images_' . @$f_opts['field_name'] . '" data-table="' . @$f_opts['table'] . '" class="upload_images_input_js" id="' . $f_opts['id'] . '" multiple>
								<input type="hidden" class="upload_images_input_field_js" value="' . htmlspecialchars(json_encode(@$f_opts)) . '">
							</label>
						</div>';
			if (correct_array($images)) {
				foreach ($images as $image) {
					$return .= '
						<div class="upload_images_item upload_images_item_js">
							<label class="upload_images_block upload_images_item_handle_js upload_image_show_control">
								<div class="upload_image_info">
									<i class="material-icons">collections</i>
								</div>
								<i class="upload_loading"></i>
								<div class="upload_image_narrow">
									<img src="' . $image['image'] . '">
								</div>
								<a href="#" class="upload_image_delete upload_images_item_delete_js"><i class="material-icons">delete</i></a>
								<input type="hidden" name="images_' . @$f_opts['field_name'] . '[]" value="' . $image['id'] . '">
							</label>
						</div>';
				}
			}
			$return .= '</div>';
			$return .= '</div>';
			$return .= '<div class="upload_images_alerts">';
			if ($CI->session->flashdata('img_' . $f_opts['field_name'] . '_upload_errors')) {
				$upload_errors = $CI->session->flashdata('img_' . $f_opts['field_name'] . '_upload_errors');
				$return .= '<div class="alert-info alert-danger">' . $upload_errors . '</div>';
			}
			$return .= '</div>';
			$return .= '</div>';
		} else if (@$f_opts['type'] == 'images_ckfinder') {
			$return .= '<div class="input-field-image form_input_item_js">';
			$return .= '<div class="input-field-image-label">';
			$return .= '<label for="' . $f_opts['id'] . '">' . $f_opts['label'] . '' . (($f_opts['required']) ? ' <span class="required">*</span>' : '') . '</label>';
			if (@$f_opts['max_width'] > 0 or @$f_opts['max_height'] > 0 or @$f_opts['max_size'] > 0) {
				$return .= ' ( ';
				$return .= ((@$f_opts['max_width'] > 0) ? 'max-width: ' . @$f_opts['max_width'] . ' ' : '');
				$return .= ((@$f_opts['max_height'] > 0) ? 'max-height: ' . @$f_opts['max_height'] . ' ' : '');
				$return .= ((@$f_opts['max_size'] > 0) ? 'max-size: ' . @$f_opts['max_size'] . 'kb ' : '');
				$return .= ')';
			}
			$return .= '</div>';

			$images_ckfinder = $CI->autoload_model->reverse_array(
				$CI->autoload_model->get_items(
					@$f_opts['table'],
					['status' => 1, 'item_id' => intval(@$f_opts['item_id'])],
					false,
					[['field' => 'sort_order', 'type' => 'ASC']]
				)
			);

			$image_paths = [];
			if (is_array($images_ckfinder)) {
				$image_paths = array_column($images_ckfinder, 'path');
			}

			$field_id = $f_opts['id'] . '_ckfinder';

			$return .= '
		<div class="upload_images_wrapper">
	<input type="hidden" id="' . $field_id . '_input" name="images_' . @$f_opts['field_name'] . '" value="' . htmlspecialchars(json_encode($image_paths)) . '">
			<button type="button" class="btn btn-default" onclick="selectImagesFromCKFinder_' . $field_id . '()">
			<i class="material-icons">folder</i>
			</button>
			<div id="' . $field_id . '_preview" class="upload_images_items upload_images_items_js">';

			if (correct_array($images_ckfinder)) {
				foreach ($images_ckfinder as $image) {
					$return .= '
				<div class="upload_images_item upload_images_item_js">
					<label class="upload_images_block upload_images_item_handle_js upload_image_show_control">
						<div class="upload_image_narrow">
							<img src="' . $image['image'] . '">
						</div>
						<input type="hidden" name="images_' . @$f_opts['field_name'] . '[]" value="' . $image['image'] . '">
						
						<a href="#" class="upload_image_delete upload_images_item_delete_js"><i class="material-icons">delete</i></a>
					</label>
							<input type="text" name="images_images_ckfinder_alt[]" placeholder="Alt text" class="image-alt-input" value=" ' . $image['alt'] . '">

				</div>';
				}
			}

			$return .= '</div></div></div>';

			// Append JavaScript
			$return .= '
<script>
	function selectImagesFromCKFinder_' . $field_id . '() {
		CKFinder.popup({
			chooseFiles: true,
			onInit: function(finder) {
				finder.on("files:choose", function(evt) {
					const files = evt.data.files.models;
					const newUrls = files.map(file => file.getUrl());

					const previewWrapper = document.getElementById("' . $field_id . '_preview");

					// Get all existing image values
					const existingInputs = previewWrapper.querySelectorAll(\'input[name="images_' . @$f_opts['field_name'] . '[]"]\');
					const existingUrls = Array.from(existingInputs).map(input => input.value);

					// Combine and filter duplicates
					const allUrls = [...existingUrls, ...newUrls.filter(url => !existingUrls.includes(url))];

					// Optional: update the hidden JSON input if it exists
					const jsonInput = document.getElementById("' . $field_id . '_input");
					if (jsonInput) {
						jsonInput.value = JSON.stringify(allUrls);
					}

					// Add only new images visually
					newUrls.forEach(url => {
						if (!existingUrls.includes(url)) {
							const wrapper = document.createElement("div");
							wrapper.className = "upload_images_item upload_images_item_js";
							wrapper.innerHTML = \'<label class="upload_images_block upload_images_item_handle_js upload_image_show_control">\' +
								\'<div class="upload_image_narrow"><img src="\' + url + \'"></div>\' +
								\'<input type="hidden" name="images_' . @$f_opts['field_name'] . '[]" value="\' + url + \'">\'+
								\'<a href="#" class="upload_image_delete upload_images_item_delete_js"><i class="material-icons">delete</i></a>\' +
							\'</label> + <input type="text" name="images_images_ckfinder_alt[]" placeholder="Alt text" class="image-alt-input" value="">\';
							
							previewWrapper.appendChild(wrapper);
						}
					});
				});
			}
		});
	}
</script>';
		} else if (@$f_opts['type'] == 'photos') {
			// Images multiple (upload)
			$return .= '<div class="input-field-image form_input_item_js">';
			$return .= '<div class="input-field-image-label">';
			$return .= '<label for="' . $f_opts['id'] . '">' . $f_opts['label'] . '' . (($f_opts['required']) ? ' <span class="required">*</span>' : '') . '</label>';
			if (@$f_opts['max_width'] > 0 or @$f_opts['max_width'] > 0 or @$f_opts['max_width'] > 0) {
				$return .= ' ( ';
				$return .= ((@$f_opts['max_width'] > 0) ? 'max-width: ' . @$f_opts['max_width'] . ' ' : '');
				$return .= ((@$f_opts['max_height'] > 0) ? 'max-height: ' . @$f_opts['max_height'] . ' ' : '');
				$return .= ((@$f_opts['max_size'] > 0) ? 'max-size: ' . @$f_opts['max_size'] . 'kb ' : '');
				$return .= ')';
			}
			$return .= '</div>';

			$images = json_decode(@$value, true);

			if (correct_array($images)) {
				foreach ($images as $i_i => $i_v) {
					if (is_string($i_v)) {
						// ✅ Only trim if it's a string
						$i_v = trim($i_v);
						$images[$i_i] = $i_v;
					} elseif (is_array($i_v)) {
						// ✅ If it's an array, loop through its elements
						foreach ($i_v as $sub_key => $sub_value) {
							if (is_string($sub_value)) {
								$i_v[$sub_key] = trim($sub_value);
							}
						}
						$images[$i_i] = $i_v;
					}

					if (empty($images[$i_i])) {
						unset($images[$i_i]);
					}
				}
			}

			$return .= '
				<div class="upload_images_wrapper">
					<div class="upload_images_items upload_images_items_js images_choice_block_js" id="' . $f_opts['id'] . '" data-name="' . @$name . '">
						<div class="upload_images_item upload_images_item_no_sort_js">
							<a href="#" data-target="input_choice_modal" class="upload_images_block modal-trigger images_choice_link_js" data-images="0">
								<div class="upload_image_info">
									<i class="material-icons">collections</i>
								</div>
								<i class="upload_loading"></i>
							</a>
						</div>';
			if (correct_array($images)) {
				$images_counter = 1;
				foreach ($images as $image) {
					$return .= '
						<div class="upload_images_item upload_images_item_js" data-counter="' . $images_counter . '">
							<label class="upload_images_block upload_images_item_handle_js upload_image_show_control">
								<div class="upload_image_info">
									<i class="material-icons">collections</i>
								</div>
								<i class="upload_loading"></i>
								<div class="upload_image_narrow">
									<img src="' . $image . '">
								</div>
								<a href="#" class="upload_image_delete upload_images_item_delete_js"><i class="material-icons">delete</i></a>
								<input type="hidden" name="' . @$name . '[' . $images_counter++ . ']" value="' . $image . '">
							</label>
						</div>';
				}
			}
			$return .= '</div>';
			$return .= '</div>';
			$return .= '</div>';
		} else if (@$f_opts['type'] == 'img' and !@$f_opts['img_type']) {
			// Image single (upload)
			$return .= '<div class="input-field-image form_input_item_js">';
			$return .= '<div class="input-field-image-label">';
			$return .= '<label for="' . $f_opts['id'] . '">' . $f_opts['label'] . '' . (($f_opts['required']) ? ' <span class="required">*</span>' : '') . '</label>';
			if (@$f_opts['max_width'] > 0 or @$f_opts['max_width'] > 0 or @$f_opts['max_width'] > 0) {
				$return .= ' ( ';
				$return .= ((@$f_opts['max_width'] > 0) ? 'max-width: ' . @$f_opts['max_width'] . ' ' : '');
				$return .= ((@$f_opts['max_height'] > 0) ? 'max-height: ' . @$f_opts['max_height'] . ' ' : '');
				$return .= ((@$f_opts['max_size'] > 0) ? 'max-size: ' . @$f_opts['max_size'] . 'kb ' : '');
				$return .= ')';
			}
			$return .= '</div>';
			$img = '';
			if (
				!empty($value) and
				(
					(file_exists(htmlspecialchars(urldecode($_SERVER["DOCUMENT_ROOT"] . @$f_opts['path'] . 'small/' . $value))) and @$field['thumb'])
					or
					(file_exists(htmlspecialchars(urldecode($_SERVER["DOCUMENT_ROOT"] . @$f_opts['path'] . $value))))
				)
			) {
				$img = htmlspecialchars(@$f_opts['path'] . ((@$f_opts['thumb']) ? 'small/' : '') . $value);
			}

			$return .= '
				<div class="upload_images_wrapper">
					<label class="upload_images_block ' . ((!empty($value)) ? 'upload_image_show_control ' : '') . 'upload_image_js">
						<div class="upload_image_info">
							<i class="material-icons">insert_photo</i>
						</div>
						<div class="upload_image_narrow">
							<img src="' . $img . '" class="upload_image_img_js">
						</div>
						<a href="#" class="upload_image_delete upload_image_delete_js"><i class="material-icons">delete</i></a>
						<i class="upload_loading"></i>
						<input type="file" name="img_' . @$f_opts['field_name'] . '" class="upload_image_input_js" id="' . $f_opts['id'] . '" ' . (($f_opts['required_switch']) ? 'data-required="1"' : '') . (($f_opts['required']) ? ' required' : '') . '>
						<input type="checkbox" class="upload_image_delete_checkbox_js" name="delete_img_' . $f_opts['field_name'] . '" value="1">
					</label>
				</div>';
			$return .= '<div class="upload_images_alerts">';
			if ($CI->session->flashdata('img_' . $f_opts['field_name'] . '_upload_errors')) {
				$upload_errors = $CI->session->flashdata('img_' . $f_opts['field_name'] . '_upload_errors');
				$return .= '<div class="alert-info alert-danger">' . $upload_errors . '</div>';
			}
			$return .= '</div>';
			$return .= '</div>';
		} else if (@$f_opts['type'] == 'img') {
			// Image single (upload) OLD
			$return .= '<div class="form_input_item_js">';
			$return .= '<label for="' . $f_opts['id'] . '">' . $f_opts['label'] . '' . (($f_opts['required']) ? ' <span class="required">*</span>' : '');
			if (@$f_opts['max_width'] > 0 or @$f_opts['max_width'] > 0 or @$f_opts['max_width'] > 0) {
				$return .= ' ( ';
				$return .= ((@$f_opts['max_width'] > 0) ? 'max-width: ' . @$f_opts['max_width'] . ' ' : '');
				$return .= ((@$f_opts['max_height'] > 0) ? 'max-height: ' . @$f_opts['max_height'] . ' ' : '');
				$return .= ((@$f_opts['max_size'] > 0) ? 'max-size: ' . @$f_opts['max_size'] . 'kb ' : '');
				$return .= ')';
			}
			$return .= '</label>';
			if (
				!empty($f_opts['value']) and
				(
					(file_exists(htmlspecialchars(urldecode($_SERVER["DOCUMENT_ROOT"] . $f_opts['path'] . 'small/' . $f_opts['value']))) and @$f_opts['thumb'])
					or
					(file_exists(htmlspecialchars(urldecode($_SERVER["DOCUMENT_ROOT"] . $f_opts['path'] . $f_opts['value']))))
				)
			) {
				$f_opts['required'] = false;
			}
			//	$return .= '<input type="file" name="img_'.@$f_opts['field_name'].'" class="autocomplete'.(($f_opts['class'])?' '.$f_opts['class']:'').'" id="'.$f_opts['id'].'" placeholder="'.htmlspecialchars($f_opts['label']).'" '.(($f_opts['required_switch'])?'data-required="1"':'').(($f_opts['required'])?' required':'').'>';
			$return .= '
					<div class="file-field input-field">
						<div class="btn">
							<span>File</span>
							<input type="file" name="img_' . @$f_opts['field_name'] . '" class="autocomplete' . (($f_opts['class']) ? ' ' . $f_opts['class'] : '') . '" id="' . $f_opts['id'] . '" placeholder="' . htmlspecialchars($f_opts['label']) . '" ' . (($f_opts['required_switch']) ? 'data-required="1"' : '') . (($f_opts['required']) ? ' required' : '') . '>
						</div>
						<div class="file-path-wrapper">
							<input class="file-path validate" type="text" placeholder="Load new image">
						</div>
					</div>
				';
			if (
				!empty($value) and
				(
					(file_exists(htmlspecialchars(urldecode($_SERVER["DOCUMENT_ROOT"] . $f_opts['path'] . 'small/' . $value))) and @$field['thumb'])
					or
					(file_exists(htmlspecialchars(urldecode($_SERVER["DOCUMENT_ROOT"] . $f_opts['path'] . $value))))
				)
			) {
				$return .= '
						<div class="input_loaded_image_block">
							<div class="input_choice_images">
								<img src="' . htmlspecialchars($f_opts['path'] . ((@$f_opts['thumb']) ? 'small/' : '') . $value) . '">
							</div>
							<div class="switch">
								<label>
									<input type="checkbox" name="delete_img_' . $f_opts['field_name'] . '" value="1">
									<span class="lever"></span>
									Удалить
								</label>
							</div>
						</div>
					';
			}
			if ($CI->session->flashdata('img_' . $f_opts['field_name'] . '_upload_errors')) {
				$upload_errors = $CI->session->flashdata('img_' . $f_opts['field_name'] . '_upload_errors');
				$return .= '<div class="alert alert-danger">' . $upload_errors . '</div>';
			}
			$return .= '</div>';
		} else if (@$f_opts['type'] == 'textarea') {
			// Textarea
			if (@$f_opts['ckeditor']) {
				$return .= '<div class="input-field-editor form_input_item_js">';
				$return .= '<label for="' . $f_opts['id'] . '">' . @$f_opts['label'] . ((@$f_opts['required_label']) ? ' <span class="required">*</span>' : '') . '</label>';
				$return .= '<textarea id="' . $f_opts['id'] . '" class="' . ((!@$f_opts['ckeditor']) ? 'materialize-textarea ' : '') . @$f_opts['class'] . '" name="' . $name . '" ' . (($f_opts['required_switch']) ? 'data-required="1"' : '') . (($f_opts['required']) ? ' required' : '') . '>' . (($value != null) ? htmlspecialchars(@$value) : '') . '</textarea>';
				$return .= '</div>';

				$return .= '<script type="text/javascript">var editor_' . $f_opts['id'] . ' = CKEDITOR.replace(\'' . $f_opts['id'] . '\', {toolbar : \'General\'}); CKFinder.setupCKEditor(editor_' . $f_opts['id'] . ');</script>';
				// $return .= '<script type="text/javascript">ClassicEditor.create( document.querySelector("#'.$f_opts['id'].'") ).then( editor => {console.log(editor);}).catch( error => {console.error( error );});</script>';
			} else {
				$return .= '<div class="input-field form_input_item_js">';
				$return .= '<textarea id="' . $f_opts['id'] . '" class="materialize-textarea ' . @$f_opts['class'] . '" name="' . $name . '" ' . (($f_opts['required_switch']) ? 'data-required="1"' : '') . (($f_opts['required']) ? ' required' : '') . '>' . (($value != null) ? htmlspecialchars(@$value) : '') . '</textarea>';
				$return .= '<label for="' . $f_opts['id'] . '">' . @$f_opts['label'] . ((@$f_opts['required_label']) ? ' <span class="required">*</span>' : '') . '</label>';
				$return .= '</div>';
			}
		} else if (@$f_opts['type'] == 'content') {
			// Content
			@$GLOBALS['input_content_count']++;
			$f_opts['id'] = 'input_content_' . $GLOBALS['input_content_count'];

			if (correct_array(@$GLOBALS['newests_areas']) and empty($GLOBALS['newests_areas_line'])) {
				$GLOBALS['newests_areas_line'] = '';
				foreach ($GLOBALS['newests_areas'] as $f_opt) {
					$GLOBALS['newests_areas_line'] .= '<option value="' . @$f_opt['id'] . '">' . @$f_opt['name'] . '</option>';
				}
				$return .= '<script> var newests_areas_line = \'' . preg_replace('/\'/', '\'', @$GLOBALS['newests_areas_line']) . '\'; </script>';
			}

			if (correct_array(@$GLOBALS['news_types']) and empty($GLOBALS['news_types_line'])) {
				$GLOBALS['news_types_line'] = '';
				foreach ($GLOBALS['news_types'] as $f_opt) {
					$GLOBALS['news_types_line'] .= '<option value="' . @$f_opt['id'] . '">' . @$f_opt['name'] . '</option>';
				}
				$return .= '<script> var news_types_line = \'' . preg_replace('/\'/', '\'', @$GLOBALS['news_types_line']) . '\'; </script>';
			}

			if (correct_array(@$GLOBALS['events_types']) and empty($GLOBALS['events_types_line'])) {
				$GLOBALS['events_types_line'] = '';
				foreach ($GLOBALS['events_types'] as $f_opt) {
					$GLOBALS['events_types_line'] .= '<option value="' . @$f_opt['id'] . '">' . @$f_opt['name'] . '</option>';
				}
				$return .= '<script> var events_types_line = \'' . preg_replace('/\'/', '\'', @$GLOBALS['events_types_line']) . '\'; </script>';
			}

			$return .= '<script> var compositions_add_line = \'' . preg_replace('/\'/', '\'', '<div class="input-field-add"><a href="/' . $GLOBALS['admin_root_url'] . 'compositions/create" class="btn btn-simple btn-small" target="_blank">+ Composition</a> <a href="/' . $GLOBALS['admin_root_url'] . 'compositions_composers/create" class="btn btn-simple btn-small" target="_blank">+ Composer</a></div>') . '\'; </script>';

			$values = json_decode($value, true);
			$GLOBALS['input_content_types'] = array(
				'text'		=>	array('name' => 'Classic Block', 	'icon' => 'text_fields',	'alias' => 'text',	'has_textarea' => true),
				'images'	=>	array('name' => 'Images Block', 	'icon' => 'collections',	'alias' => 'images',	'has_images' => true),
				'chess'		=>	array('name' => 'Chess Block', 	'icon' => 'dashboard',	'alias' => 'chess',	'has_textarea' => true, 'has_images' => true),
				'event'		=>	array('name' => 'Event Block', 	'icon' => 'ballot',		'alias' => 'event',	'has_textarea' => true),
				'newests'	=>	array('name' => 'Items Block', 	'icon' => 'category',		'alias' => 'newests'),
				'cards'		=>	array('name' => 'Cards Block', 	'icon' => 'rectangle',	'alias' => 'cards'),
				'repertoire'		=>	array('name' => 'Repertoire', 	'icon' => 'view_list',	'alias' => 'repertoire', 'has_textarea' => true),
				'tabs'		=>	array('name' => 'Tabs', 	'icon' => 'view_column',	'alias' => 'tabs'),
				'html'		=>	array('name' => 'HTML', 	'icon' => 'code',	'alias' => 'html'),


				// 'repertoire' => array('name' => 'Repertoire', 'icon' => 'list', 'alias' => 'repertoire', 'has_textarea' => true, 'has_text' => true),

			);
			if (correct_array(@$f_opts['content_types'])) {
				$input_content_types = array();
				foreach ($f_opts['content_types'] as $ct_name) {
					if (isset($GLOBALS['input_content_types'][$ct_name])) {
						$input_content_types[$ct_name] = $GLOBALS['input_content_types'][$ct_name];
					}
					if ($ct_name == 'event') {
						$GLOBALS['ajax_select'] = true;
					}
				}
				$GLOBALS['input_content_types'] = $input_content_types;
			}

			$return .= '<div class="input-field-editor form_input_item_js">';
			$return .= '<label>' . @$f_opts['label'] . '</label>';

			$return .= '<div class="input-content-wrapper-js" data-field-name="' . $name . '" data-field-id="' . $f_opts['id'] . '" data-field-counter="' . ((correct_array($values)) ? count($values) : 0) . '">';
			$return .= '<div class="input-content-add-links">';
			if (correct_array(@$GLOBALS['input_content_types'])) {
				foreach (@$GLOBALS['input_content_types'] as $type) {
					$return .= '<a href="#" class="btn btn-small btn-simple input-content-add-js" data-type="' . @$type['alias'] . '" data-icon="' . @$type['icon'] . '"><i class="material-icons">add</i> <span>' . @$type['name'] . '</span> <i class="material-icons">' . @$type['icon'] . '</i></a>';
				}
			}
			$return .= '</div>';
			$return .= '<div class="input-content-tabs-block">';
			$return .= '<ul class="input-content-tabs input-content-tabs-js" id="' . $f_opts['id'] . '_tabs">';
			if (correct_array(@$values)) {
				foreach (@$values as $block_id => $block) {

					$block_snippet = !empty(@$block['name']) ? @$block['name'] : generateBlockName($block);

					$return .= '<li class="input-content-tab item_sort_js' . (($block_id == 1) ? ' active' : '') . '" data-block-id="' . $block_id . '">
									<div class="item_sort_inner item_sort_inner_js">
										<i class="material-icons item_sort_handle item_sort_handle_js">drag_indicator</i>
										<i class="material-icons">' . @$GLOBALS['input_content_types'][@$block['type']]['icon'] . '</i>
										<input type="text" name="' . $name . '[' . @$block_id . '][name]" value="' . $block_snippet . '">
										<input type="hidden" name="' . $name . '[' . @$block_id . '][type]" value="' . @$block['type'] . '">
										<input type="hidden" name="' . $name . '[' . @$block_id . '][sort_order]" class="item_sort_field_js" value="' . @$block['sort_order'] . '">
									</div>
									<a href="#" class="input-content-tabs-delete input-content-tabs-delete-js"><i class="material-icons">clear</i></a>
								</li>';
				}
			}
			$return .= '</ul>';
			$return .= '</div>';
			$return .= '<div class="input-content-items input-content-items-js">';
			if (correct_array(@$values)) {
				foreach (@$values as $block_id => $block) {
					$type = @$GLOBALS['input_content_types'][$block['type']];
					$return .= '<div class="input-content-item input-content-item-js" data-block-id="' . $block_id . '"' . (($block_id == 1) ? ' style="display:block"' : '') . '>';

					if (@$block['type'] == 'event') {
						$event_id = $f_opts['id'] . '-events-' . $block_id;

						$persons 			= false;
						$options_persons 	= '';
						$option_composition	= '';
						$events           = false;
						$options_events   = '';

						if (intval(@$block['compositions_id']) > 0) {
							$compositions_id = intval(@$block['compositions_id']);
							$table = 'compositions';
							if ($CI->db->table_exists(@$table . '_texts')) {
								$composition = $CI->autoload_model->get_items_lang(intval(@$GLOBALS['default_lang']['id']), $table, array('id' => $compositions_id));
							} else {
								$composition = $CI->autoload_model->get_items($table, array('id' => $compositions_id));
							}
							if ($composition) {
								$composition = $composition[0];
								$composers_id = intval(@$composition['composers_id']);
								$table = 'compositions_composers';
								if ($CI->db->table_exists(@$table . '_texts')) {
									$composer = $CI->autoload_model->get_items_lang(intval(@$GLOBALS['default_lang']['id']), $table, array('id' => $composers_id));
								} else {
									$composer = $CI->autoload_model->get_items($table, array('id' => $composers_id));
								}
								$composer = @$composer[0];
								$option_composition .= '<option value="' . @$composition['id'] . '" selected="selected">' . @$composition['name'] . ((!empty($composer['name'])) ? ' (' . $composer['name'] . ')' : '') . '</option>';
							}
						}

						if (!empty($block['persons'])) {
							$persons_ids = $block['persons'];
							$table = 'persons';
							if (correct_array($persons_ids)) {
								if ($CI->db->table_exists(@$table . '_texts')) {
									$persons = $CI->autoload_model->get_items_lang(intval(@$GLOBALS['default_lang']['id']), $table, array('id' => $persons_ids));
								} else {
									$persons = $CI->autoload_model->get_items($table, array('id' => $persons_ids));
								}
							}
						}

						if (correct_array($persons)) {
							$persons = $CI->autoload_model->reverse_array($persons);
							foreach ($persons_ids as $p_id) {
								if (isset($persons[$p_id])) {
									$options_persons .= '<option value="' . @$persons[$p_id]['id'] . '" selected="selected">' . @$persons[$p_id]['name'] . '</option>';
								}
							}
						}

						if (!empty($block['events'])) {
							$events_ids = $block['events'];
							$table = 'events';

							if (correct_array($events_ids)) {
								if ($CI->db->table_exists($table . '_texts')) {
									$events = $CI->autoload_model->get_items_lang((int)@$GLOBALS['default_lang']['id'], $table, ['id' => $events_ids]);
								} else {
									$events = $CI->autoload_model->get_items($table, ['id' => $events_ids]);
								}
							}
						}

						if (correct_array($events)) {
							$events = $CI->autoload_model->reverse_array($events); // Keep same order as selected
							foreach ($events_ids as $e_id) {
								if (isset($events[$e_id])) {
									$event = $events[$e_id];
									$event_name = htmlspecialchars($event['name']);

									// Format date
									$event_date = '';
									if (!empty($event['date']) && is_numeric($event['date'])) {
										$event_date = date('d.m.Y', (int) $event['date']);
									}

									// Get city/location
									$location = '';
									if (!empty($event['city'])) {
										$location = $event['city'];
									} elseif (!empty($event['location'])) {
										$location = $event['location'];
									}

									// Build label
									$label_parts = array_filter([$event_name, $event_date, $location]);
									$event_label = implode(' | ', $label_parts);

									$options_events .= '<option value="' . $event['id'] . '" selected="selected">' . $event_label . '</option>';
								}
							}
						}

						$return .= '<div class="input-field-checkbox">
								<label>
									<input type="checkbox" name="' . $name . '[' . @$block_id . '][intermission]" class="filled-in"' . ((@$block['intermission']) ? ' checked="checked"' : '') . '>
									<span></span>
									After intermission
								</label>
							</div>';
						$return .= '<div class="input-field">';
						$return .= '<select class="js-data-example-ajax select_2_simple select_2_js" id="' . $f_opts['id'] . '-events-compositions-' . $block_id . '" name="' . $name . '[' . @$block_id . '][compositions_id]" data-table="compositions" data-empty="1">' . @$option_composition . '</select>';
						$return .= '<label for="' . $f_opts['id'] . '-events-compositions-' . $block_id . '">Composition</label>';
						$return .= '<div class="input-field-add"><a href="/' . $GLOBALS['admin_root_url'] . 'compositions/create" class="btn btn-simple btn-small" target="_blank">+ Composition</a> <a href="/' . $GLOBALS['admin_root_url'] . 'compositions_composers/create" class="btn btn-simple btn-small" target="_blank">+ Composer</a></div>';
						$return .= '</div>';
						$return .= '<div class="input-field form_input_item_js">';
						$return .= '<input type="text" id="' . $f_opts['id'] . '-events-name-' . $block_id . '" class="autocomplete" name="' . $name . '[' . @$block_id . '][title]" ' . ((!empty($block['title'])) ? 'value="' . htmlspecialchars(@$block['title']) . '"' : '') . '>';
						$return .= '<label for="' . $f_opts['id'] . '-events-name-' . $block_id . '">Title</label>';
						$return .= '</div>';
						$return .= '<div class="input-field form_input_item_js">';
						$return .= '<input type="text" id="' . $f_opts['id'] . '-events-subname-' . $block_id . '" class="autocomplete" name="' . $name . '[' . @$block_id . '][subtitle]" ' . ((!empty($block['subtitle'])) ? 'value="' . htmlspecialchars(@$block['subtitle']) . '"' : '') . '>';
						$return .= '<label for="' . $f_opts['id'] . '-events-subname-' . $block_id . '">SubTitle</label>';
						$return .= '</div>';
						$return .= '<div class="input-field">';
						$return .= '<select class="js-data-example-ajax select_2_simple select_2_js select_2_multiple_js" id="' . $event_id . '" name="' . $name . '[' . @$block_id . '][persons][]" data-table="persons" data-empty="1" multiple>' . @$options_persons . '</select>';
						$return .= '<label for="' . $event_id . '">Persons</label>';
						$event_select_id = $f_opts['id'] . '-events-selector-' . $block_id;

						$return .= '<div class="input-field">';
						$return .= '<select class="js-data-example-ajax select_2_simple select_2_js select_2_multiple_js" id="' . $event_select_id . '" name="' . $name . '[' . @$block_id . '][events][]" data-table="events" data-empty="1" multiple>' . $options_events . '</select>';
						$return .= '<label for="' . $event_select_id . '">Related events</label>';
						$return .= '</div>';
						$return .= '</div>';
					} else if (@$block['type'] == 'newests') {
						$newests_id = $f_opts['id'] . '-newests-' . $block_id;
						$return .= '<div class="input-field form_input_item_js">';
						$return .= '<input type="text" id="' . $f_opts['id'] . '-newests-name-' . $block_id . '" class="autocomplete" name="' . $name . '[' . @$block_id . '][title]" ' . ((!empty($block['title'])) ? 'value="' . htmlspecialchars(@$block['title']) . '"' : '') . '>';
						$return .= '<label for="' . $f_opts['id'] . '-newests-name-' . $block_id . '">Title</label>';
						$return .= '</div>';
						$GLOBALS['materialize_select'] = true;
						$return .= '<div class="input-field form_input_item_js">';
						$return .= '<select class="autocomplete materialize_select_js newests_area_js" id="' . $f_opts['id'] . '-newests-area-' . $block_id . '" name="' . $name . '[' . @$block_id . '][area]">';
						if (!@$f_opts['null_option']) {
							$return .= '<option>' . @$f_opts['null_option_name'] . '</option>';
						}
						if (correct_array(@$GLOBALS['newests_areas'])) {
							foreach ($GLOBALS['newests_areas'] as $f_opt) {
								$return .= '<option value="' . @$f_opt['id'] . '"' . ((@$block['area'] == @$f_opt['id']) ? ' selected' : '') . '>' . @$f_opt['name'] . '</option>';
							}
						}
						$return .= '</select>';
						$return .= '<label for="' . $f_opts['id'] . '-newests-area-' . $block_id . '">' . @$f_opts['label'] . '</label>';
						$return .= '</div>';
						$return .= '<div class="input-field form_input_item_js newests_type_js newests_news_type_js"' . ((@$block['area'] != 'news') ? ' style="display:none;"' : '') . '>';
						$return .= '<select class="autocomplete materialize_select_js ' . @$f_opts['class'] . '" id="' . $f_opts['id'] . '-newests-news-type-' . $block_id . '" name="' . $name . '[' . @$block_id . '][news_type]">';
						$return .= '<option></option>';
						if (correct_array(@$GLOBALS['news_types'])) {
							foreach ($GLOBALS['news_types'] as $f_opt) {
								$return .= '<option value="' . @$f_opt['id'] . '"' . ((@$block['news_type'] == @$f_opt['id']) ? ' selected' : '') . '>' . @$f_opt['name'] . '</option>';
							}
						}
						$return .= '</select>';
						$return .= '<label for="' . $f_opts['id'] . '-newests-news-type-' . $block_id . '">News (type)</label>';
						$return .= '</div>';
						$return .= '<div class="input-field form_input_item_js newests_type_js newests_events_type_js"' . ((@$block['area'] != 'events') ? ' style="display:none;"' : '') . '>';
						$return .= '<select class="autocomplete materialize_select_js ' . @$f_opts['class'] . '" id="' . $f_opts['id'] . '-newests-events-type-' . $block_id . '" name="' . $name . '[' . @$block_id . '][events_type]">';
						$return .= '<option></option>';
						if (correct_array(@$GLOBALS['events_types'])) {
							foreach ($GLOBALS['events_types'] as $f_opt) {
								$return .= '<option value="' . @$f_opt['id'] . '"' . ((@$block['events_type'] == @$f_opt['id']) ? ' selected' : '') . '>' . @$f_opt['name'] . '</option>';
							}
						}
						$return .= '</select>';
						$return .= '<label for="' . $f_opts['id'] . '-newests-events-type-' . $block_id . '">Events (type)</label>';
						$return .= '</div>';
						$return .= '<div class="input-field form_input_item_js">';
						$return .= '<input type="text" id="' . $f_opts['id'] . '-newests-number-' . $block_id . '" class="autocomplete" name="' . $name . '[' . @$block_id . '][number]" ' . ((!empty($block['number'])) ? 'value="' . htmlspecialchars(@$block['number']) . '"' : '') . '>';
						$return .= '<label for="' . $f_opts['id'] . '-newests-number-' . $block_id . '">Number (1-12, default: 6)</label>';
						$return .= '</div>';
					} else if (@$block['type'] == 'cards') {
						$return .= '<div class="content-cards-items-wrapper-js">';
						$return .= '<div class="input-field form_input_item_js">';
						$return .= '<input type="text" id="' . $f_opts['id'] . '-cards-name-' . $block_id . '" class="autocomplete" name="' . $name . '[' . @$block_id . '][title]" ' . ((!empty($block['title'])) ? 'value="' . htmlspecialchars(@$block['title']) . '"' : '') . '>';
						$return .= '<label for="' . $f_opts['id'] . '-cards-name-' . $block_id . '">Title</label>';
						$return .= '</div>';
						$return .= '<div class="input-content-cards-items content-cards-items-js" data-counter="' . ((correct_array(@$block['items'])) ? count(@$block['items']) : 0) . '">';
						if (correct_array(@$block['items'])) {
							$card_i = 0;
							foreach ($block['items'] as $card) {
								$card_i++;
								$card_image = $card['image'];
								$card_file 	= $card['file'];
								if (!empty($card_image) and file_exists(urldecode($_SERVER["DOCUMENT_ROOT"] . @$card_image))) {
									$card_image	= htmlspecialchars($card_image);
								} else {
									$card_image	= false;
								}
								if (!empty($card_file) and file_exists(urldecode($_SERVER["DOCUMENT_ROOT"] . @$card_file))) {
									$card_file	= htmlspecialchars($card_file);
								} else {
									$card_file	= false;
								}

								$return .= '<div class="content-cards-item content-cards-item-js">';
								$return .= '<a href="#" class="content-cards-item-delete content-cards-item-delete-js"><i class="material-icons">clear</i> <span>Delete</span></a>';
								$return .= '<div class="input-field form_input_item_js">';
								$return .= '<input type="text" id="' . $f_opts['id'] . '-cards-items-title-' . $block_id . '-' . $card_i . '" class="autocomplete" name="' . $name . '[' . @$block_id . '][items][' . $card_i . '][name]" ' . ((!empty($card['name'])) ? 'value="' . htmlspecialchars(@$card['name']) . '"' : '') . '>';
								$return .= '<label for="' . $f_opts['id'] . '-cards-items-title-' . $block_id . '-' . $card_i . '">Name</label>';
								$return .= '</div>';
								$return .= '<div class="input_choice_wrapper form_input_item_js input_choice_block_js" data-type="image">';
								$return .= '<div class="input_choice">';
								$return .= '<div class="input_choice_buttons">';
								$return .= '<a href="#' . $f_opts['id'] . '-cards-items-image-' . $block_id . '-' . $card_i . '" id="' . $f_opts['id'] . '-cards-items-image-link-' . $block_id . '-' . $card_i . '" data-target="input_choice_modal" class="btn btn-simple modal-trigger input_choice_link_js"><i class="material-icons">folder</i></a>';
								$return .= '</div>';
								$return .= '<div class="input_choice_input">';
								$return .= '<div class="input-field input-field-narrow">';
								$return .= '<input type="text" id="' . $f_opts['id'] . '-cards-items-image-' . $block_id . '-' . $card_i . '" class="autocomplete input_choice_input_js" name="' . $name . '[' . @$block_id . '][items][' . $card_i . '][image]" data-path="" ' . ((!empty($card['image'])) ? 'value="' . htmlspecialchars(@$card['image']) . '"' : '') . '>';
								$return .= '<label for="' . $f_opts['id'] . '-cards-items-image-' . $block_id . '-' . $card_i . '">Image</label>';
								$return .= '</div>';
								$return .= '</div>';
								$return .= '<div class="input_choice_buttons">';
								$return .= '<a href="#" class="btn btn-danger input_choice_clear input_choice_clear_js"><i class="material-icons">delete</i></a>';
								$return .= '</div>';
								$return .= '</div>';
								$return .= '<div class="input_choice_images input_choice_image_js">';
								if ($card_image) {
									$return .= '<img src="' . htmlspecialchars($card_image) . '">';
								}
								$return .= '</div>';
								$return .= '</div>';
								$return .= '<div class="input-field form_input_item_js">';
								$return .= '<input type="text" id="' . $f_opts['id'] . '-cards-items-info-' . $block_id . '-' . $card_i . '" class="autocomplete" name="' . $name . '[' . @$block_id . '][items][' . $card_i . '][info]" ' . ((!empty($card['info'])) ? 'value="' . htmlspecialchars(@$card['info']) . '"' : '') . '>';
								$return .= '<label for="' . $f_opts['id'] . '-cards-items-info-' . $block_id . '-' . $card_i . '">Info</label>';
								$return .= '</div>';
								$return .= '<div class="input-field form_input_item_js">';
								$return .= '<input type="text" id="' . $f_opts['id'] . '-cards-items-link-' . $block_id . '-' . $card_i . '" class="autocomplete" name="' . $name . '[' . @$block_id . '][items][' . $card_i . '][link]" ' . ((!empty($card['link'])) ? 'value="' . htmlspecialchars(@$card['link']) . '"' : '') . '>';
								$return .= '<label for="' . $f_opts['id'] . '-cards-items-link-' . $block_id . '-' . $card_i . '">Link</label>';
								$return .= '</div>';
								$return .= '<div class="input_choice_wrapper form_input_item_js input_choice_block_js" data-type="file">';
								$return .= '<div class="input_choice">';
								$return .= '<div class="input_choice_buttons">';
								$return .= '<a href="#' . $f_opts['id'] . '-cards-items-file-' . $block_id . '-' . $card_i . '" id="' . $f_opts['id'] . '-cards-items-file-link-' . $block_id . '-' . $card_i . '" data-target="input_choice_modal" class="btn btn-simple modal-trigger input_choice_link_js"><i class="material-icons">folder</i></a>';
								$return .= '</div>';
								$return .= '<div class="input_choice_input">';
								$return .= '<div class="input-field input-field-narrow">';
								$return .= '<input type="text" id="' . $f_opts['id'] . '-cards-items-file-' . $block_id . '-' . $card_i . '" class="autocomplete input_choice_input_js" name="' . $name . '[' . @$block_id . '][items][' . $card_i . '][file]" data-path="" ' . ((!empty($card['file'])) ? 'value="' . htmlspecialchars(@$card['file']) . '"' : '') . '>';
								$return .= '<label for="' . $f_opts['id'] . '-cards-items-file-' . $block_id . '-' . $card_i . '">file</label>';
								$return .= '</div>';
								$return .= '</div>';
								$return .= '<div class="input_choice_buttons">';
								$return .= '<a href="#" class="btn btn-danger input_choice_clear input_choice_clear_js"><i class="material-icons">delete</i></a>';
								$return .= '</div>';
								$return .= '</div>';
								$return .= '<div class="input_choice_files input_choice_file_js">';
								if ($card_file) {
									$return .= '<a href="' . htmlspecialchars($card_file) . '" target="_blank" class="btn btn-simple"><i class="material-icons">link</i></a>';
								}
								$return .= '</div>';
								$return .= '</div>';
								$return .= '<div class="input-field form_input_item_js">';
								$return .= '<input type="text" id="' . $f_opts['id'] . '-cards-items-button-' . $block_id . '-' . $card_i . '" class="autocomplete" name="' . $name . '[' . @$block_id . '][items][' . $card_i . '][button]" ' . ((!empty($card['button'])) ? 'value="' . htmlspecialchars(@$card['button']) . '"' : '') . '>';
								$return .= '<label for="' . $f_opts['id'] . '-cards-items-button-' . $block_id . '-' . $card_i . '">Button</label>';
								$return .= '</div>';
								$return .= '</div>';
							}
						}
						$return .= '</div>';
						$return .= '<a href="#" class="btn btn-simple btn-small content-cards-items-add-js" data-name="' . $name . '[' . @$block_id . ']" data-field-counter="' . @$block_id . '">';
						$return .= '<i class="material-icons">add</i> <span>Add Card</span> <i class="material-icons">rectangle</i>';
						$return .= '</a>';
						$return .= '</div>';
					} else if (@$block['type'] == 'repertoire') {
						$return .= '<div class="input-field form_input_item_js">';
						$return .= '<input type="text" id="' . $f_opts['id'] . '-repertoire-title-' . $block_id . '" class="autocomplete" name="' . $name . '[' . @$block_id . '][title]" ' . ((!empty($block['title'])) ? 'value="' . htmlspecialchars(@$block['title']) . '"' : '') . '>';
						$return .= '<label for="' . $f_opts['id'] . '-repertoire-title-' . $block_id . '">Title</label>';
						$return .= '</div>';
					} else if (@$block['type'] == 'tabs') {
						$return .= render_tabs_block($block, $block_id, $f_opts, $name);
					}
					if (@$type['has_textarea']) {
						$return .= '<div class="input-field-editor">';
						$return .= '<textarea id="" class="input-content-textarea-js" name="' . $name . '[' . @$block_id . '][text]">' . ((!empty($block['text'])) ? htmlspecialchars(@$block['text']) : '') . '</textarea>';
						$return .= '</div>';
					}
					if (@$type['has_images']) {
						@$GLOBALS['input_content_images_count']++;
						$images 		= @$block['images'];
						$videos 		= @$block['images_videos'];
						$videos_source 	= @$block['images_videos_source'];
						$images_alt       = @$block['images_alt_text'];
						if (correct_array($images)) {
							foreach ($images as $i_i => $i_v) {
								$i_v = trim($i_v);
								$images[$i_i] = $i_v;
							}
						}

						$return .= '
							<div class="upload_images_wrapper">
								<div class="upload_images_items upload_images_items_js images_choice_block_js" id="input-content-photos-' . @$GLOBALS['input_content_images_count'] . '" data-checkbox="3D" data-name="' . $name . '[' . @$block_id . ']" data-name-video-link="1" data-name-video="1">
									<div class="upload_images_item upload_images_item_no_sort_js">
										<a href="#" data-target="input_choice_modal" class="upload_images_block modal-trigger images_choice_link_js" data-images="1">
											<div class="upload_image_info">
												<i class="material-icons">collections</i>
											</div>
											<i class="upload_loading"></i>
										</a>
										<div class="upload_images_item_bottom">';
						if (@$block['type'] == 'chess') {
							$return .=  '<div class="upload_images_item_align">
												<label>
													<input type="radio" name="' . $name . '[' . @$block_id . '][align]" value=""' . ((empty(@$block['align'])) ? ' checked' : '') . '>
													<i class="material-icons">format_align_center</i>
												</label>
												<label>
													<input type="radio" name="' . $name . '[' . @$block_id . '][align]" value="left" ' . ((@$block['align'] == 'left') ? ' checked' : '') . '>
													<i class="material-icons">format_align_left</i>
												</label>
												<label>
													<input type="radio" name="' . $name . '[' . @$block_id . '][align]" value="right"' . ((@$block['align'] == 'right') ? ' checked' : '') . '>
													<i class="material-icons">format_align_right</i>
												</label>
											</div>';
						} else {
							$return .=  '<div class="upload_images_item_align">
												<label>
													<input type="radio" name="' . $name . '[' . @$block_id . '][scheme]" value=""' . ((empty(@$block['scheme'])) ? ' checked' : '') . '>
													<i class="material-icons">photo_library</i>
												</label>
												<label>
													<input type="radio" name="' . $name . '[' . @$block_id . '][scheme]" value="gallery"' . ((@$block['scheme'] == 'gallery') ? ' checked' : '') . '>
													<i class="material-icons">dashboard</i>
												</label>
											</div>';
						}
						$return .=  '<a href="#" class="btn btn-simple btn-block images_choice_link_video_add_js">Add Source</a>
										</div>
									</div>';
						if (correct_array($images)) {
							$images_counter = 1;
							foreach ($images as $i_i => $image) {
								$i_type = 'image';

								if (preg_match_all('/^https\:\/\/.*\.lottiefiles\.com\/.*/', @$videos[$i_i], $q_m)) {
									$i_type = 'lottie';
								}

								$return .= '
									<div class="upload_images_item upload_images_item_js" data-counter="' . $images_counter . '">
										' . ((!isset($videos_source[$i_i])) ? '<label class="upload_image_checkbox"><input type="checkbox" class="filled-in upload_images_item_checkbox_js" name="' . $name . '[' . @$block_id . '][tridi][' . $images_counter . ']" value="1"' . ((@$block['tridi'][$i_i]) ? ' checked' : '') . '><span></span>3D</label>' : '') . '
										<label' . ((isset($videos_source[$i_i])) ? ' for="input-content-photos-' . @$GLOBALS['input_content_images_count'] . '-' . $images_counter . '"' : '') . ' class="upload_images_block upload_images_item_handle_js upload_image_show_control">
											<div class="upload_image_info">
												' . ((isset($videos_source[$i_i])) ? '<i class="material-icons">play_circle</i>' : '<i class="material-icons">collections</i>') . '
											</div>
											<i class="upload_loading"></i>
											<div class="upload_image_narrow">
												' . (($i_type == 'lottie') ? '<lottie-player src="' . $videos[$i_i] . '" background="#ffffff" speed="1" loop autoplay></lottie-player>' : '') . '
												<img src="' . (($i_type == 'image') ? $image : '') . '">
											</div>
											<a href="#" class="upload_image_delete upload_images_item_delete_js"><i class="material-icons">delete</i></a>
											<input type="hidden" ' . ((isset($videos_source[$i_i])) ? ' class="images_choice_image_link_js"' : '') . ' name="' . $name . '[' . @$block_id . '][images][' . $images_counter . ']" value="' . $image . '">
										</label>
										<div class="input-field"' . ((!isset($videos_source[$i_i]) and @$block['tridi'][$i_i]) ? ' style="display:none;"' : '') . '>
											' . ((isset($videos_source[$i_i])) ? '<input type="hidden" class="autocomplete images_choice_code_video_js" name="' . $name . '[' . @$block_id . '][images_videos_source][' . $images_counter . ']" value="' . @$videos_source[$i_i] . '">' : '') . '
											<input type="text" id="input-content-photos-' . @$GLOBALS['input_content_images_count'] . '-' . $images_counter . '" class="autocomplete' . ((isset($videos_source[$i_i])) ? ' images_choice_link_video_js' : '') . '" name="' . $name . '[' . @$block_id . '][images_videos][' . $images_counter . ']" value="' . @$videos[$i_i] . '">
											<label for="input-content-photos-' . @$GLOBALS['input_content_images_count'] . '-' . $images_counter . '">Source link</label>
										</div>

										      <div class="input-field"' .  '>
                                           ' .  '
                                           <input type="text" id="input-content-photos-alt-' . @$GLOBALS['input_content_images_count'] . '-' . $images_counter . '" class="' . '" name="' . $name . '[' . @$block_id . '][images_alt_text][' . $images_counter . ']" value="' . @$images_alt[$i_i] . '">
                                           <label for="input-content-photos-alt-' . @$GLOBALS['input_content_images_count'] . '-' . $images_counter . '">Alt text</label>
                                       </div>

									</div>';
								$images_counter++;
							}
						}
						$return .= '</div>';
						$return .= '</div>';
					}

					$return .= '<div class="input-field form_input_item_js">';
					$return .= '<input type="text" id="' . $f_opts['id'] . '-class-' . $block_id . '" class="autocomplete" name="' . $name . '[' . @$block_id . '][class]" ' . ((!empty($block['class'])) ? 'value="' . htmlspecialchars(@$block['class']) . '"' : '') . '>';
					$return .= '<label for="' . $f_opts['id'] . '-class-' . $block_id . '">Class css</label>';
					$return .= '</div>';

					$return .= '</div>';
				}
			}
			$return .= '</div>';
			$return .= '</div>';
			$return .= '</div>';
			//	$return .= '<script type="text/javascript">var editor_'.$f_opts['id'].' = CKEDITOR.replace(\''.$f_opts['id'].'\', {toolbar : \'General\'}); CKFinder.setupCKEditor(editor_'.$f_opts['id'].');</script>';
		} else if (@$f_opts['type'] == 'datetime' or @$f_opts['type'] == 'date') {
			// Date
			$f_opts['date_format'] 	= '';

			$autocomplete = '';
			if (@$f_opts['autocomplete_off']) {
				$autocomplete = ' autocomplete="off"';
			}
			$type 			= '';
			$value_input 	= '';
			if (@$f_opts['type'] == 'date') {

				$type = 'datepicker';
				$f_opts['class'] 		= @$f_opts['class'] . ' datepicker_js';
			} else if (@$f_opts['type'] == 'datetime') {
				$type = 'datetime_picker';
				$f_opts['class'] 		= @$f_opts['class'] . ' datetime_picker_js';
				$value = ((is_numeric(@$value) and @$value > 0) ? date('d.m.Y H:i', $value) : null);
			} else if (@$f_opts['type'] == 'time') {
				// var_dump($f_opts['type']);
				// exit;
				$type = 'time_picker';
				$f_opts['class'] = @$f_opts['class'] . ' time_picker_js';
				$value = ((is_numeric(@$value) && @$value > 0) ? date('H:i', $value) : @$value);
			} else {
				$value = '';
			}

			$return .= '<div class="input_choice form_input_item_js ' . $type . '_block_js">';
			$return .= '<div class="input_choice_buttons">';
			$return .= '<a href="#" class="btn btn-simple ' . $type . '_show_js"><i class="material-icons">calendar_month</i></a>';
			$return .= '</div>';
			$return .= '<div class="input_choice_input">';
			$return .= '<div class="input-field">';
			$return .= '<input type="text" id="' . $f_opts['id'] . '" class="autocomplete ' . @$f_opts['class'] . '" name="' . $name . '" ' . (($value != null) ? 'value="' . @$value . '"' : '') . $autocomplete . (($f_opts['required_switch']) ? 'data-required="1"' : '') . (($f_opts['required']) ? ' required' : '') . '>';
			$return .= '<label for="' . $f_opts['id'] . '">' . @$f_opts['label'] . ((@$f_opts['required_label']) ? ' <span class="required">*</span>' : '') . '</label>';
			$return .= '</div>';
			$return .= '</div>';
			$return .= '</div>';
		} else if (@$f_opts['type'] == 'inc__time') {



			$type = 'time_picker';
			$f_opts['class'] = @$f_opts['class'] . ' time_picker_js';


			$rawValue = $value; // original

			$formattedValue = '';
			$timeFormat = $GLOBALS['settings']['inc_time_format__admin'] ?? 'H:i';

			if (!empty($rawValue)) {
				if (is_numeric($rawValue) && $rawValue > 0) {
					$timestamp = $rawValue;
				} else {
					$timestamp = strtotime($rawValue);
				}

				if ($timestamp !== false) {
					$formattedValue = date($timeFormat, $timestamp);
				} else {
					$formattedValue = $rawValue;
				}
			}

			$return .= '<div class="form_input_item_js">';
			$return .= '<div class="input_choice form_input_item_js time_picker_block_js">';
			$return .= '<div class="input_choice_buttons">';
			$return .= '<a href="#" class="btn btn-simple time_picker_show_js"><i class="material-icons">schedule</i></a>'; // ⏰ icon here
			$return .= '</div>';
			$return .= '<div class="input_choice_input">';
			$return .= '<div class="input-field">';
			$return .= '<input type="text" id="' . $f_opts['id'] . '" class="' . @$f_opts['class'] . '" name="' . $name . '" ' .
				(!empty($formattedValue) ? 'value="' . $formattedValue . '"' : '') . '>';
			$return .= '<label for="' . $f_opts['id'] . '">' . @$f_opts['label'] . ((@$f_opts['required_label']) ? ' <span class="required">*</span>' : '') . '</label>';
			$return .= '</div>';
			$return .= '</div>'; // .input_choice_input
			$return .= '</div>'; // .input_choice
			$return .= '</div>'; // .form_input_item_js
		} else {
			// Simple
			$input_type = 'text';
			if (@$f_opts['type'] == 'password') {
				$input_type = 'password';
			}
			$autocomplete = '';
			if (@$f_opts['autocomplete_off']) {
				$autocomplete = ' autocomplete="off"';
			}
			$return .= '<div class="input-field form_input_item_js">';
			$return .= '<input type="' . $input_type . '" id="' . $f_opts['id'] . '" class="autocomplete ' . @$f_opts['class'] . '" ' . @$f_opts['date_format'] . ' name="' . $name . '" ' . (($value != null) ? 'value="' . htmlspecialchars(@$value) . '"' : '') . $autocomplete . (($f_opts['required_switch']) ? 'data-required="1"' : '') . (($f_opts['required']) ? ' required' : '') . '>';
			$return .= '<label for="' . $f_opts['id'] . '">' . @$f_opts['label'] . ((@$f_opts['required_label']) ? ' <span class="required">*</span>' : '') . '</label>';
			$return .= '</div>';
		}
		return $return;
	}
}
