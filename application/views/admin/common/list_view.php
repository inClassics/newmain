<main>

	<div class="list_page_block">
		<div class="list_page_inner">


			<div class="card">
				<!--div id="table-custom-elements_filter" class="dataTables_filter">
					<label><input type="search" placeholder="Name"></label>
				</div-->
				<?php include('breadcrumbs_view.php'); ?>
				<div class="list_page_filter">
					<div class="list_page_filter_items">
						<?php
						if (count(@$this->fields) > 0) {
							foreach ($this->fields as $field_name => $field_array) {
								if (@$field_array['filter'] == true) {
						?>
									<?php if (@$field_array['type'] == 'select') { ?>
										<div class="list_page_filter_item">
											<select name="search[<?= $field_name ?>]" id="filter_<?= $field_name ?>" class="autocomplete materialize_select_js items_filter_js">
												<option value="">... <?= $field_array['label'] ?></option>
												<?php foreach ($field_array['options'] as $value) { ?>
													<option value="<?= $value['id'] ?>" <?= ((is_numeric(@$_GET['search'][$field_name]) and @$_GET['search'][$field_name] == $value['id']) ? ' selected' : '') ?>><?= @$value['name'] ?></option>
												<?php } ?>
											</select>
										</div>
									<?php } else if (@$field_array['type'] == 'text') { ?>
										<div class="list_page_filter_item">
											<input type="text" name="search[<?= $field_name ?>]" id="filter_<?= $field_name ?>" class="form-control items_filter_js input-sm" placeholder="... <?= $field_array['label'] ?>" value="<?= htmlspecialchars(urlencode(@$_GET['search'][$field_name])); ?>">
										</div>
									<?php } else if (@$field_array['type'] == 'date') { ?>
										<div class="list_page_filter_item">
											<input type="text" name="search[<?= $field_name ?>]" id="filter_<?= $field_name ?>" class="form-control items_filter_js input-sm date_dotted" placeholder="... <?= $field_array['label'] ?>" value="<?= htmlspecialchars(@$_GET['search'][$field_name]); ?>">
										</div>
									<?php } ?>
						<?php }
							}
						} ?>
						<?php
						if (@$this->multi_language == true and count(@$this->fields_lang) > 0) {
							foreach ($this->fields_lang as $field_name => $field_array) {
								if (@$field_array['filter'] == true and @$field_array['type'] == 'select') { ?>
									<label>
										<select name="search[<?= $field_name ?>]" id="filter_<?= $field_name ?>" class="autocomplete materialize_select_js items_filter_js">
											<option value="">...<?= $field_array['label'] ?></option>
											<?php foreach ($field_array['options'] as $value) { ?>
												<option value="<?= $value['id'] ?>" <?= ((@$_GET['search'][$field_name] == $value['id']) ? ' selected' : '') ?>><?= $value['name'] ?></option>
											<?php } ?>
										</select>
					</div>
		<?php }
							}
						} ?>

				</div>
			</div>
			<table id="items_table" class="row-border no-footer" cellspacing="0" width="100%" role="grid" style="width: 100%;">
				<thead>
					<tr role="row" style="height: 0px;">
						<?php include('list_head_view.php'); ?>
					</tr>
				</thead>
				<tbody <?= (($this->sortable == true) ? 'id="items_sortable"' : ''); ?>>
					<?php
					if (correct_array(@$items)) {
						$n = 0;
						$item_path = '';
						if ($this->view_folder != 'common' and file_exists($_SERVER['DOCUMENT_ROOT'] . '/application/views/admin/' . $this->view_folder . '/list_item_view.php')) {
							$item_path = $_SERVER['DOCUMENT_ROOT'] . '/application/views/admin/' . $this->view_folder;
						}
						foreach ($items as $item) {
							$n++;
							include($item_path . 'list_item_view.php');
						}
					}
					?>
				</tbody>
			</table>
			<div class="footer-wrapper">
				<div class="dataTables_length">
					<label>
						<select name="per_page" id="per_page" class="autocomplete materialize_select_js items_filter_js">
							<option value="10">10</option>
							<option value="25" <?= ((@$_GET['per_page'] == 25) ? ' selected' : '') ?>>25</option>
							<option value="50" <?= ((@$_GET['per_page'] == 50) ? ' selected' : '') ?>>50</option>
							<option value="100" <?= ((@$_GET['per_page'] == 100) ? ' selected' : '') ?>>100</option>
							<option value="500" <?= ((@$_GET['per_page'] == 500) ? ' selected' : '') ?>>500</option>
						</select>
					</label>
				</div>
				<div class="pagination-block">
					<div class="pagination-info">
						<?php if (correct_array(@$items)) { ?>
							<?= @$counter + 1; ?> - <?= @$counter + count(@$items); ?> / <?= @$total_items; ?>
						<?php } ?>
					</div>
					<div class="pagination">
						<?= @$this->pagination->create_links(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
	</div>
</main>