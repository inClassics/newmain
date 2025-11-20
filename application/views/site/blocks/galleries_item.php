<div class="gallery_item">
	<div class="gallery_item_inner">
		<a href="<?= @$lang_alias . @$item_page['alias'] . '/' . @$galleries_item['alias']; ?>" class="gallery_item_link">
			<div class="gallery_item_image">
				<div class="gallery_item_image_inner">
					<?php

					if (!empty($galleries_item['image'])) {
						$path = $galleries_item['image'];

						$folder   = dirname($path); // "/uploads/images/temp"
						$filename = basename(urldecode($path)); // get real file name
						$thumb_url = $folder . '/thumb/' . rawurlencode($filename); // re-encode for URL

					?>

						<img src="<?= htmlspecialchars($thumb_url) ?>">
					<?php	} else { ?>
						<?php
						$count_images = !empty($settings['items_default_images']) ? count($settings['items_default_images']) : 1;

						$index = ($galleries_item['id'] % $count_images);
						$image_src = is_array($settings['items_default_images'][$index]) ? @$settings['items_default_images'][$index]['image'] : @$settings['items_default_images'][$index];
						?>
						<img src="<?= htmlspecialchars($image_src ?? '') ?>">


					<?php } ?>
				</div>
			</div>
			<div class="gallery_item_content">
				<div class="gallery_item_name"><?= @$galleries_item['name']; ?></div>
			</div>
		</a>
	</div>
</div>