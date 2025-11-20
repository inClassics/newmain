	<div id="content_wrapper" class="wrapper_block content_wrapper">
		<div id="content" class="block content_block">
			<h1 class="area_page_title"><?= @$seo['h1']; ?></h1>


			<?php

			function truncateWords($string, $word_limit = 10, $suffix = '...')
			{
				// Remove <img> and <iframe> tags
				$string = preg_replace('/<img[^>]*>|<iframe[^>]*>.*?<\/iframe>/i', '', $string);

				// Optionally, strip other HTML tags (if you want to remove all HTML tags, you can uncomment the line below)
				// $string = strip_tags($string);

				// Split the string into an array of words
				$words = explode(' ', $string);

				// Check if the number of words exceeds the limit
				if (count($words) > $word_limit) {
					// Truncate the array and add the suffix
					return implode(' ', array_slice($words, 0, $word_limit)) . $suffix;
				} else {
					// If the word count is within the limit, return the string as is
					return $string;
				}
			}



			$inc_performers = isset($album['accordions']['performers']) ? $album['accordions']['performers'] : [];
			$inc_about_album = isset($album['accordions']['tracks']) ? $album['accordions']['tracks'] : [];
			$inc_beihind_scenes = isset($album['accordions']['performers']['content']) ? $album['accordions']['performers']['content'] : [];


			$inc_album_content = !empty($album['content']) ?  json_decode($album['content'], true) : '';


			$behindTheSceneseEmbed;
			$scoreImg;
			$scoreDownload = $inc_album_content[2]['items'] ?? null;
			if (is_array($inc_album_content) && !empty($inc_album_content)) {
				foreach ($inc_album_content as $content) {

					$content['type'] == 'images' ? $scoreImg = $content : $behindTheSceneseEmbed = $content;
				}
			}

			?>
			<div class="album_head_block album_head_block--inc-mod">
				<?php if ($album['image']) { ?>
					<div class="album_head_image">
						<div class="album_head_image_inner" data-speed="1.2">

							<?php if (!empty($behindTheSceneseEmbed['text'])) {
								echo $behindTheSceneseEmbed['text'];
							} else { ?>
								<img src="<?= ((!empty($album['image'])) ? '/uploads/albums/' . @$album['image'] : ''); ?>">



							<?php } ?>
						</div>
						<div class="content_text">
							<?php if (!empty($album['date'])) { ?>
								<div><strong><?= @$translations['release_year']; ?>:</strong> <?= date('Y', @$album['date']); ?></div>
							<?php } ?>
							<?php if (!empty($album['label'])) { ?>
								<div><strong><?= @$translations['label']; ?>:</strong> <?= @$album['label']; ?></div>
							<?php } ?>
						</div>

					</div>
				<?php } ?>
				<div class="album_head_content" data-speed="0.8">
					<div class="album_head_content_inner">


						<?php if (!empty($album['shop_link'])) { ?>
							<div class="album_head_content_button">
								<a href="<?= htmlspecialchars($album['shop_link']); ?>" class="btn btn-simple btn-block" target="_blank"><?= @$translations['buy_cd']; ?></a>
							</div>
						<?php } ?>

						<?php if (!empty($album['spotify']) or correct_array($album['services'])) { ?>
							<div class="title_semibig"><?= @$translations['listen_online']; ?></div>

							<div class="album_listen_block">

								<?php if (correct_array($album['services'])) { ?>
									<div class="album_listen_services">
										<div class="album_listen_services_inner">
											<div class="inc__albums-item--services--items inc__service-icon-trigger--js">
												<?php foreach ($album['services'] as $service) { ?>
													<div class="inc__albums-item--services--item">
														<div class="album_services_item_inner">
															<a href="<?= htmlspecialchars($service['link']); ?>" data-service="<?= htmlspecialchars(@$service['name']); ?>" class="inc__albums-item--services__item-link" target="_blank">
																<p class="inc__albums-item--services__title"><?= htmlspecialchars(@$service['name']); ?></p>

																<p class="inc__albums-item--services__btn-text btn">Play</p>

															</a>
														</div>
													</div>
												<?php } ?>
											</div>
										</div>
									</div>
								<?php } ?>



								<?php if (!empty($album['spotify'])) { ?>
									<div class="album_listen_iframe">
										<div class="album_listen_iframe_inner">
											<iframe src="<?= htmlspecialchars($album['spotify']); ?>" width="100%" height="320px" frameborder="0"></iframe>
										</div>
									</div>
								<?php } ?>


							</div>
						<?php } ?>



					</div>
				</div>
			</div>


			<div class="inc__single-album--content-top">
				<div class="inc__single-album--content-top__tw">

					<h2 class="inc__single-album--content-top__title"><?= isset($inc_about_album['name']) ? $inc_about_album['name'] : ''; ?></h2>

					<div class="inc__single-album--content-top__cw">



						<div class="content_text">
							<?= isset($inc_about_album['content']) ? $inc_about_album['content'] : ''; ?>

						</div>
					</div>
				</div>
				<?php if (isset($inc_performers) and correct_array(@$persons)) { ?>

					<div class="people_items" data-speed="0.9">
						<h3 class="people_items--name"><?= $inc_performers['name'] ?></h3>
						<div class="people_items--people-w">
							<?php foreach ($persons as $person) { ?>
								<?php include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/persons_item.php'); ?>
							<?php } ?>
						</div>
					</div>
				<?php } ?>

			</div>






			<?php if (!empty($scoreImg['images'])) { ?>
				<div class="inc__album-page--scores-wrapper">
					<h3>Scores</h3>

					<?php $GLOBALS['fancybox'] = true;
					$GLOBALS['swiper'] = true;
					$imageCount = count($scoreImg['images']);

					?>
					<div class="article_image_wrapper_block article_image_wrapper_block--in-album">
						<div class="article_image_block">
							<?php $slider_id = 'article_slider_1' ?>
							<div class="article_image_block_slider_wrapper">
								<div class="swiper article_image_block_slider simple_swiper" id="<?= $slider_id ?>">
									<div class="swiper-wrapper">
										<?php foreach ($scoreImg['images'] as $i_i => $image) { ?>
											<div class="swiper-slide">
												<a href="<?= $image ?>" data-fancybox="<?= $slider_id ?>">


													<img src="<?= @$image; ?>" loading="lazy">



												</a>
											</div>
										<?php }
										?>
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

						</div>
						<div class="clear"></div>
					</div>

					<?php if (empty($scoreDownload[1]['file'])) {
					?>
				</div>
			<?php
					}
			?>
			<script>
				window.addEventListener('load', function() {
					var swiderOptionsWide = {
						slidesPerView: <?php echo ($imageCount > 1) ? '2' : '1'; ?>,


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
							lazyImageReady: function(swiper) {
								swiper.update();
							}
						}
					};

					var swiderOptionsNarrow = {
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
							lazyImageReady: function(swiper) {
								swiper.update();
							}
						}
					};

					new Swiper('#article_slider_1', swiderOptionsWide);
				});
			</script>
		<?php
			}
		?>

		<?php if (is_array($scoreDownload) && !empty($scoreDownload) && !empty($scoreDownload[1]['file'])) {
		?>

			<?php if (empty($scoreImg['images'])) { ?>
				<div class="inc__album-page--scores-wrapper">
				<?php } ?>
				<h5>Downloads</h5>



				<div class="press_items--wrapper">



					<div class="items_also press_items press_items_center">

						<div class="press_item">
							<div class="press_item_button_simple">
								<a href="<?= $scoreDownload[1]['file'] ?>" class="btn btn-simple btn-block"><?= $scoreDownload[1]['button'] ?></a>
							</div>
							<a href="<?= $scoreDownload[1]['file'] ?>" class="press_item_link" target="_blank">
								<div class="press_item_image">
									<div class="press_item_image_narrow">
										<img src="<?= $scoreDownload[1]['image'] ?>">
									</div>
								</div>
								<div class="press_item_content_block">
									<div class="press_item_content">
										<div class="press_item_content_text">
											<div class="press_item_title"><?= $scoreDownload[1]['name'] ?></div>
										</div>
									</div>
								</div>
							</a>
						</div>
					</div>
				</div>


			<?php } ?>

				</div> <!-- closes the --scores-wrapper -->



				<?php


				// Check if quotes exist and are in the correct format
				if (correct_array($album['quotes'])) {
					$inc_quote_text = array(); // Initialize the array
					$quote_auth = array(); // Initialize the array
					$quote_count = count($album['quotes']);




					// Loop through the quotes
					foreach ($album['quotes'] as $index => $quote) {
						// Add each $quote to the $inc_quote_text array
						$inc_quote_text[] = $quote; // Adds $quote to the array

						$dom = new DOMDocument;
						libxml_use_internal_errors(true); // Suppress warnings for malformed HTML
						$dom->loadHTML($quote);
						libxml_clear_errors();

						// Get all <em> elements
						$emTags = $dom->getElementsByTagName('em');
						$emTexts = [];

						foreach ($emTags as $tag) {
							$quote_auth[] = $tag->nodeValue; // Extracts the text within the <em> tags
						}
					}

				?>

					<!-- quote start -->

					<div id="album-item-page-quotes" class="inc__quote--wrapper inc__quote--wrapper__album">
						<div class="inc__quote--items">
							<div class="inc__quote--item">
								<div class="inc__quote--left">
									<img class="inc__quote--icon__open" src="/custom/images/quote-black.svg">

									<div class="inc__quote--left--content">

										<?php if (correct_array($inc_quote_text)) {



											foreach ($inc_quote_text as $index => $quote) {


										?>


												<div class="inc__quote--left--text" data-quote="<?= $index ?>">
													<p><?= $quote ?></p>
												</div>


										<?php
											}
										} ?>

										<!-- add quote here in <p></p> -->

									</div>
								</div>

								<div class="inc__quote--right">
									<div class="inc__quote--right--content">
										<?php
										foreach ($quote_auth as $index => $quote_author) {

										?>


											<p class="inc__quote--author" data-quote="<?= $index ?>"><?= $quote_author ?></p>



										<?php
										}
										?>


									</div>
									<img class=" inc__quote--icon__close" src="/custom/images/quote-white.svg">
								</div>
							</div>
						</div>

						<div class="inc__quote--btn-wrapper">

							<?php if ($quote_count > 1) { ?>
								<div class="inc__quote--buttons">
									<div class="inc__quote--btn inc__quote--btn__prev"><span class="material-icons"> west </span></div>
									<div class="inc__quote--btn inc__quote--btn__next"><span class="material-icons"> east </span></div>
								</div>

								<div class="inc__quote--counter">

									<p><span class="inc__quote--slidecount__current">1</span> /<span class="inc__quote--slidecount__total"><?= $quote_count ?></span></p>
								</div>
							<?php } ?>

						</div>
					</div>


					<!-- quote end -->
				<?php


				}
				?>




				<?php if (!empty($inc_beihind_scenes)) { ?>
					<div class="inc__album--bts-container">
						<div class="content_text">
							<h3>Behind the Scenes</h3>
							<?= $inc_beihind_scenes ?>
						</div>
					</div>
				<?php } ?>




				<?php if (@$albums) { ?>
					<div class="items_also_block items_also_block__albums-page">

						<div class="title_semibig"><?= @$translations['more_recordings']; ?></div>


						<div class="inc__albums--list inc__albums-item--wrapper">
							<?php foreach ($albums as $albums_item) {
								$albums_item['services'] = $this->site_model->albums_services($albums_item['services']);
							?>

								<div class="inc__albums-item">


									<div class="inc__albums-item--content">
										<div class="inc__albums-item--right--title"><span><?= @$albums_item['name']; ?></span>
											<?php if (correct_array($albums_item['services'])) { ?>
												<div class="inc__albums-item--services-wrapper inc__service-icon-trigger--js">
													<?php foreach ($albums_item['services'] as $service) { ?>


														<a href="<?= htmlspecialchars($service['link']); ?>" class="inc__albums-item--services__item-link" target="_blank" data-service="<?= htmlspecialchars(@$service['name']); ?>">

														</a>


													<?php } ?>
												</div>
											<?php } ?>
										</div>
										<div class="inc__albums-item--right--text"><?= !empty($albums_item['tracks']) ? truncateWords($albums_item['tracks'], $word_limit = 12, $suffix = '...') : ''; ?></div>

										<div class="inc__albums-item--btn-container">
											<a href="<?= @$lang_alias . @$item_page['alias'] . '/' . @$albums_item['alias']; ?>" class=""><?= @$translations['read_more_album']; ?></a>


										</div>
									</div>


								</div>


							<?php } ?>
						</div>

						<div class="btn-container text-center">
							<a href="<?= @$lang_alias . @$item_page['alias']; ?>" class="btn btn-simple-filled"><?= @$translations['see_all']; ?></a>
						</div>
					</div>


				<?php } ?>
		</div>
		<div class="clear"></div>
	</div>