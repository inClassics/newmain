									<tr data-id="<?= $item['id']; ?>" role="row" class="item_sort_js">
										<?php if (@$this->sortable and @$this->privileges['edit']) { ?>
											<td class="dataTables-checkbox-column">
												<span class="material-icons item_sort_handle item_sort_handle_js">drag_indicator</span>
												</th>
											<?php } ?>
											<?php if (@$this->group_actions and @$this->privileges['edit']) { ?>
											<td class=" dataTables-checkbox-column">
												<label>
													<input class="filled-in item_checkbox_js" type="checkbox" name="items[<?= $item['id']; ?>]" value="<?= $item['id']; ?>"><span></span>
												</label>
											</td>
										<?php } ?>
										<td class="text-center">
											<?php if (@$this->privileges['edit']) { ?>
												<a href="/<?= @$GLOBALS['admin_root_url']; ?><?= $unit; ?>/edit/<?= $item['id'] ?>" target="_blank" class="item_edit_link">
												<?php } ?>
												<?= $item['id']; ?>
												<?php if (@$this->privileges['edit']) { ?>
												</a>
											<?php } ?>
										</td>
										<?php
										if (@$this->multi_language == true and count(@$this->fields_lang) > 0) {
											foreach ($this->fields_lang as $field_name => $field_array) {
												if (@$field_array['table_show'] == true) {
													if (@$field_array['type'] == 'select') {
														if (@$field_array['switch_select'] == true) {
															echo '
															<td>
																<select name="' . $field_name . '" class="materialize_select_js item_switch_info_js" data-field="' . $field_name . '" data-id="' . $item['id'] . '">
																<option></option>
															';
															foreach ($field_array['options'] as $f_id => $f_option) {
																echo '<option value="' . $f_option['id'] . '"' . ((@$f_option['id'] == @$item[$field_name]) ? ' selected' : '') . '>' . $f_option['name'] . '</option>';
															}
															echo '
																</select>
															</td>';
														} else {
															echo '<td>' . @$field_array['options'][@$item[$field_name]]['name'] . '</td>';
														}
													} else if ($field_array['type'] == 'datetime') {
														echo '  <td>' . date('d.m.Y H:i', $item[$field_name]) . '</td>';
													} else if ($field_array['type'] == 'image') {
														echo '  <td>
																	<a href="' . $item[$field_name] . '" class="fancybox">
																		<img src="' . $item[$field_name] . '" style="max-width:150px">
																	</a>
																</td>';
													} else if ($field_array['type'] == 'file') {
														echo '  <td>
																	<a href="' . $item[$field_name] . '" target="_blank">
																		' . $item[$field_name] . '
																	</a>
																</td>';
													} else {
														echo '<td>' . @$item[$field_name] . '</td>';
													}
												}
											}
										}
										foreach ($this->fields as $field_name => $field_array) {
											if (@$field_array['table_show'] == true) {
												if (@$field_array['type'] == 'select') {
													if (@$field_array['switch_select'] == true) {
														echo '
														<td>
															<select name="' . $field_name . '" class="materialize_select_js item_switch_info_js" data-field="' . $field_name . '" data-id="' . $item['id'] . '">
															<option></option>
														';
														foreach ($field_array['options'] as $f_id => $f_option) {
															echo '<option value="' . $f_option['id'] . '"' . ((@$f_option['id'] == @$item[$field_name]) ? ' selected' : '') . '>' . $f_option['name'] . '</option>';
														}
														echo '
															</select>
														</td>';
													} else {
														echo '<td>' . @$field_array['options'][@$item[$field_name]]['name'] . '</td>';
													}
												} else if ($field_array['type'] == 'datetime') {
													echo '  <td>' . date('d.m.Y H:i', $item[$field_name]) . '</td>';
												} else if ($field_array['type'] == 'image') {
													echo '  <td>
																<a href="' . $item[$field_name] . '" class="fancybox">
																	<img src="' . $item[$field_name] . '" style="max-width:150px">
																</a>
															</td>';
												} else if ($field_array['type'] == 'file') {
													echo '  <td>
																<a href="' . $item[$field_name] . '" target="_blank">
																	' . $item[$field_name] . '
																</a>
															</td>';
												} else if ($field_array['type'] == 'date') {
													echo '  <td>' . date('d.m.Y', ($item[$field_name])) . '</td>';
												} else {
													echo '<td>' . @$item[$field_name] . '</td>';
												}
											}
										}
										?>
										<?php if ($this->multi_language) { ?>
											<th class="dataTables-checkbox-column text-center" width="40px">
												<?php
												if (count(@$item['langs']) != count(@$this->langs)) {
													foreach ($this->langs as $lang) {
														if (@$item['langs'][$lang['id']]) {
															echo '<div><img src="' . $lang['image'] . '" class="table_lang_image_small" title="' . $lang['name'] . '"></div>';
														}
													}
												} else {
													echo '<i class="material-icons">language</i>';
												}
												?>
											</th>
										<?php } ?>
										<?php if (@$this->privileges['edit']) { ?>
											<td class="text-center">
												<a href="/<?= @$GLOBALS['admin_root_url']; ?><?= $unit; ?>/edit/<?= $item['id'] ?>" target="_blank" class="item_edit_link">
													<span class="material-icons">edit</span>
												</a>
											</td>
										<?php } ?>

										<?php if (@$this->privileges['create'] and @$this->copy_item) { ?>
											<td class="text-center">
												<a href="/<?= @$GLOBALS['admin_root_url']; ?><?= $unit; ?>/copy/<?= $item['id'] ?>" class="item_edit_link item_copy_js" data-q="<?= @$this->lang->line('adm_table_copy'); ?>?">
													<span class="material-icons">content_copy</span>
												</a>
											</td>
										<?php } ?>

										<?php if (@$this->general_fields['status'] and @$this->privileges['edit']) { ?>
											<td class="text-center">
												<div class="switch">
													<label>
														<input type="checkbox" class="item_switch_js" data-field="status" data-id="<?= $item['id']; ?>" <?= (($item['status'] == 1) ? ' checked' : ''); ?>>
														<span class="lever"></span>
													</label>
												</div>
											</td>
										<?php } ?>
										<?php if (is_array(@$this->switch_info) and count(@$this->switch_info) > 0 and @$this->privileges['edit']) { ?>
											<?php foreach ($this->switch_info as $switch_field => $switch_name) { ?>
												<td class="text-center">
													<div class="switch">
														<label>
															<input type="checkbox" class="item_switch_js" data-field="<?= @$switch_field; ?>" data-id="<?= $item['id']; ?>" <?= ((@$item[$switch_field] == 1) ? ' checked' : ''); ?>>
															<span class="lever"></span>
														</label>
													</div>
												</td>
											<?php } ?>
										<?php } ?>

										<?php if (@$this->privileges['delete']) { ?>
											<td class="text-center">
												<a href="/<?= @$GLOBALS['admin_root_url']; ?><?= $unit; ?>/delete/<?= $item['id'] ?>" class="item_delete_link item_delete_js" data-q="<?= @$this->lang->line('adm_table_del'); ?>?">
													<span class="material-icons">delete</span>
												</a>
											</td>
										<?php } ?>
									</tr>