	<?php
	if (@$settings['home_hero']) {
		$home_slides = $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'info_home_slides', array('status' => 1), false, array(array('field' => 'sort_order', 'type' => 'ASC')), 100);

		$cond_array	= array('status' => 1, 'date < ' => time(), 'on_home' => 1);
		$hero_news 	= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'news', $cond_array, false, array(array('field' => 'date', 'type' => 'DESC')), 10);
		if ($hero_news or $home_slides) {
	?>
			<div class="main_slider_wrapper main_slider_<?= intval(@$settings['hero_type_home']); ?>">
				<div class="main_slider simple_swiper swiper" id="main_slider">
					<div class="swiper-wrapper">
						<?php if ($home_slides) { ?>
							<?php foreach ($home_slides as $home_slide) {
								if (!empty($home_slide['video_link'])) {
									$GLOBALS['fancybox'] = true;
								} ?>
								<div class="main_slide swiper-slide flex_block">
									<?php if ((!empty($home_slide['button_1']) and !empty($home_slide['button_1_link'])) or (!empty($home_slide['button_2']) and !empty($home_slide['button_2_link']))) { ?>
										<div class="main_slide_inner flex_block">
										<?php } else { ?>
											<a href="<?= ((!empty($home_slide['video_link'])) ? $home_slide['video_link'] : @$home_slide['link']); ?>" class="main_slide_inner flex_block" <?= ((!empty($home_slide['video_link'])) ? ' data-fancybox="home_slides"' : ''); ?>>
											<?php } ?>
											<div class="main_slide_image">
												<?php if (!empty($home_slide['video'])) { ?>
													<video autoplay loop muted playsinline width="100%" height="auto" poster="<?= htmlspecialchars($home_slide['image']); ?>">
														<source src="<?= htmlspecialchars($home_slide['video']); ?>" type="video/mp4">
													</video>
												<?php } else { ?>
													<img src="<?= ((!empty($home_slide['image'])) ? @$home_slide['image'] : '/custom/images/main_slide.jpg'); ?>" srcset="<?= ((!empty($home_slide['image'])) ? @$home_slide['image'] : '/custom/images/main_slide.jpg'); ?>, <?= ((!empty($home_slide['image_mobile'])) ? ' ' . @$home_slide['image_mobile'] . ' 1050w' : ''); ?>">
												<?php } ?>
												<?php if (!empty($home_slide['video_link'])) { ?>
													<span class="icon_video_wrapper">
														<span class="material-icons">play_arrow</span>
													</span>
												<?php } ?>
											</div>
											<?php if ((!empty($home_slide['button_1']) and !empty($home_slide['button_1_link'])) or (!empty($home_slide['button_2']) and !empty($home_slide['button_2_link'])) or !empty($home_slide['title']) or !empty($home_slide['subtitle'])) { ?>
												<div class="main_slide_titles_block flex_block">
													<div class="main_slide_titles_inner block">
														<?php if (!empty($home_slide['title'])) { ?>
															<div class="main_slide_title_1"><?= $home_slide['title']; ?></div>
														<?php } ?>
														<?php if (!empty($home_slide['subtitle'])) { ?>
															<div class="main_slide_title_2"><?= $home_slide['subtitle']; ?></div>
														<?php } ?>
														<?php if ((!empty($home_slide['button_1']) and !empty($home_slide['button_1_link'])) or (!empty($home_slide['button_2']) and !empty($home_slide['button_2_link']))) { ?>
															<div class="main_slide_titles_buttons">
																<?php if ((!empty($home_slide['button_1']) and !empty($home_slide['button_1_link']))) { ?>
																	<a href="<?= htmlspecialchars($home_slide['button_1_link']); ?>" class="btn btn-simple-2"><?= $home_slide['button_1']; ?></a>
																<?php } ?>
																<?php if ((!empty($home_slide['button_2']) and !empty($home_slide['button_2_link']))) { ?>
																	<a href="<?= htmlspecialchars($home_slide['button_2_link']); ?>" class="btn btn-simple"><?= $home_slide['button_2']; ?></a>
																<?php } ?>
															</div>
														<?php } ?>
													</div>
												</div>
											<?php } ?>
											<div class="main_slide_content inc__main_slide_content--slide">
												<div class="main_slide_content_inner block flex_block">
													<div class="main_slide_title"><?= $home_slide['name']; ?></div>
												</div>
											</div>
											<?php if ((!empty($home_slide['button_1']) and !empty($home_slide['button_1_link'])) or (!empty($home_slide['button_2']) and !empty($home_slide['button_2_link']))) { ?>
										</div>
									<?php } else { ?>
										</a>
									<?php } ?>
									<a href="#main_slider_next" class="main_slide_scroll_next easy_scroll_js">
										<svg width="32" height="66" viewBox="0 0 32 66" fill="none" xmlns="http://www.w3.org/2000/svg">
											<g clip-path="url(#clip0)">
												<path d="M16.245 5.1271e-08H15.755C14.4739 -0.000131295 13.2054 0.2521 12.0218 0.742288C10.8382 1.23248 9.76274 1.95102 8.85688 2.85688C7.95102 3.76274 7.23248 4.83818 6.74229 6.02177C6.2521 7.20536 5.99987 8.47392 6 9.755V22.245C5.99987 23.5261 6.2521 24.7946 6.74229 25.9782C7.23248 27.1618 7.95102 28.2373 8.85688 29.1431C9.76274 30.049 10.8382 30.7675 12.0218 31.2577C13.2054 31.7479 14.4739 32.0001 15.755 32H16.245C17.5261 32.0001 18.7946 31.7479 19.9782 31.2577C21.1618 30.7675 22.2373 30.049 23.1431 29.1431C24.049 28.2373 24.7675 27.1618 25.2577 25.9782C25.7479 24.7946 26.0001 23.5261 26 22.245V9.755C26.0001 8.47392 25.7479 7.20536 25.2577 6.02177C24.7675 4.83818 24.049 3.76274 23.1431 2.85688C22.2373 1.95102 21.1618 1.23248 19.9782 0.742288C18.7946 0.2521 17.5261 -0.000131295 16.245 5.1271e-08ZM25 22.127C25 27.027 21.028 31 16.127 31H15.872C14.7068 31 13.5531 30.7705 12.4766 30.3246C11.4001 29.8786 10.422 29.225 9.5982 28.4011C8.77434 27.5772 8.12085 26.599 7.67505 25.5225C7.22925 24.446 6.99987 23.2922 7 22.127V9.873C6.99987 8.70774 7.22929 7.55388 7.67515 6.47729C8.12101 5.40071 8.77459 4.42251 9.59855 3.59855C10.4225 2.77459 11.4007 2.12101 12.4773 1.67515C13.5539 1.22929 14.7077 0.999869 15.873 1H16.128C21.028 1 25 4.972 25 9.873V22.127Z" fill="white"></path>
												<path d="M16.186 6H15.813C15.3321 6.00027 14.8709 6.1915 14.531 6.53166C14.191 6.87182 14 7.33307 14 7.814V14.187C14 15.188 14.812 16 15.814 16H16.187C16.6679 15.9997 17.1291 15.8085 17.469 15.4683C17.809 15.1282 18 14.6669 18 14.186V7.814C18 7.3329 17.8089 6.8715 17.4687 6.53131C17.1285 6.19112 16.6671 6 16.186 6ZM17 14C17 14.2652 16.8946 14.5196 16.7071 14.7071C16.5196 14.8946 16.2652 15 16 15C15.7348 15 15.4804 14.8946 15.2929 14.7071C15.1054 14.5196 15 14.2652 15 14V8C15 7.73478 15.1054 7.48043 15.2929 7.29289C15.4804 7.10536 15.7348 7 16 7C16.2652 7 16.5196 7.10536 16.7071 7.29289C16.8946 7.48043 17 7.73478 17 8V14Z" fill="white"></path>
											</g>
											<g class="animate_up_down">
												<path d="M19.1746 50.1204C19.3843 49.9407 19.6999 49.965 19.8796 50.1746C20.0593 50.3843 20.0351 50.6999 19.8254 50.8796L16.3254 53.8796C16.1382 54.0401 15.8619 54.0401 15.6746 53.8796L12.1746 50.8796C11.965 50.6999 11.9407 50.3843 12.1204 50.1746C12.3001 49.965 12.6157 49.9407 12.8254 50.1204L16 52.8415L19.1746 50.1204ZM19.1746 54.1204C19.3843 53.9407 19.6999 53.965 19.8796 54.1746C20.0593 54.3843 20.0351 54.6999 19.8254 54.8796L16.3254 57.8796C16.1382 58.0401 15.8619 58.0401 15.6746 57.8796L12.1746 54.8796C11.965 54.6999 11.9407 54.3843 12.1204 54.1746C12.3001 53.965 12.6157 53.9407 12.8254 54.1204L16 56.8415L19.1746 54.1204Z" fill="#F5F5F5"></path>
											</g>
											<defs>
												<clipPath id="clip0">
													<rect width="32" height="32" fill="white"></rect>
												</clipPath>
											</defs>
										</svg>
									</a>
								</div>
							<?php } ?>
						<?php } ?>
						<?php
						if ($hero_news) {
							$item_page_news	= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'menus_items', array('status' => 1, 'controllers_id' => 3));
							if ($item_page_news) {
								$item_page_news = $item_page_news[0];
						?>
								<?php foreach ($hero_news as $hero_new) { ?>
									<!-- inc added next two lines to fix broken link for the article with an external link -->
									<?php if (empty(@$hero_new['link'])) {
										$hero_new['link'] = @$lang_alias . @$item_page_news['alias'] . '/' . @$hero_new['alias'];
									} ?>
									<?php $hero_new['link'] = trim($hero_new['link']);
									if (empty(@$hero_new['link'])) {
										$hero_new['link'] = '#';
									} ?>

									<div class="main_slide swiper-slide flex_block">
										<!-- inc changed href value to fix broken link for articles with external link -->
										<a href="<?= htmlspecialchars($hero_new['link']); ?>" class="main_slide_inner flex_block">
											<div class="main_slide_image">
												<img src="<?= ((!empty($hero_new['image'])) ? @$hero_new['image'] : '/template/images/main_slide.jpg'); ?>">
												<?php if (false) { ?>
													<span class="icon_video_wrapper">
														<span class="material-icons">play_arrow</span>
													</span>
												<?php } ?>
											</div>
											<div class="main_slide_content inc__main_slide_content--news">
												<div class="main_slide_content_inner block flex_block">
													<div class="main_slide_title"><?= $hero_new['name']; ?></div>
													<div class="inc__preview-text"><?= @$hero_new['preview']; ?></div>
													<div class="main_slide_date"><?= date('d/m/Y', @$hero_new['date']); ?></div>
												</div>
											</div>
										</a>
										<a href="#main_slider_next" class="main_slide_scroll_next easy_scroll_js">
											<svg width="32" height="66" viewBox="0 0 32 66" fill="none" xmlns="http://www.w3.org/2000/svg">
												<g clip-path="url(#clip0)">
													<path d="M16.245 5.1271e-08H15.755C14.4739 -0.000131295 13.2054 0.2521 12.0218 0.742288C10.8382 1.23248 9.76274 1.95102 8.85688 2.85688C7.95102 3.76274 7.23248 4.83818 6.74229 6.02177C6.2521 7.20536 5.99987 8.47392 6 9.755V22.245C5.99987 23.5261 6.2521 24.7946 6.74229 25.9782C7.23248 27.1618 7.95102 28.2373 8.85688 29.1431C9.76274 30.049 10.8382 30.7675 12.0218 31.2577C13.2054 31.7479 14.4739 32.0001 15.755 32H16.245C17.5261 32.0001 18.7946 31.7479 19.9782 31.2577C21.1618 30.7675 22.2373 30.049 23.1431 29.1431C24.049 28.2373 24.7675 27.1618 25.2577 25.9782C25.7479 24.7946 26.0001 23.5261 26 22.245V9.755C26.0001 8.47392 25.7479 7.20536 25.2577 6.02177C24.7675 4.83818 24.049 3.76274 23.1431 2.85688C22.2373 1.95102 21.1618 1.23248 19.9782 0.742288C18.7946 0.2521 17.5261 -0.000131295 16.245 5.1271e-08ZM25 22.127C25 27.027 21.028 31 16.127 31H15.872C14.7068 31 13.5531 30.7705 12.4766 30.3246C11.4001 29.8786 10.422 29.225 9.5982 28.4011C8.77434 27.5772 8.12085 26.599 7.67505 25.5225C7.22925 24.446 6.99987 23.2922 7 22.127V9.873C6.99987 8.70774 7.22929 7.55388 7.67515 6.47729C8.12101 5.40071 8.77459 4.42251 9.59855 3.59855C10.4225 2.77459 11.4007 2.12101 12.4773 1.67515C13.5539 1.22929 14.7077 0.999869 15.873 1H16.128C21.028 1 25 4.972 25 9.873V22.127Z" fill="white"></path>
													<path d="M16.186 6H15.813C15.3321 6.00027 14.8709 6.1915 14.531 6.53166C14.191 6.87182 14 7.33307 14 7.814V14.187C14 15.188 14.812 16 15.814 16H16.187C16.6679 15.9997 17.1291 15.8085 17.469 15.4683C17.809 15.1282 18 14.6669 18 14.186V7.814C18 7.3329 17.8089 6.8715 17.4687 6.53131C17.1285 6.19112 16.6671 6 16.186 6ZM17 14C17 14.2652 16.8946 14.5196 16.7071 14.7071C16.5196 14.8946 16.2652 15 16 15C15.7348 15 15.4804 14.8946 15.2929 14.7071C15.1054 14.5196 15 14.2652 15 14V8C15 7.73478 15.1054 7.48043 15.2929 7.29289C15.4804 7.10536 15.7348 7 16 7C16.2652 7 16.5196 7.10536 16.7071 7.29289C16.8946 7.48043 17 7.73478 17 8V14Z" fill="white"></path>
												</g>
												<g class="animate_up_down">
													<path d="M19.1746 50.1204C19.3843 49.9407 19.6999 49.965 19.8796 50.1746C20.0593 50.3843 20.0351 50.6999 19.8254 50.8796L16.3254 53.8796C16.1382 54.0401 15.8619 54.0401 15.6746 53.8796L12.1746 50.8796C11.965 50.6999 11.9407 50.3843 12.1204 50.1746C12.3001 49.965 12.6157 49.9407 12.8254 50.1204L16 52.8415L19.1746 50.1204ZM19.1746 54.1204C19.3843 53.9407 19.6999 53.965 19.8796 54.1746C20.0593 54.3843 20.0351 54.6999 19.8254 54.8796L16.3254 57.8796C16.1382 58.0401 15.8619 58.0401 15.6746 57.8796L12.1746 54.8796C11.965 54.6999 11.9407 54.3843 12.1204 54.1746C12.3001 53.965 12.6157 53.9407 12.8254 54.1204L16 56.8415L19.1746 54.1204Z" fill="#F5F5F5"></path>
												</g>
												<defs>
													<clipPath id="clip0">
														<rect width="32" height="32" fill="white"></rect>
													</clipPath>
												</defs>
											</svg>
										</a>
									</div>
								<?php } ?>
							<?php } ?>
						<?php } ?>
					</div>
					<div class="swiper-navigation flex_block">
						<?php if (in_array(intval(@$settings['hero_type_home']), array(1, 5, 6))) { ?>
							<div class="swiper-button-prev"><svg width="86" height="40">
									<use xlink:href="/custom/images/icons.svg#arrow_l"></use>
								</svg></div>
							<div class="swiper-pagination"></div>
							<div class="swiper-button-next"><svg width="86" height="40">
									<use xlink:href="/custom/images/icons.svg#arrow_r"></use>
								</svg></div>
						<?php } else { ?>
							<div class="swiper-button-prev"><svg width="30" height="51">
									<use xlink:href="/custom/images/icons.svg#arrow-l"></use>
								</svg></div>
							<div class="swiper-pagination"></div>
							<div class="swiper-button-next"><svg width="30" height="51">
									<use xlink:href="/custom/images/icons.svg#arrow-r"></use>
								</svg></div>
						<?php } ?>
					</div>
				</div>
			</div>
			<div id="main_slider_next"></div>
			<style>
				main {
					margin-top: 0px;
				}
			</style>
			<?php
			$GLOBALS['swiper'] = true;
			$GLOBALS['scripts'][] = "<script>
			$(window).on('load', function() {
				var swiper = new Swiper('#main_slider', {
					preloadImages: false,
					lazy: true,
					lazy: {loadPrevNext: true,},
					resizeObserver: true,
					watchSlidesProgress: true,
					pagination: {
						el: '.swiper-pagination',
						clickable: true,
					},
					navigation: {
						nextEl: '.swiper-button-next',
						prevEl: '.swiper-button-prev',
					},
				});
			});
		</script>";
			?>
	<?php }
	} ?>

	<?php include('pages/article_content__view.php'); ?>