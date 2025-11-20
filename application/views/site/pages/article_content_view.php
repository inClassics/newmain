<?php $array_swipers = array(); ?>
<?php

?>
<?php if (correct_array(@$article['content'])) {


	$article['content'] = array_values($article['content']); ?>
	<?php foreach ($article['content'] as $c_i => $content) { ?>
		<?php if ($content['type'] == 'images') { ?>
			<?php if (correct_array(@$content['images'])) {
				$GLOBALS['fancybox'] = true; ?>
				<div class="article_image_wrapper_block">
					<div class="article_image_block">
						<?php if (count(@$content['images']) > 1) {
							$GLOBALS['fancybox'] = true;
							$slider_id = 'article_slider_' . (count($array_swipers) + 1); ?>
							<div class="article_image_block_slider_wrapper">
								<div class="swiper article_image_block_slider" id="<?= $slider_id ?>">
									<div class="swiper-wrapper">
										<?php foreach ($content['images'] as $i_i => $image) { ?>
											<div class="swiper-slide">
												<?php include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/article_image_item.php'); ?>
											</div>
										<?php }
										$array_swipers[] = array('id' => $slider_id, 'type' => 'wide'); ?>
									</div>

									<div class="swiper-button-next"></div>
									<div class="swiper-button-prev"></div>
								</div>
							</div>
						<?php } else { ?>
							<?php foreach ($content['images'] as $i_i => $image) { ?>
								<?php include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/article_image_item.php'); ?>
							<?php } ?>
						<?php } ?>
					</div>
					<div class="clear"></div>
				</div>
			<?php } ?>
		<?php } else { ?>
			<?php if (empty(@$article['content'][$c_i - 1]) or @$article['content'][$c_i - 1]['type'] == 'images') { ?>
				<div class="wrapper_block content_wrapper">
					<div class="block content_block">
					<?php } ?>
					<?php if (@$content['type'] == 'chess' and correct_array(@$content['images'])) { ?>
						<?php if (@$article['content'][$c_i - 1]['type'] != 'chess' or !correct_array(@$article['content'][$c_i - 1]['images'])) { ?>
							<div class="article_content_block">
								<div class="article_block_items">
								<?php } ?>
								<div class="article_block_item<?= ((!empty($content['align'])) ? ' article_block_item_' . $content['align'] : ''); ?>">
									<div class="article_block_item_inner">
										<?php if (count(@$content['images']) > 1) {
											$GLOBALS['fancybox'] = true;
											$slider_id = 'article_slider_' . (count($array_swipers) + 1); ?>
											<div class="article_block_item_img article_block_item_img_width_slider">
												<div class="article_block_item_img_slider_wrapper">
													<div class="swiper article_block_item_img_slider" id="<?= $slider_id ?>">
														<div class="swiper-wrapper">
															<?php foreach ($content['images'] as $i_i => $image) { ?>
																<div class="swiper-slide">
																	<?php include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/article_image_item.php'); ?>
																</div>
															<?php }
															$array_swipers[] = array('id' => $slider_id, 'type' => 'wide'); ?>
														</div>

														<div class="swiper-button-next"></div>
														<div class="swiper-button-prev"></div>
													</div>
												</div>
											</div>
										<?php } else { ?>
											<div class="article_block_item_img">
												<?php foreach ($content['images'] as $i_i => $image) { ?>
													<?php include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/article_image_item.php'); ?>
												<?php } ?>
											</div>
										<?php } ?>
										<div class="article_block_text">
											<div class="article_block_text_inner">
												<div class="content_text"><?= @$content['text']; ?></div>
											</div>
										</div>
									</div>
								</div>
								<?php if (@$article['content'][$c_i + 1]['type'] != 'chess' or !correct_array(@$article['content'][$c_i + 1]['images'])) { ?>
								</div>
							</div>
						<?php } ?>
					<?php } else if (!empty($content['text'])) { ?>
						<div class="article_content_block">
							<div class="article_content_text">
								<div class="content_text"><?= @$content['text']; ?></div>
							</div>
						</div>
					<?php } ?>
					<?php if (empty(@$article['content'][$c_i + 1]) or @$article['content'][$c_i + 1]['type'] == 'images') { ?>
						<div class="clear"></div>
					</div>
				</div>
			<?php } ?>
		<?php } ?>
	<?php } ?>
<?php } ?>
<?php
if (correct_array($array_swipers)) {
	$script_swiper = "<script>
		$(window).on('load', function() {
			var swider_options_wide = {
				slidesPerView: 'auto',
		        freeMode: true,
		        watchSlidesProgress: true,
		        preloadImages: false,
		        lazy: true,
		        lazy: {
		            loadPrevNext: true,
		            loadPrevNextAmount: 3,
		        },
		        navigation: {
		            nextEl: '.swiper-button-next',
		            prevEl: '.swiper-button-prev',
		        },
		        on: {
		            lazyImageReady: (swiper) => {
		                swiper.update()
		            }
		        },
			};
			var swider_options_narrow = {
				slidesPerView: 'auto',
		        freeMode: true,
		        watchSlidesProgress: true,
		        preloadImages: false,
		        lazy: true,
		        lazy: {
		            loadPrevNext: true,
		            loadPrevNextAmount: 3,
		        },
		        navigation: {
		            nextEl: '.swiper-button-next',
		            prevEl: '.swiper-button-prev',
		        },
		        on: {
		            lazyImageReady: (swiper) => {
		                swiper.update()
		            }
		        },
			};
			";
	foreach ($array_swipers as $array_swiper) {
		$script_swiper .= " new Swiper('#" . $array_swiper['id'] . "', swider_options_" . $array_swiper['type'] . "); \n";
	}
	//    
	//   new Swiper('#article_slider_2', swider_options['wide']);
	$script_swiper .= " });</script>";


	$GLOBALS['scripts'][] = $script_swiper;
	$GLOBALS['swiper'] = true;
}

$GLOBALS['scripts'][] = '<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>';

if (correct_array(@$GLOBALS['sliders_3d'])) {
	$sliders_3d = "<script>$(window).on('load', function() {";
	foreach (@$GLOBALS['sliders_3d'] as $sliders_3d_item) {
		//	$GLOBALS['sliders_3d'][] = array('id'=>'#'.$tridi_id, 'folder'=>preg_replace('/\/.?\..*$/','',@$image), 'count'=>$files_counter, 'format'=>preg_replace('/^\./','',$extension));
		$sliders_3d .= " 
			new Tridi({
				element: '" . $sliders_3d_item['id'] . "',
				location: '" . $sliders_3d_item['folder'] . "',
				format: '" . $sliders_3d_item['format'] . "',
				count: " . $sliders_3d_item['count'] . ",
				hintOnStartup: true,
				autoplay: false,
				autoplaySpeed: Math.round(" . $sliders_3d_item['count'] . "*1.5),
				stopAutoplayOnClick: true,
				stopAutoplayOnMouseenter: true,
				resumeAutoplayOnMouseleave: true,
				resumeAutoplayDelay: 1000
			}).load();
		\n";
	}
	$sliders_3d .= " });</script>";

	$GLOBALS['scripts'][] = $sliders_3d;
	$GLOBALS['scripts'][] = '<link rel="stylesheet" href="/assets/libs/tridi/tridi.css">';
	$GLOBALS['scripts'][] = '<script src="/assets/libs/tridi/tridi.js"></script>';
}

?>