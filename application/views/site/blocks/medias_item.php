				<div class="media_item">
					<div class="media_item_image"><?php $medias_item['source'] = $this->site_model->video_link($medias_item['source']); ?>
						<a href="<?= ((!empty(@$medias_item['source'])) ? @$medias_item['source'] : @$lang_alias . @$item_page['alias'] . '/' . @$medias_item['alias']); ?>" class="media_item_image_link" data-fancybox="media">
							<div class="media_item_image_inner">

								<?php

								if (!empty($medias_item['image'])) {
									$path = $medias_item['image'];

									$folder   = dirname($path); // "/uploads/images/temp"
									$filename = basename(urldecode($path)); // get real file name
									$thumb_url = $folder . '/thumb/' . rawurlencode($filename); // re-encode for URL

								?>

									<img src="<?= htmlspecialchars($thumb_url) ?>">
								<?php	} else { ?>


									<img src="<?= !empty(@$settings['items_default_images']) ? @$settings['items_default_images'][($medias_item['id'] % count(@$settings['items_default_images']))] : '' ?>">
								<?php } ?>

							</div>
							<?php if (!empty(@$medias_item['source'])) {
								$GLOBALS['fancybox'] = true;  ?>
								<span class="media_item_play">
									<svg xmlns="http://www.w3.org/2000/svg" height="150px" viewBox="0 0 24 24" width="150px" fill="var(--color_1)">
										<path d="M0 0h24v24H0z" fill="none"></path>
										<path d="M8 5v14l11-7z"></path>
									</svg>
								</span>
							<?php } ?>
						</a>
					</div>

					<div class="media_item_content">
						<a href="<?= @$lang_alias . @$item_page['alias'] . '/' . @$medias_item['alias']; ?>" class="media_item_content_link">
							<div class="media_item_name"><?= @$medias_item['name']; ?></div>
							<div class="media_item_text"><?= @$medias_item['preview']; ?></div>
						</a>
					</div>
				</div>