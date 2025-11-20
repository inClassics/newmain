           <?php if (!preg_match_all('/^https\:\/\/.*\.lottiefiles\.com\/.*/', @$content['images_videos'][$i_i], $q_m)) { ?> <? // 'https://www.youtube.com/watch?v='.$content['images_videos_source'][$i_i]
																																?>
           	<?php // $image_link = ((!empty($content['images_videos_source'][$i_i]))?$this->site_model->video_link(@$content['images_videos'][$i_i]):((!empty($content['images_videos'][$i_i]))?$content['images_videos'][$i_i]:htmlspecialchars(@$image)));
				?>
           	<?php $image_link = ((!empty($content['images_videos_source'][$i_i])) ? $this->site_model->video_link($content['images_videos'][$i_i]) : ((!empty($content['images_videos'][$i_i])) ? $this->site_model->video_link($content['images_videos'][$i_i]) : htmlspecialchars(@$image))); ?>






           	<?php if (!empty($content['images_videos_source'][$i_i]) and empty($image)) {
					$GLOBALS['fancybox'] = true; ?>
           		<a href="<?= @$image_link ?>" data-fancybox="article_slider_<?= @$c_i; ?>">
           			<span class="icon_video_wrapper"><span class="material-icons">play_arrow</span></span>
           			<img
           				<?= !empty($content['images_alt_text'][$i_i]) ? 'alt="' . htmlspecialchars($content['images_alt_text'][$i_i], ENT_QUOTES, 'UTF-8') . '"'  : "" ?>
           				src="https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/maxresdefault.jpg"
           				srcset="https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/sddefault.jpg 320w,
                                   https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/mqdefault.jpg 640w,
                                   https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/hqdefault.jpg 1280w,
                                   https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/maxresdefault.jpg 1920w"
           				loading="lazy">
           			<?php if (@$content['scheme'] == 'gallery') { ?>
           				<div class="gallery_photo_img">
           					<img
           						<?= !empty($content['images_alt_text'][$i_i]) ? 'alt="' . htmlspecialchars($content['images_alt_text'][$i_i], ENT_QUOTES, 'UTF-8') . '"'  : "" ?>
           						src="https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/maxresdefault.jpg"
           						srcset="https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/sddefault.jpg 320w,
                                   https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/mqdefault.jpg 640w,
                                   https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/hqdefault.jpg 1280w,
                                   https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/maxresdefault.jpg 1920w"
           						loading="lazy">
           				</div>
           			<?php } ?>
           		</a>
           	<?php } else { ?>
           		<?php if (!empty($content['tridi'][$i_i])) {
						$tridi_id = 'tridi-' . intval(@$GLOBALS['tridi_id']++); ?>
           			<?php
						$info = @pathinfo(urldecode($_SERVER['DOCUMENT_ROOT'] . @$image));
						if (@getimagesize(urldecode($_SERVER['DOCUMENT_ROOT'] . @$image)) and $info) {
							$extension      = @$info['extension'];
							$files          = @scandir(@$info['dirname']);
							$files_counter = 0;


							if ($files) {
								foreach ($files as $file) {
									if (preg_match_all('/\\' . $extension . '$/', $file, $q_m)) {
										$files_counter++;
									}
								}
								if ($files_counter) {
						?>
           						<div id="<?= @$tridi_id; ?>"></div>
           			<?php
									$image_info                 = pathinfo($image);
									$GLOBALS['sliders_3d'][]    = array('id' => '#' . $tridi_id, 'folder' => $image_info['dirname'], 'count' => $files_counter, 'format' => preg_replace('/^\./', '', $extension));
								}
							}
						}
						?>
           		<?php } else {
						$GLOBALS['fancybox'] = true; ?>
           			<a href="<?= @$image_link ?>" data-fancybox="article_slider_<?= @$c_i; ?>" <?= (($image_link != $image and empty($content['images_videos_source'][$i_i]) and !$this->site_model->video_link_youtube($image_link)) ? ' data-type="iframe"' : ''); ?>>
           				<?php if (!empty($content['images_videos'][$i_i])) { ?>
           					<span class="icon_video_wrapper"><span class="material-icons">play_arrow</span></span>
           				<?php } ?>
           				<?php if (!empty($content['images_videos_source'][$i_i])) { ?>
           					<img
           						<?= !empty($content['images_alt_text'][$i_i]) ? 'alt="' . htmlspecialchars($content['images_alt_text'][$i_i], ENT_QUOTES, 'UTF-8') . '"'  : "" ?>
           						src="https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/maxresdefault.jpg"
           						srcset="https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/sddefault.jpg 320w,
                                   https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/mqdefault.jpg 640w,
                                   https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/hqdefault.jpg 1280w,
                                   https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/maxresdefault.jpg 1920w"
           						loading="lazy">
           					<?php if (@$content['scheme'] == 'gallery') { ?>
           						<div class="gallery_photo_img">
           							<img
           								<?= !empty($content['images_alt_text'][$i_i]) ? 'alt="' . htmlspecialchars($content['images_alt_text'][$i_i], ENT_QUOTES, 'UTF-8') . '"'  : "" ?>
           								src="https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/maxresdefault.jpg"
           								srcset="https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/sddefault.jpg 320w,
                                       https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/mqdefault.jpg 640w,
                                       https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/hqdefault.jpg 1280w,
                                       https://img.youtube.com/vi/<?= @$content['images_videos_source'][$i_i]; ?>/maxresdefault.jpg 1920w"
           								loading="lazy">
           						</div>
           					<?php } ?>
           				<?php } else { ?>
           					<img
           						<?= !empty($content['images_alt_text'][$i_i]) ? 'alt="' . htmlspecialchars($content['images_alt_text'][$i_i], ENT_QUOTES, 'UTF-8') . '"'  : "" ?>


           						src="<?= @$image; ?>" loading="lazy">
           					<?php if (@$content['scheme'] == 'gallery') { ?>
           						<div class="gallery_photo_img">


           							<img
           								<?= !empty($content['images_alt_text'][$i_i]) ? 'alt="' . htmlspecialchars($content['images_alt_text'][$i_i], ENT_QUOTES, 'UTF-8') . '"'  : "" ?>
           								src="<?= @$image; ?>" loading="lazy">


           						</div>
           					<?php } ?>
           				<?php } ?>

           				<?php if (isset($GLOBALS['settings']['alt_img_title_display'])) { ?>
           					<?php if (!empty($content['images_alt_text'][$i_i])) { ?>
           						<p class="inc__img-title"><?= $content['images_alt_text'][$i_i] ?></p>
           					<?php   } ?>
           				<?php } ?>





           			</a>
           		<?php } ?>
           	<?php } ?>
           <?php } else { ?>
           	<lottie-player src="<?= @$content['images_videos'][$i_i]; ?>" background="transparent" speed="1" loop autoplay></lottie-player>
           <?php } ?>