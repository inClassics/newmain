	<?php include($_SERVER['DOCUMENT_ROOT'] . '/application/views/admin/common/item_view.php'); ?>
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