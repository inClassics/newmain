	<div id="content_wrapper" class="wrapper_block content_wrapper">
		<div id="content" class="block content_block">
			<div class="area_page_title"><?= @$seo['h1']; ?></div>

			<div class="article_content_text">
				<div class="content_text">
					<?php if (!empty($media['preview'])) { ?>
						<p style="text-align: center;"><?= @$media['preview']; ?></p>
					<?php } ?>
					<?php if (!empty($media['source'])) {
						$media['source'] = $this->site_model->video_link($media['source']); ?>
						<iframe width="500" height="281" src="<?= htmlspecialchars(@$media['source']); ?>" scrolling="no" style="border:none;overflow:hidden;" frameborder="0"></iframe>
					<?php } ?>
					<?php if (!empty($media['content'])) { ?>
						<?= @$media['content']; ?>
					<?php } ?>
				</div>
			</div>
		</div>
		<?php if (@$media['images_ckfinder']) {
			$images = $media['images_ckfinder'];

		?>

			<?php if ($media['images_ckfinder_view'] == 0) {
				// row gallery

				$id = "row-gallery";
				include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/gallery/slider_row_gallery.php');

			?>



			<?php } else if ($media['images_ckfinder_view'] == 1) { ?>
				<!-- masonry -->

				<div class="article_image_wrapper_block" data-incblock="image-block-masonry">
					<div class="article_image_block block">
						<?php
						$gallery_images  = $media['images_ckfinder'];
						include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/gallery/masonry_gallery.php');

						?>

					</div>
					<div class="clear"></div>
				</div>


			<?php } else if ($media['images_ckfinder_view'] == 2) {
				// single swiper gallery
				include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/gallery/slider_single_gallery.php');
			} else if ($media['images_ckfinder_view'] == 3) { ?>

				<div class="inc__animated-gallery-block">

					<?php include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/gallery/animated_slideshow_crossfade.php');
					?>
				</div>

		<?php }
		} ?>


		<?php if (!empty($media['content_additional'])) {
			$article['content'] = json_decode($media['content_additional'], true);

			include('article_content__view.php');
		} ?>


		<?php if (@$medias) { ?>
			<div class="items_also_block">
				<div id="content_2" class="block content_block">
					<div class="title_semibig"> <?= isset($translations['media_see_more']) ? $translations['media_see_more'] : 'Also' ?></div>
					<div class="media_items items_also">
						<?php
						foreach ($medias as $medias_item) {
							include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/medias_item.php');
						}
						?>
					</div>
					<div class="btn-container text-center">
						<a href="<?= @$lang_alias . @$item_page['alias']; ?>" class="btn btn-simple-filled"><?= @$translations['see_all']; ?></a>
					</div>
				</div>
			</div>
		<?php } ?>
		<div class="clear"></div>
	</div>