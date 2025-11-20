	<div class="wrapper_block content_wrapper">
		<div class="block content_block">
			<h1 class="title_big"><?= @$seo['h1']; ?></h1>
			<div class="media_items">
				<?php
				if (@$medias) {
					foreach ($medias as $medias_item) {
						include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/medias_item.php');
					}
				}
				?>
			</div>
			<div class="text_center pagination ajax_items_pagination_js" data-area="medias">
				<?= @$this->pagination->create_links(); ?>
			</div>
			<div class="clear"></div>
		</div>
	</div>