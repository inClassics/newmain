<!-- simple page content view -->
<?php
if (correct_array(@$article['content'])) {

	$article['content'] = $this->site_model->content_blocks($article['content']);
}


if (correct_array(@$article['content'])) {

	$array_swipers = array();
	$array_galleries = array();
	foreach ($article['content'] as $c_i => $content) {
?>


		<?php if ($content['type'] == 'images') { ?>
			<?php include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/pages/content_blocks/content_type_images.php'); ?>
		<?php } else { ?>
			<?php if (empty(@$article['content'][$c_i - 1]) or @$article['content'][$c_i - 1]['type'] == 'images') { ?>
				<div class="wrapper_block content_wrapper">
					<div class="block content_block">
					<?php } ?>
					<?php if (@$content['type'] == 'chess') {
						include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/pages/content_blocks/content_type_chess.php');
					} else if (@$content['type'] == 'event') {
						include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/pages/content_blocks/content_type_event.php');
					} else if (@$content['type'] == 'newests') {
						include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/pages/content_blocks/content_type_newests.php');
					} else if (@$content['type'] == 'cards') {
						include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/pages/content_blocks/content_type_cards.php');
					} else if (!empty(@$content['type'] == 'repertoire')) {
						include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/pages/content_blocks/content_type_repertoire.php');
					} else if (!empty($content['tabs'])) {
						include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/pages/content_blocks/content_type_tabs.php');
					} else if (!empty($content['text'])) {
						include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/pages/content_blocks/content_type_text.php');
					} ?>
					<?php if (empty(@$article['content'][$c_i + 1]) or @$article['content'][$c_i + 1]['type'] == 'images') { ?>
						<div class="clear"></div>
					</div>
				</div>
			<?php } ?>
		<?php } ?>
<?php
	}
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
		$script_swiper .= " });</script>";


		$GLOBALS['scripts'][] = $script_swiper;
		$GLOBALS['swiper'] = true;
	}

	$GLOBALS['scripts'][] = '<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>';

	if (correct_array(@$GLOBALS['sliders_3d'])) {
		$sliders_3d = "<script>$(window).on('load', function() {";
		foreach (@$GLOBALS['sliders_3d'] as $sliders_3d_item) {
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

	if (correct_array(@$array_galleries)) {
		$galleries = '<script>$(window).on("load", function() {';
		foreach (@$array_galleries as $array_gallery) {
			$galleries .= '
				var $grid_' . $array_gallery['id'] . ' = $("#' . $array_gallery['id'] . '").masonry({});
				$grid_' . $array_gallery['id'] . '.imagesLoaded().progress(function(){
					$grid_' . $array_gallery['id'] . '.masonry("layout");
				});
				
				$grid_' . $array_gallery['id'] . '.one("layoutComplete", function( event, laidOutItems ) {
					$("#' . $array_gallery['id'] . '").addClass("loaded");
				} );
			';
		}
		$galleries .= ' });</script>';
		$GLOBALS['scripts'][] = $galleries;
		@$GLOBALS['masonry'] = true;
	}
}
?>