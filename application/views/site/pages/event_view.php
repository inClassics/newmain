	<?php if (!empty($event['image'])) { ?>
		<div id="main_slide_wrapper">
			<div id="event_page_main_slide" class="event_page_main_slide_blue">
				<img src="<?= htmlspecialchars(@$event['image']); ?>" srcset="<?= @$event['image']; ?>, <?= ((!empty($event['image_mobile'])) ? ' ' . @$event['image_mobile'] . ' 1050w' : ''); ?>" alt="<?= htmlspecialchars(@$event['name']); ?>">
			</div>
			<?php if (!empty($event['video'])) {
				$GLOBALS['fancybox'] = true; ?>
				<a href="<?= htmlspecialchars(@$event['video']); ?>" data-fancybox="home_video">
					<span class="icon_video_wrapper">
						<span class="material-icons">play_arrow</span>
					</span>
				</a>
			<?php } ?>
			<div class="clear"></div>
		</div>
	<?php } ?>

	<div class="wrapper_block content_wrapper event_page_content_wrapper">
		<div class="block content_block">
			<div class="event_page">
				<div class="event_page_left <?= correct_array(@$event['content']) ? '' : 'event_page_left--full-width' ?> ">
					<div class="event_page_left_inner">

						<?php if (!empty($design_options['show_label'])) { ?>

							<div class="inc_event-label__in-item">
								<?php
								$labelIDNum = ((!empty($GLOBALS['events_labels'][@$event['events_labels_id']])) ?  $GLOBALS['events_labels'][@$event['events_labels_id']]['id'] : '');
								$labelIdClass = !empty($labelIDNum) ? ' inc_event-label__in-item--label__' . $labelIDNum : ''; ?>


								<div class="inc_event-label__in-item--label<?= $labelIdClass ?>" data-labelid='<?= $labelIDNum ?>'>
									<?= ((!empty($GLOBALS['events_labels'][@$event['events_labels_id']])) ? $GLOBALS['events_labels'][$event['events_labels_id']]['name'] : ''); ?>
								</div>
							</div>
						<?php } ?>


						<div class="event_page_left_title"><?= @$event['name']; ?></div>
						<?php if (correct_array(@$persons)) { ?>
							<div class="event_page_labels">
								<?php foreach ($persons as $person) { ?>
									<a href="<?= $lang_alias . @$persons_page_alias; ?>/<?= @$person['alias']; ?>" class="event_page_label">
										<?= @$person['name']; ?>
									</a>
								<?php } ?>
							</div>
						<?php } ?>

						<div class="event_info_items">
							<div class="event_info_item event_info_item__date">
								<span class="inc__icon">

									<?php if (isset($GLOBALS['design_options']['event-item__event-icon'])  && !empty($GLOBALS['design_options']['event-item__event-icon'])) { ?>
										<?= $GLOBALS['design_options']['event-item__event-icon']['text'] ?? '' ?>
									<?php } ?>

								</span>
								<div class="event_info_item_content_block">
									<div class="event_info_item_title">

										<?= format_single_date($event['inc_date_start']) ?>

										<?php if (!empty($event['inc_time_start'])): ?>
											<?= '<span>' . format_single_time($event['inc_time_start']) . '</span>' ?>
										<?php endif; ?>

										<?php if (!empty($event['inc_date_end']) or !empty($event['inc_time_end'])): ?>
											<?= '—' ?>
										<?php endif; ?>
										<?php if (!empty($event['inc_date_end'])): ?>
											<?= format_single_date($event['inc_date_end']) ?>
										<?php endif; ?>

										<?php if (!empty($event['inc_time_end'])): ?>
											<?= '<span>' . format_single_time($event['inc_time_end']) . '</span>' ?>
										<?php endif; ?>
									</div>
								</div>
							</div>




							<?php
							$locationParts = array_filter([
								@$event['location_name'],
								@$event['city'],
								@$event['location']
							]);

							$googleQuery = implode(', ', $locationParts);
							$hasLocationData = !empty($locationParts);
							?>

							<?php if ($hasLocationData): ?>
								<a href="https://www.google.com/maps/search/<?= htmlspecialchars($googleQuery); ?>" class="event_info_item event_info_item__location" target="_blank">
									<span class="inc__icon">
										<?php if (!empty($GLOBALS['design_options']['event-item__location-icon'])): ?>
											<?= $GLOBALS['design_options']['event-item__location-icon']['text'] ?? '' ?>

										<?php endif; ?>
									</span>

									<div class="event_info_item_content_block">
										<?php
										$parts = [];

										if (!empty($event['location_name'])) {
											$parts[] = '<span class="inc__event_info--name-city__name">' . htmlspecialchars($event['location_name']) . '</span>';
										}

										if (!empty($event['city'])) {
											$parts[] = '<span class="inc__event_info--name-city__city">' . htmlspecialchars($event['city']) . '</span>';
										}
										?>



										<?php if (!empty($parts)): ?>
											<div class="event_info_item_title color_orange inc__event_info--name-city">
												<?= implode(', ', $parts) ?>
											</div>
										<?php endif; ?>

										<?php if (!empty($event['location_country'])) {
											echo '<span class="inc__event_info--name-city__country">' . htmlspecialchars($event['location_country']) . '</span>'; ?>
											<style>
												a:hover .inc__event_info--name-city__country {
													text-decoration: underline;
												}
											</style>

										<?php } ?>



										<?php if (!empty($event['location'])): ?>
											<div class="event_info_item_text inc__event_info--address"><?= htmlspecialchars($event['location']) ?></div>
										<?php endif; ?>
									</div>
								</a>
							<?php endif; ?>
							<?php if (!empty(@$event['phone'])) { ?>
								<a href="tel:<?= htmlspecialchars(preg_replace('/[^0-9\+]/', '', @$event['phone'])); ?>" class="event_info_item event_info_item__phone">
									<span class="inc__icon">

										<?php if (isset($GLOBALS['design_options']['event-item__phone-icon'])  && !empty($GLOBALS['design_options']['event-item__phone-icon'])) { ?>


											<?= $GLOBALS['design_options']['event-item__phone-icon']['text'] ?? '' ?>
										<?php } ?>

									</span>
									<div class="event_info_item_content_block">
										<div class="event_info_item_title inc__event_info--phone"><?= @$event['phone']; ?></div>
									</div>
								</a>
							<?php } ?>
							<?php if (!empty(@$event['site_link'])) { ?>
								<a href="<?= htmlspecialchars(@$event['site_link']); ?>" class="event_info_item event_info_item__site-link" target="_blank">
									<span class="inc__icon">

										<?php if (isset($GLOBALS['design_options']['event-item__site-link-icon'])  && !empty($GLOBALS['design_options']['event-item__site-link-icon'])) { ?>
											<?= $GLOBALS['design_options']['event-item__site-link-icon']['text'] ?? '' ?>
										<?php } ?>

									</span>
									<div class="event_info_item_content_block">
										<div class="event_info_item_text inc__event_info--website"><?= @$event['site_link']; ?></div>
									</div>
								</a>
							<?php } else if (!empty(@$event['link'])) { ?>
								<a href="<?= htmlspecialchars(@$event['link']); ?>" class="event_info_item" target="_blank">
									<span class="inc__icon">

										<?php if (isset($GLOBALS['design_options']['event-item__site-link-icon'])  && !empty($GLOBALS['design_options']['event-item__site-link-icon'])) { ?>
											<?= $GLOBALS['design_options']['event-item__site-link-icon']['text'] ?? '' ?>
										<?php }  ?>

									</span>
									<div class="event_info_item_content_block">
										<div class="event_info_item_text"><?= @$event['link']; ?></div>
									</div>
								</a>
							<?php } ?>
						</div>
						<?php if (!empty(@$event['tickets'])) { ?>
							<a href="<?= htmlspecialchars(@$event['tickets']); ?>" class="btn btn-simple btn-block" target="_blank"><?= @$translations['tickets']; ?></a>
						<?php } ?>
					</div>
				</div>

				<?php if (correct_array(@$event['content'])) {
					$event['content'] = array_values($event['content']); ?>
					<div class="event_page_content">
						<div class="event_page_content_inner">
							<div class="event_page_title"><?= !empty($event['program_title']) ? htmlspecialchars($event['program_title']) : @$translations['program']; ?></div>
							<?php foreach ($event['content'] as $c_i => $content) { ?>
								<?php if ($c_i and @$content['intermission']) { ?>
									<div class="event_page_semititle">
										<div><?= @$translations['intermission']; ?></div>
									</div>
								<?php } ?>
								<?php if (!empty(@$content['title']) or !empty(@$content['subtitle'])) { ?>
									<div class="event_page_point">
										<?php if (!empty(@$content['title'])) { ?>
											<div class="event_page_point_title"><?= @$content['title']; ?></div>
										<?php } ?>
										<?php if (!empty(@$content['subtitle'])) { ?>
											<div class="event_page_point_text"><?= @$content['subtitle']; ?></div>
										<?php } ?>
									</div>
								<?php } ?>
								<?php if (!empty(@$content['text'])) { ?>
									<div class="event_page_text">
										<div class="content_text"><?= @$content['text']; ?></div>
									</div>
								<?php } ?>
								<?php if (correct_array(@$content['persons'])) { ?>
									<div class="people_items">
										<?php foreach ($content['persons'] as $person) { ?>
											<?php include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/persons_item.php'); ?>
										<?php } ?>
									</div>
								<?php } ?>


							<?php } ?>
						</div>
					</div>
				<?php } ?>



				<div class="clear"></div>
			</div>

			<?php if (correct_array(@$event['additional_content'])) { ?>


				<?php
				$article['content'] = $event['additional_content'];

				include('article_content__view.php'); ?>

			<?php } ?>

			<?php if ($related_events) { ?>
				<div class="releted_events items_also_block">
					<div class="title_semibig"><?= $translations['related_events'] ? $translations['related_events'] : "More events" ?></div>
					<div class="<?= ((@$item_page['events_types_id'] == 4) ? 'events_itms' : 'events_items'); ?> items_also">
						<?php
						foreach ($related_events as $events_item) {
							include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/events_item.php');
						}
						?>
					</div>
					<div class="btn-container text-center">
						<a href="<?= @$lang_alias . @$item_page['alias']; ?>" class="btn btn-simple-filled"><?= @$translations['see_all']; ?></a>
					</div>
				</div>
			<?php } else  if (@$events) { ?>
				<div class="items_also_block">
					<div class="title_semibig"><?= @$translations['also']; ?></div>
					<div class="<?= ((@$item_page['events_types_id'] == 4) ? 'events_itms' : 'events_items'); ?> items_also">
						<?php
						foreach ($events as $events_item) {
							include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/events_item.php');
						}
						?>
					</div>
					<div class="btn-container text-center">
						<a href="<?= @$lang_alias . @$item_page['alias']; ?>" class="btn btn-simple-filled"><?= @$translations['see_all']; ?></a>
					</div>
				</div>
			<?php } ?>

			<div class="clear"></div>
		</div>
	</div>