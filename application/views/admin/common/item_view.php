	<main>
		<div class="card">
			<?php $show_item_save = true;
			include('breadcrumbs_view.php'); ?>
			<?php if (correct_array(@$this->fields_tabs) and count(@$this->fields_tabs) > 1) { ?>
				<div class="nav-content z-depth-1 horisontal_noscroll">
					<ul class="tabs" id="item_form_tabs">
						<?php foreach (@$this->fields_tabs as $fields_tab_id => $fields_tab) { ?>
							<li class="tab">
								<a href="#content_tab_<?= @$fields_tab_id; ?>" <?= ((@$fields_tab['active']) ? ' class="active"' : '') ?>><?= ((!empty($fields_tab['name'])) ? @$fields_tab['name'] : @$fields_tab['alias']); ?></a>
							</li>
						<?php } ?>
					</ul>
				</div>
			<?php } ?>

			<div class="card-inner">
				<div class="item_form_alerts">
					<?php if (@$added === true) { ?>
						<div class="alert alert-success alert_item_change_js"><?= @$this->lang->line('adm_created'); ?></div>
					<?php } else if (@$added === false) { ?>
						<div class="alert alert-danger"><?= @$this->lang->line('adm_error'); ?></div>
					<?php } ?>
					<?php if (@$updated === true) { ?>
						<div class="alert alert-success alert_item_change_js"><?= @$this->lang->line('adm_updated'); ?></div>
					<?php } else if (@$updated === false) { ?>
						<div class="alert alert-danger"><?= @$this->lang->line('adm_error'); ?></div>
					<?php } ?>
				</div>
				<form action="/<?= @$GLOBALS['admin_root_url']; ?><?= $unit; ?>/<?= ((isset($item['id'])) ? 'edit/' . $item['id'] : 'create'); ?>" class="item_form_js <?= (isset($item['id'])) ? 'form_edit' : 'form_create'; ?>" method="POST" enctype="multipart/form-data">
					<?php foreach (@$this->fields_tabs as $fields_tab_id => $fields_tab) { ?>
						<div id="content_tab_<?= @$fields_tab_id; ?>" class="content_tabs_item">
							<?php
							if (correct_array(@$this->fields) and @$fields_tab['fields']) {
								foreach ($this->fields as $field_name => $field_array) {
									if (@$fields_tab['alias'] == @$field_array['tab'] . '') {
										$field_array['field_name'] 	= $field_name;
										$field_array['item_id'] 	= @$item['id'];
										echo $this->info->form_input('item[' . $field_name . ']', @$item[$field_name], $field_array);
									}
								}
							}
							?>
							<?php if (@$this->multi_language == true and @$fields_tab['fields_lang']) { ?>
								<?php if (count(@$this->langs) > 1) { ?>
									<div class="tabs lang_tabs langs_tabs_js" id="langs_<?= @$fields_tab_id; ?>">
										<?php $n = 0;
										foreach ($this->langs as $lang_item) {
											$n++; ?>
											<?php
											if ($this->multi_language_switch) {
												$item_langs[$lang_item['id']]['status_lang'] = ((isset($item['id'])) ? intval(@$item_langs[$lang_item['id']]['status_lang']) : (($n == 1) ? 1 : 0));
											}
											?>
											<li class="tab">
												<a href="#langs_<?= @$fields_tab_id; ?>_<?= $lang_item['id']; ?>" class="langs_tab_icon_js<?= (($n == 1) ? ' active' : '') ?><?= (($this->multi_language_switch and !$item_langs[$lang_item['id']]['status_lang']) ? ' langs_tab_icon_off' : ''); ?>" data-langs-id="<?= @$lang_item['id']; ?>">
													<img src="<?= $lang_item['image']; ?>" alt="<?= $lang_item['alias']; ?>">
												</a>
											</li>
										<?php } ?>
									</div>
								<?php } ?>
								<div class="tabs_items">
									<?php $n = 0;
									foreach ($this->langs as $lang_item) {
										$n++; ?>
										<div id="langs_<?= @$fields_tab_id; ?>_<?= $lang_item['id']; ?>" data-langs-id="<?= @$lang_item['id']; ?>" class="tabs_item langs_tab_<?= $lang_item['id']; ?> langs_tab_js" <?= (($n != 1) ? ' style="display: none;"' : '') ?>>
											<input type="hidden" name="item_langs[<?= $lang_item['id']; ?>][status_lang]" value="1" <?= ((@$item_langs[$lang_item['id']]['status_lang']) ? ' checked' : ''); ?>>
											<?php if ($this->multi_language_switch and count($this->langs) > 1) { ?>
												<div class="langs_tab_switch">
													<div class="switch">
														<label>
															<input type="checkbox" class="langs_tab_switch_js" name="langs_<?= @$fields_tab_id; ?>_<?= $lang_item['id']; ?>" data-langs-id="<?= $lang_item['id'] ?>" <?= ((@$item_langs[$lang_item['id']]['status_lang']) ? ' checked' : ''); ?> value="1">
															<span class="lever"></span>
															<?= $this->lang->line('adm_off_on_language'); ?>
														</label>
													</div>
												</div>
												<div class="langs_tab_switch_content_js" <?= ((!@$item_langs[$lang_item['id']]['status_lang']) ? ' style="display:none;"' : ''); ?>>
												<?php } ?>
												<?php
												foreach ($this->fields_lang as $field_name => $field_array) {
													if (@$fields_tab['alias'] == @$field_array['tab'] . '') {
														$field_array['field_name'] 		= $lang_item['id'] . '_' . $field_name;
														$field_array['item_id'] 		= @$item['id'];
														$field_array['langs_id'] 		= $lang_item['id'];
														$field_array['required_switch'] = $this->multi_language_switch;
														$field_array['status_lang'] 	= @$item_langs[$lang_item['id']]['status_lang'];
														echo $this->info->form_input('item_langs[' . $lang_item['id'] . '][' . $field_name . ']', @$item_langs[$lang_item['id']][$field_name], $field_array);
													}
												}
												?>
												<?php if ($this->multi_language_switch and count($this->langs) > 1) { ?>
												</div>
											<?php } else { ?>

											<?php } ?>
										</div>
									<?php } ?>
								</div>
							<?php } ?>
						</div>
					<?php } ?>

					<div class="input-field-button">
						<button type="submit" class="btn btn-simple"><?= (isset($item['id'])) ? @$this->lang->line('adm_edit') : @$this->lang->line('adm_create'); ?></button>
						<?php if (!isset($item['id']) and @$this->general_fields['status']) { ?>
							<button type="submit" name="draft" value="1" class="btn btn-blue"><?= $this->lang->line('adm_draft'); ?></button>
						<?php } ?>
					</div>
				</form>
			</div>
		</div>
	</main>
	<?php
	$GLOBALS['scripts'][] = "<script>
	var page_not_saved = false;
	function page_edited() {
  if (!page_not_saved) {
    page_not_saved = true;
    $('.alert_item_change_js').slideUp(200, function () {
      $(this).remove();
    });
  }
}
		$('input, select, textarea, checkbox').change(function(){
			page_edited ();
		});
		
		window.addEventListener(\"beforeunload\", function (e) {
			if (page_not_saved) {
				var confirmationMessage = '" . htmlspecialchars(@$this->lang->line('adm_leave_message')) . "';
				(e || window.event).returnValue = confirmationMessage; //Gecko + IE
				return confirmationMessage; //Gecko + Webkit, Safari, Chrome etc.
			}
		});
		</script>";
	?>