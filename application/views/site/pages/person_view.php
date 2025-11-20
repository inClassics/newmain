	<div class="wrapper_block content_wrapper <?= ((!empty($GLOBALS['settings']['person_with_full_content'])) ? ' ' . 'inc__person-text-image' : '') ?>">
		<div class="block content_block">
			<div class="person_block">
				<div class="person_image_block">
					<div class="person_image_inner">
						<?php if (!empty($GLOBALS['settings']['person_with_full_content'])) { ?>

							<?php if (!empty($person['image'])) { ?>
								<div class="person_image">
									<img src="<?= $person['image']; ?>">
								</div>
							<?php }
						} else { ?>
							<?php if (!empty($person['image'])) { ?>
								<div class="person_image">
									<img src="/uploads/persons/1280w/<?= $person['image']; ?>">
								</div>
						<?php }
						}
						?>


						<div class="person_name"><?= @$person['name']; ?></div>
						<div class="person_position"><?= @$person['position']; ?></div>
						<?php if (correct_array(@$person['socials'])) { ?>
							<div class="person_socials">
								<ul>
									<?php foreach ($person['socials'] as $social) { ?>
										<li>
											<a href="<?= @$social['link']; ?>" target="_blank">
												<?php if (!empty($social['image'])) { ?>
													<img src="<?= $social['image']; ?>">
												<?php } else { ?>
													<svg width="<?= @$social['width']; ?>" height="<?= @$social['height']; ?>">
														<use xlink:href="<?= $social['icon']; ?>"></use>
													</svg>
												<?php } ?>
											</a>
										</li>
									<?php } ?>
								</ul>
							</div>
						<?php } ?>
					</div>
				</div>

				<?php if (!empty($GLOBALS['settings']['person_with_full_content'])) {
					$jsonString = $person['content'];
					$decodedArray = json_decode($jsonString, true);

					if ($decodedArray !== null) {
				?>


						<div class="inc__person-content">
							<?php

							$array_swipers = array();
							$array_galleries = array();

							foreach ($decodedArray as $key => $contentItem) {
								if ($contentItem['type'] === 'text') {
							?>
									<div class="article_content_block<?= ((!empty($contentItem['class'])) ? ' ' . @$contentItem['class'] : '') ?>">
										<div class="article_content_text">
											<div class="content_text"><?= $contentItem['text']; ?></div>
										</div>
									</div>
									<?php
								} else if ($contentItem['type'] === 'images') {
									if (isset($contentItem['images'])) {

										$imagesScheme = $contentItem["scheme"];


										if ($imagesScheme === 'gallery') {
											$gallery_id = 'gallery_photos_' . (count($array_galleries) + 1); ?>
											<div class="article_image_wrapper_block<?= ((!empty($contentItem['class'])) ? ' ' . @$contentItem['class'] : '') ?>">
												<div class="article_image_block block">
													<div class="gallery_photos masonry_lazy_loading" id="<?= $gallery_id ?>">
														<?php foreach ($contentItem['images'] as $i_i => $image) { ?>
															<div class="gallery_photo">
																<div class="gallery_photo_inner">
																	<?php include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/article_image_item.php'); ?>
																</div>
															</div>
														<?php }
														$array_galleries[] = array('id' => $gallery_id, 'type' => 'wide'); ?>
													</div>
												</div>
												<div class="clear"></div>
											</div>
										<?php
										} else {
										?>
											<div class="article_image_wrapper_block<?= ((!empty($contentItem['class'])) ? ' ' . @$contentItem['class'] : '') ?>">
												<div class="article_image_block">
													<?php if (count(@$contentItem['images']) > 1) {
														$slider_id = 'article_slider_' . (count($array_swipers) + 1); ?>
														<div class="article_image_block_slider_wrapper">
															<div class="swiper article_image_block_slider simple_swiper" id="<?= $slider_id ?>">
																<div class="swiper-wrapper">
																	<?php foreach ($contentItem['images'] as $i_i => $image) { ?>
																		<div class="swiper-slide">
																			<?php include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/article_image_item.php'); ?>
																		</div>
																	<?php }
																	$array_swipers[] = array('id' => $slider_id, 'type' => 'wide'); ?>
																</div>

																<div class="swiper-button-prev"><svg width="30" height="51">
																		<use xlink:href="/custom/images/icons.svg#arrow-l"></use>
																	</svg></div>
																<div class="swiper-button-next"><svg width="30" height="51">
																		<use xlink:href="/custom/images/icons.svg#arrow-r"></use>
																	</svg></div>
																<div class="swiper-pagination"></div>
															</div>
														</div>
													<?php } else { ?>
														<?php foreach ($contentItem['images'] as $i_i => $image) { ?>
															<?php include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/article_image_item.php'); ?>
														<?php } ?>
													<?php } ?>
												</div>
												<div class="clear"></div>
											</div>
						<?php
										}
									}
								}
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
						}
						?>
						</div>
					<?php } else { ?>
						<?php if (!empty($person['content'])) { ?>
							<div class="person_info_block">
								<div class="person_info_inner">
									<div class="content_text">
										<?= @$person['content']; ?>
									</div>
								</div>
							</div>
					<?php }
					} ?>
			</div>

			<?php if (!empty($item_page_events) and @$total_events > 0) { ?>
				<div class="title_big" id="events"><?= @$translations['events']; ?></div>
				<div class="<?= ((@$item_page_events['events_types_id'] == 4) ? 'events_itms' : 'events_items'); ?>">
					<?php
					if (correct_array($events)) {
						$item_page_save = $item_page;
						$item_page 		= $item_page_events;
						foreach ($events as $events_item) {
							include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/events_item.php');
						}
						$item_page 		= $item_page_save;
					}
					?>
				</div>
				<div class="text_center pagination ajax_items_pagination_js" data-area="events">
					<?= @$this->pagination->create_links(); ?>
				</div>
			<?php } ?>

			<div class="clear"></div>
		</div>
	</div>