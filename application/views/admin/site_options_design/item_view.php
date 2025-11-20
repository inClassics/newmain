<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); ?>

<main>
	<style>
		[type="checkbox"]:not(:checked),
		[type="checkbox"]:checked {
			position: relative;
			opacity: 1;
		}
	</style>
	<div class="card">
		<?php $show_item_save = true;
		include(APPPATH . 'views/admin/common/breadcrumbs_view.php');
		?>
		<div class="card-inner">
			<form action="/<?= @$GLOBALS['admin_root_url']; ?><?= $unit; ?>/<?= ((isset($item['id'])) ? 'edit/' . $item['id'] : 'create'); ?>" class="item_form_js <?= (isset($item['id'])) ? 'form_edit' : 'form_create'; ?>" method="POST" enctype="multipart/form-data">

				<!-- Standard Fields -->
				<?php foreach (@$this->fields as $field_name => $field_array) {
					$field_array['field_name'] = $field_name;
					$field_array['item_id'] = @$item['id'];
					echo $this->info->form_input('item[' . $field_name . ']', @$item[$field_name], $field_array);
				} ?>

				<h6>Custom Options</h6>
				<div id="custom_checkboxes_container">
					<?php
					$checkboxes = json_decode(@$item['custom_checkboxes'], true);
					if (is_array($checkboxes)) {
						foreach ($checkboxes as $alias => $value) { ?>
							<div class="custom_checkbox_row" style="margin-bottom: 10px;">
								<!-- hidden field ensures "0" is submitted if checkbox is unchecked -->
								<input type="hidden" name="custom_checkboxes[<?= htmlspecialchars($alias) ?>]" value="0">
								<label style="display: inline-flex; align-items: center; gap: 10px;">
									<input type="checkbox" name="custom_checkboxes[<?= htmlspecialchars($alias) ?>]" value="1" <?= ($value ? 'checked' : '') ?>>
									<input type="text" class="input-field alias_display_js" value="<?= htmlspecialchars($alias) ?>" data-original-alias="<?= htmlspecialchars($alias) ?>" readonly style="border: none; background: transparent; font-weight: bold;" />
								</label>
								<a href="#" class="remove_checkbox_btn_js" style="margin-left: 10px; color: red;">Remove</a>
							</div>
					<?php }
					} ?>
				</div>

				<button type="button" class="btn btn-small add_checkbox_btn_js">+ Add checkbox</button>

				<div class="input-field-button">
					<button type="submit" class="btn btn-simple">
						<?= (isset($item['id'])) ? @$this->lang->line('adm_edit') : @$this->lang->line('adm_create'); ?>
					</button>
					<?php if (!isset($item['id']) and @$this->general_fields['status']) { ?>
						<button type="submit" name="draft" value="1" class="btn btn-blue">
							<?= $this->lang->line('adm_draft'); ?>
						</button>
					<?php } ?>
				</div>

			</form>
		</div>
	</div>
</main>

<!-- JS for field toggles -->
<script>
	$('#type_select').change(function() {
		var type = parseInt($(this).val());
		var n = parseInt(<?= '0' . (int)@$this->fields_depends['type'][count(@$this->fields_depends['type']) - 1]['id'] ?>);
		while (n >= 0) {
			if (type == n) {
				$('#type_' + n).closest('.form_input_item_js').slideDown(200);
			} else {
				$('#type_' + n).closest('.form_input_item_js').slideUp(200);
			}
			n--;
		}
		if (type <= 0 || type > <?= @$this->fields_depends['type'][count(@$this->fields_depends['type']) - 1]['id'] ?>) {
			$('#type_0').closest('.form_input_item_js').slideDown(200);
		}
	});
	$('#type_select').change();
</script>

<!-- JS for custom checkboxes -->
<script>
	// Add new checkbox
	document.querySelector('.add_checkbox_btn_js')?.addEventListener('click', function() {
		const container = document.getElementById('custom_checkboxes_container');
		const alias = prompt("Enter checkbox alias (no spaces):", "option-name");
		if (!alias) return;

		const safeAlias = alias.toLowerCase().trim().replace(/[^\w-]/g, '-');

		const row = document.createElement('div');
		row.classList.add('custom_checkbox_row');
		row.style.marginBottom = '10px';

		row.innerHTML = `
		<input type="hidden" name="custom_checkboxes[${safeAlias}]" value="0">
		<label style="display: inline-flex; align-items: center; gap: 10px;">
			<input type="checkbox" name="custom_checkboxes[${safeAlias}]" value="1" checked>
			<input type="text" class="input-field alias_display_js" value="${safeAlias}" readonly style="border: none; background: transparent; font-weight: bold;">
		</label>
		<a href="#" class="remove_checkbox_btn_js" style="margin-left: 10px; color: red;">Remove</a>
	`;

		container.appendChild(row);
	});

	// Remove checkbox
	document.addEventListener('click', function(e) {
		if (e.target.classList.contains('remove_checkbox_btn_js')) {
			e.preventDefault();
			e.target.closest('.custom_checkbox_row')?.remove();
		}
	});
	document.addEventListener('dblclick', function(e) {
		if (e.target.classList.contains('alias_display_js')) {
			e.target.removeAttribute('readonly');
			e.target.style.border = '1px solid #ccc';
			e.target.style.background = '#fff';
		}
	});
	// Slugify alias input

	document.addEventListener('blur', function(e) {
		if (e.target.classList.contains('alias_display_js')) {
			const row = e.target.closest('.custom_checkbox_row');
			const newAlias = e.target.value.toLowerCase().trim().replace(/[^\w-]/g, '-');

			if (row) {
				const checkbox = row.querySelector('input[type="checkbox"]');
				const hidden = row.querySelector('input[type="hidden"]');

				checkbox.name = `custom_checkboxes[${newAlias}]`;
				hidden.name = `custom_checkboxes[${newAlias}]`;

				e.target.value = newAlias;
				e.target.setAttribute('readonly', true);
				e.target.style.border = 'none';
				e.target.style.background = 'transparent';
			}
		}
	}, true);
</script>