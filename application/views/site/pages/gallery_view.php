	<div id="content_wrapper" class="wrapper_block content_wrapper">
		<div id="content" class="block content_block">
			<div class="title_semibig"><?= @$seo['h1']; ?></div>
			<div class="article_content_text">
				<div class="content_text"><?= @$gallery['content']; ?></div>
			</div>
			<?php if (@$gallery['images']) {
				$images  = $gallery['images'];
			?>

				<?php if ($gallery['images_view'] == 0) {
					// row gallery


					include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/gallery/slider_row_gallery.php');
				} else if ($gallery['images_view'] == 1) {
					// masonry view

					include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/gallery/masonry_gallery.php');
				} else if ($gallery['images_view'] == 2) {
					// single slider view

					$id = !empty($id) ? $id : "single-slider-gallery";
					include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/gallery/slider_single_gallery.php');
				} else if ($gallery['images_view'] == 3) {
					// auto cross fade gallery

				?>
					<div class="inc__animated-gallery-block">

						<?php include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/gallery/animated_slideshow_crossfade.php');
						?>
					</div>
			<?php }
			} ?>

			<?php if (@$galleries) { ?>

				<div class="items_also_block">
					<div class="title_semibig"><?= isset($translations['gallery_see_more']) ? $translations['gallery_see_more'] : 'Also' ?></div>
					<div class="gallery_items items_also">
						<?php
						foreach ($galleries as $galleries_item) {
							include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/galleries_item.php');
						}
						?>
					</div>
					<div class="text-center">
						<a href="<?= @$lang_alias . @$item_page['alias']; ?>" class="btn btn-simple-filled"><?= @$translations['see_all']; ?></a>
					</div>
				</div>
			<?php } ?>
		</div>
		<div class="clear"></div>
	</div>