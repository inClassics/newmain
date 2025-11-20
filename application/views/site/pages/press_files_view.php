	<div id="press_page_wrapper" class="wrapper_block content_wrapper">
		<div id="press_page" class="block content_block">
			<h1 class="title_big"><?= @$seo['h1']; ?></h1>
		</div>
		<div class="press_page_head">
			<div class="press_page_head_narrow block">
				<?php if (!empty($item_page['images'][0]['image'])) { ?>
					<div class="press_page_head_image">
						<img src="<?= htmlspecialchars(@$item_page['images'][0]['image']); ?>">
					</div>
				<?php } ?>
				<div class="press_page_head_content">
					<div class="press_page_head_content_narrow">
						<div class="content_text"><?= @$item_page['content'][1]['text']; ?></div>
					</div>
				</div>
			</div>
		</div>

		<div id="press_page_2" class="block content_block">
			<div class="press_items">
				<?php
				if (@$press_files) {
					foreach ($press_files as $press_files_item) {
						include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/press_files_item.php');
					}
				}
				?>
			</div>

			<div class="text_center pagination ajax_items_pagination_js" data-area="press_files">
				<?= @$this->pagination->create_links(); ?>
			</div>

		</div>
		<div class="clear"></div>
	</div>