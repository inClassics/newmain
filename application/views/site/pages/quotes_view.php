	<div id="quotes_page_wrapper" class="wrapper_block">
		<?php if (correct_array(@$item_page['images'])) { ?>
			<div id="quotes_page_slider" class="quotes_page_slider swiper-container">
				<div class="quotes_page_slider_narrow swiper-wrapper">
					<?php foreach ($item_page['images'] as $image_i => $image) { ?>
						<div class="quotes_page_slide swiper-slide">
							<?php if ($image_i) { ?>
								<img data-src="<?= htmlspecialchars(@$image['image']); ?>" class="swiper-lazy" src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==">
							<?php } else { ?>
								<img src="<?= htmlspecialchars(@$image['image']); ?>" importance="high">
							<?php } ?>
						</div>
					<?php } ?>
				</div>
			</div>
		<?php } ?>
		<div id="quotes_page" class="block">
			<h1 class="quotes_page_title"><?= @$seo['h1']; ?></h1>
			<?php $quotes = $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'info_quotes', array('status' => 1), false, array(array('field' => 'sort_order', 'type' => 'ASC'))); ?>
			<?php if (correct_array($quotes)) { ?>
				<div class="about_quotes">
					<div class="about_quotes_items">
						<?php foreach ($quotes as $quote) { ?>
							<div class="about_quotes_item">
								<?php if (!empty($quote['link'])) { ?>
									<a href="<?= htmlspecialchars($quote['link']); ?>" class="about_quotes_point" <?= ((preg_match_all('/^http/', $quote['link'], $q_m)) ? ' target="_blank"' : ''); ?>>
										<i class="material-icons">link</i>
									<?php } else { ?>
										<div class="about_quotes_point">
										<?php } ?>
										<div class="about_quotes_text_center">
											<center>
												<div class="about_quotes_text">‘<?= @$quote['name']; ?>’</div>
											</center>
										</div>
										<?php if (!empty($quote['info'])) { ?>
											<div class="about_quotes_date">— <?= @$quote['info']; ?></div>
										<?php } ?>
										<?php if (!empty($quote['link'])) { ?>
									</a>
								<?php } else { ?>
							</div>
						<?php } ?>
					</div>
				<?php } ?>
				</div>
		</div>
	<?php } ?>
	</div>
	<div class="clear"></div>
	</div>
	<?php
	$GLOBALS['swiper'] 		= true;
	$GLOBALS['scripts'][] 	= '<script>
			$(window).on("load", function() {
				var swiper = new Swiper("#quotes_page_slider", {
					preloadImages: false,
					slidesPerView: 1,
					loop: true,
					lazy: true,
					speed: 2000,
					autoplay: {
					   delay: 5000,
					},
					effect: "fade",
					fadeEffect: {
						crossFade: true
					},
					lazy: {
						loadPrevNext: true,
					},
					resizeObserver: true,
					watchSlidesProgress: true,
					pagination: {
						el: ".swiper-pagination",
						dynamicBullets: true,
					},
					navigation: {
						nextEl: ".swiper-button-next",
						prevEl: ".swiper-button-prev",
					},
				});
			});
		</script>';
	?>