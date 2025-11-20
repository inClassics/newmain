<?php
include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/header_images.php');

?>




<div id="content_wrapper" class="wrapper_block content_wrapper">
	<div id="content" class="block content_block">
		<h1 class="title_big"><?= @$seo['h1']; ?></h1>
		<?php
		if (!empty($article['content'])) {
			$article['content'] = $this->site_model->content_blocks($article['content']); ?>

			<div class="inc__extra-content__container">

				<?php
				include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/pages/article_content_view.php');
				?>
			</div>
		<?php
		}
		?>




		<div class="gallery_items">
			<?php
			if (@$galleries) {
				foreach ($galleries as $galleries_item) {
					include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/galleries_item.php');
				}
			}
			?>
		</div>
		<div class="text_center pagination ajax_items_pagination_js" data-area="articles" data-form="articles_filter_form">
			<?= @$this->pagination->create_links(); ?>
		</div>
	</div>
	<div class="clear"></div>
</div>