	<?php include($_SERVER['DOCUMENT_ROOT'] . '/application/views/admin/common/item_view.php'); ?>
	<?php $GLOBALS['scripts'][] = "<script>
			$('#item_controllers_id').change(function(){
				var controllers_id = parseInt($(this).val());
				$('.controllers_type').each(function(){
					if ($(this).hasClass('controllers_type_'+controllers_id)) {
						$(this).closest('.form_input_item_js').slideDown(200);
					} else {
						$(this).closest('.form_input_item_js').slideUp(200);
					}
				});
			});
			$('#item_controllers_id').change();
			
			$('#menus_id').change(function(){
				var menus_id		= $('#menus_id').val();
				var exception_id	= " . ((isset($item['id'])) ? $item['id'] : 'null') . ";
				var parent_id		= " . ((isset($item['parent_id'])) ? $item['parent_id'] : 'null') . ";
				xhr = $.post(
					'/" . $GLOBALS['admin_root_url'] . @$unit . "/menus_items_ids',
					{menus_id:menus_id, exception_id:exception_id, parent_id:parent_id},
					function(data,status){
						if (status=='success') {
							$('#parent_id').html(data);
						} else {
							$('#parent_id').html('<option></option>');
						}
					//	M.FormSelect.init(''); 
						$('#parent_id').formSelect({});
					}
				);
			});
			
			$('#menus_id').change();
			page_not_saved = false;
		</script>";
	?>