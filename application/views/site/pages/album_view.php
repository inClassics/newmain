	<div id="content_wrapper" class="wrapper_block content_wrapper">
		<div id="content" class="block content_block">
			<h1 class="area_page_title"><?= @$seo['h1']; ?></h1>

			<div class="album_head_block">
				<?php if ($album['image']) { ?>
					<div class="album_head_image">
						<div class="album_head_image_inner">
							<img src="<?= ((!empty($album['image'])) ? '/uploads/albums/' . @$album['image'] : ''); ?>">
						</div>
					</div>
				<?php } ?>
				<div class="album_head_content">
					<div class="album_head_content_inner">
						<div class="content_text">
							<?php if (!empty($album['date'])) { ?>
								<div><strong><?= @$translations['release_year']; ?>:</strong> <?= date('Y', @$album['date']); ?></div>
							<?php } ?>
							<?php if (!empty($album['label'])) { ?>
								<div><strong><?= @$translations['label']; ?>:</strong> <?= @$album['label']; ?></div>
							<?php } ?>
						</div>

						<?php if (!empty($album['shop_link'])) { ?>
							<div class="album_head_content_button">
								<a href="<?= htmlspecialchars($album['shop_link']); ?>" class="btn btn-simple btn-block" target="_blank"><?= @$translations['buy_cd']; ?></a>
							</div>
						<?php } ?>
						<?php if (correct_array($album['accordions'])) { ?>
							<div class="accordion_items accordion_items_js">
								<?php $n = 0;
								foreach ($album['accordions'] as $accordion_i => $accordion) {
									$n++; ?>
									<div class="accordion_item accordion_item_js">
										<a href="#" class="accordion_item_title accordion_item_title_js<?= (($n == 1) ? ' active' : ''); ?>"><?= @$accordion['name']; ?></a>
										<div class="accordion_item_content accordion_item_content_js" <?= (($n == 1) ? ' style="display: block;"' : ''); ?>>
											<?php if ($accordion_i == 'performers' and correct_array(@$persons)) { ?>
												<div class="people_items">
													<?php foreach ($persons as $person) { ?>
														<?php include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/persons_item.php'); ?>
													<?php } ?>
												</div>
											<?php } ?>
											<div class="content_text">
												<?= @$accordion['content']; ?>
											</div>
										</div>
									</div>
								<?php } ?>
							</div>
						<?php } ?>
					</div>
				</div>
			</div>

			<?php if (!empty($album['spotify']) or correct_array($album['services'])) { ?>
				<div class="title_semibig"><?= @$translations['listen_online']; ?></div>

				<div class="album_listen_block">
					<?php if (!empty($album['spotify'])) { ?>
						<div class="album_listen_iframe">
							<div class="album_listen_iframe_inner">
								<iframe src="<?= htmlspecialchars($album['spotify']); ?>" width="100%" height="320px" frameborder="0"></iframe>
							</div>
						</div>
					<?php } ?>
					<?php if (correct_array($album['services'])) { ?>
						<div class="album_listen_services">
							<div class="album_listen_services_inner">
								<div class="album_services_items">
									<?php foreach ($album['services'] as $service) { ?>
										<div class="album_services_item">
											<div class="album_services_item_inner">
												<a href="<?= htmlspecialchars($service['link']); ?>" class="album_services_item_link" target="_blank">
													<img src="<?= htmlspecialchars($service['image']); ?>" alt="<?= htmlspecialchars(@$service['name']); ?>" title="<?= htmlspecialchars(@$service['name']); ?>">
												</a>
											</div>
										</div>
									<?php } ?>
								</div>
							</div>
						</div>
					<?php } ?>
				</div>
			<?php } ?>

			<?php if (correct_array($album['quotes'])) { ?>
				<div class="title_semibig"><?= @$translations['reviews_and_impressions']; ?></div>

				<div class="swiper quotes_slider" id="quotes_slider">
					<div class="swiper-wrapper">
						<?php foreach ($album['quotes'] as $quote) { ?>
							<div class="swiper-slide quotes_slide">
								<div class="quotes_slide_inner">
									<div class="quotes_slide_text"><?= @$quote; ?></div>
								</div>
							</div>
						<?php } ?>
					</div>

					<div class="swiper-button-next"></div>
					<div class="swiper-button-prev"></div>
				</div>
			<?php
				$GLOBALS['swiper'] = true;
				$GLOBALS['scripts'][] = "<script>
				$(window).on('load', function() {
					var swiper = new Swiper('#quotes_slider', {
						preloadImages: false,
						slidesPerView: 1,
						loop: false,
						lazy: true,
						lazy: {
							loadPrevNext: true,
						},
						navigation: {
							nextEl: '.swiper-button-next',
							prevEl: '.swiper-button-prev',
						},
					});
				});
			</script>";
			}
			?>

			<?php if (!empty($album['content'])) { ?>
				<div class="article_content_text">
					<div class="content_text"><?= @$album['content']; ?></div>
				</div>
			<?php } ?>

			<?php if (@$albums) { ?>
				<div class="items_also_block">
					<div class="title_semibig"><?= @$translations['also']; ?></div>

					<div class="albums_items masonry_lazy_loading items_also album_items_js">
						<?php
						foreach ($albums as $albums_item) {
							include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/albums_item.php');
						}
						?>
					</div>
					<div class="btn-container text-center">
						<a href="<?= @$lang_alias . @$item_page['alias']; ?>" class="btn btn-simple-filled"><?= @$translations['see_all']; ?></a>
					</div>
				</div>

				<?php
				$GLOBALS['fancybox']	= true;
				$GLOBALS['masonry']		= true;
				$GLOBALS['scripts'][]	= '<script>
					var $grid = $(".album_items_js").masonry({});
					$grid.imagesLoaded().progress(function(){
						$grid.masonry("layout");
					});
					
					$grid.one("layoutComplete", function( event, laidOutItems ) {
						$(".album_items_js").addClass("loaded");
					} );
				</script>';
				?>
			<?php } ?>
		</div>
		<div class="clear"></div>
	</div>