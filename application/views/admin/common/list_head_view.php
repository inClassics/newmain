												<?php if (@$this->sortable and @$this->privileges['edit']) { ?>
													<th class="dataTables-checkbox-column sorting_disabled" rowspan="1" colspan="1" style="width:30px; !important"><i class="material-icons item_sort_icon">shuffle</i></th>
												<?php } ?>
												<?php if (@$this->group_actions and @$this->privileges['edit']) { ?>
													<th class="dataTables-checkbox-column sorting_disabled" style="width: 30px;" aria-label="">
														<label><input class="filled-in select-all check_all_js" name="check_all" value="1" type="checkbox"><span></span></label>
													</th>
												<?php } ?>
												<th class="text-center sorting" tabindex="0" style="width: 40px;">ID</th>
												<?php
												if (count(@$this->fields_lang) > 0) {
													foreach ($this->fields_lang as $field_name => $field_array) {
														if (@$field_array['table_show'] == true) {
															echo '<th class="sorting" aria-controls="table-custom-elements" rowspan="1" colspan="1">' . @$field_array['label'] . '</th>';
														}
													}
												}
												foreach ($this->fields as $field_name => $field_array) {
													if (@$field_array['table_show'] == true) {
														echo '<th class="sorting" aria-controls="table-custom-elements" rowspan="1" colspan="1">' . @$field_array['label'] . '</th>';
													}
												}
												?>
												<?php if ($this->multi_language) { ?>
													<th class="dataTables-checkbox-column text-center" width="40px"></th>
												<?php } ?>
												<?php if (@$this->privileges['edit']) { ?>
													<th class="dataTables-checkbox-column text-center" width="40px"><?= @$this->lang->line('adm_table_edit'); ?></th>
												<?php } ?>
												<?php if (@$this->privileges['create'] and @$this->copy_item) { ?>
													<th class="dataTables-checkbox-column text-center" width="40px"><?= @$this->lang->line('adm_table_copy'); ?></th>
												<?php } ?>
												<?php if (@$this->general_fields['status'] and @$this->privileges['edit']) { ?>
													<th class="dataTables-checkbox-column text-center" width="40px"><?= @$this->lang->line('adm_table_status'); ?></th>
												<?php } ?>
												<?php if (is_array(@$this->switch_info) and count(@$this->switch_info) > 0 and @$this->privileges['edit']) { ?>
													<?php foreach ($this->switch_info as $switch_field => $switch_name) { ?>
														<th class="dataTables-checkbox-column text-center" width="40px"><?= @$switch_name; ?></th>
													<?php } ?>
												<?php } ?>
												<?php if (@$this->privileges['delete']) { ?>
													<th class="dataTables-checkbox-column text-center" width="40px"><?= @$this->lang->line('adm_table_del'); ?></th>
												<?php } ?>