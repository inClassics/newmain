	<div class="wrapper_block content_wrapper">
		<?php
		// Check if images exist
		if (!empty($item_page['images'][0]['image'])) {
			// Initialize an empty array to hold the image URLs
			$imgLinks = [];

			// Loop through the images and add them to the $imgLinks array
			foreach ($item_page['images'] as $image) {
				if (!empty($image['image'])) {
					$imgLinks[] = $image['image'];
				}
			}

			// Convert the $imgLinks array into a comma-separated string
			$imgLinksString = implode(',', $imgLinks);
		}
		?>
		<div data-imglinks="<?= isset($imgLinksString) ? htmlspecialchars($imgLinksString) : ''; ?>" class="content_wrapper_wide" <?php if (!empty($item_page['images'][0]['image'])) { ?>style="background-image: url('<?= htmlspecialchars($item_page['images'][0]['image']); ?>');" <?php } ?>></div>
		<div class="block content_block">
			<h1 class="title_big"><?= @$seo['h1']; ?></h1>
			<?php if (!empty($design_options['display_months_sorter'])) { ?>

				<?php
				$months_labels = [
					1 => 'January',
					2 => 'February',
					3 => 'March',
					4 => 'April',
					5 => 'May',
					6 => 'June',
					7 => 'July',
					8 => 'August',
					9 => 'September',
					10 => 'October',
					11 => 'November',
					12 => 'December',
				];

				// Extract data
				$current_year         = $events_months_sorter['current_year'] ?? date('Y');
				$future_years         = $events_months_sorter['future_years'] ?? [];
				$months_by_year       = $events_months_sorter['months_by_year'] ?? [];

				// Determine months for the currently selected year (initial_events_year)
				$months_with_events_current_display = $months_by_year[$initial_events_year] ?? [];
				?>
				<div class="dms__container">
					<!-- Years -->
					<div class="dms__years">
						<div class="dms__year dms__year--current <?= ($initial_events_year == $current_year) ? 'active dms__year--current' : '' ?>" data-year="<?= htmlspecialchars($current_year); ?>">
							<?= htmlspecialchars($current_year); ?>
						</div>

						<?php foreach ($future_years as $future_year): ?>
							<div class="dms__year <?= ($initial_events_year == $future_year) ? 'active' : '' ?>" data-year="<?= htmlspecialchars($future_year); ?>">
								<?= htmlspecialchars($future_year); ?>
							</div>
						<?php endforeach; ?>
					</div>

					<!-- Months -->
					<div class="dms__months">
						<?php for ($month = 1; $month <= 12; $month++): ?>
							<?php
							$has_event = in_array($month, $months_with_events_current_display);
							$month_class = $has_event ? 'dms__month' : 'dms__month dms__month--empty';
							if ($initial_events_month == $month) {
								$month_class .= ' active';
							}
							?>
							<div class="<?= $month_class; ?>" data-month="<?= $month; ?>">
								<?= htmlspecialchars($months_labels[$month]); ?>
							</div>
						<?php endfor; ?>
					</div>
				</div>


				<?php
				$events_for_initial_selection = $initial_events;
				?>

				<div id="events_cards">
					<div id="events_cards_inner">
						<div class="<?= ((@$item_page['events_types_id'] == 4 or @$item_page['events_types_id'] == 5) ? 'events_itms' : 'events_items'); ?>">


							<?php foreach ($events_for_initial_selection as $events_item): ?>

								<?php include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/events_item.php'); ?>
							<?php endforeach; ?>
						</div>
					</div>
				</div>


				<script>
					window.addEventListener('DOMContentLoaded', function() {
						jQuery(function($) {

							var eventsTypesId = <?= (int) @$item_page['events_types_id']; ?>; // pass to Ajax

							// Click year
							$('.dms__year').on('click', function() {
								var year = $(this).data('year');

								$('.dms__year').removeClass('active');
								$(this).addClass('active');

								// Load with month = 1 → backend will send correct months_with_events
								loadEvents(year, 0, true);
							});

							// Click month
							$('.dms__month').on('click', function() {
								if ($(this).hasClass('dms__month--empty')) return;

								var month = $(this).data('month');
								var year = $('.dms__year.active').data('year');

								$('.dms__month').removeClass('active');
								$(this).addClass('active');

								loadEvents(year, month, false);
							});

							function loadEvents(year, month, updateMonths) {
								$.ajax({
									url: '/ajax/load_events_month',
									method: 'GET',
									dataType: 'json', // expect JSON!
									data: {
										year: year,
										month: month,
										events_types_id: eventsTypesId
									},
									beforeSend: function() {
										$('#events_cards').html('<div class="loading">Loading...</div>');
									},
									success: function(response) {
										$('#events_cards').html(response.html);

										// If requested → update months UI
										if (updateMonths) {
											$('.dms__month').each(function() {
												var m = $(this).data('month');
												if (response.months_with_events.includes(m)) {
													$(this).removeClass('dms__month--empty');
												} else {
													$(this).addClass('dms__month--empty');
												}

												if (m == response.initial_month) {
													$('.dms__month').removeClass('active');
													$(this).addClass('active');
												}
											});
										}
									},
									error: function() {
										$('#events_cards').html('<div class="error">Error loading events</div>');
									}
								});
							}

						});
					});
				</script>


			<?php
			} else { ?>


				<div class="calendar_filter_wrapper">
					<?php if (correct_array(@$countries)) { ?>
						<div class="calendar_filter_block">
							<a href="#" data-target="events_countries" class="calendar_countries_dropdown_js dropdown-trigger">
								<?= ((@$countries[$_GET['countries_id']]) ? @$countries[$_GET['countries_id']]['name'] : @$translations['country']); ?>
								<span class="inc__icon">
									<svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#000000">
										<path d="M480-360 280-560h400L480-360Z" />
									</svg>
								</span>

							</a>
							<ul id="events_countries" class="dropdown-content">
								<li><a href="<?= @$lang_alias . @$item_page['alias']; ?>"><?= @$translations['all']; ?></a></li>
								<?php foreach (@$countries as $country) { ?>
									<li><a href="<?= @$lang_alias . @$item_page['alias'] . '?countries_id=' . $country['id']; ?>"><?= @$country['name']; ?></a></li>
								<?php } ?>
							</ul>
						</div>
						<?php $GLOBALS['scripts'][] = "<script> $('.calendar_countries_dropdown_js').dropdown({ closeOnClick: false }); </script>"; ?>
					<?php } ?>
					<div class="calendar_filter_block events_blocks_js">
						<a href="#events_cards" class="active">
							<span class="inc__icon">
								<svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000">
									<path d="M280-600v-80h560v80H280Zm0 160v-80h560v80H280Zm0 160v-80h560v80H280ZM160-600q-17 0-28.5-11.5T120-640q0-17 11.5-28.5T160-680q17 0 28.5 11.5T200-640q0 17-11.5 28.5T160-600Zm0 160q-17 0-28.5-11.5T120-480q0-17 11.5-28.5T160-520q17 0 28.5 11.5T200-480q0 17-11.5 28.5T160-440Zm0 160q-17 0-28.5-11.5T120-320q0-17 11.5-28.5T160-360q17 0 28.5 11.5T200-320q0 17-11.5 28.5T160-280Z" />
								</svg>
							</span>
							<?= @$translations['list']; ?>
						</a>
						<a href="#events_calendar">
							<span class="inc__icon">
								<svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000">
									<path d="M438-226 296-368l58-58 84 84 168-168 58 58-226 226ZM200-80q-33 0-56.5-23.5T120-160v-560q0-33 23.5-56.5T200-800h40v-80h80v80h320v-80h80v80h40q33 0 56.5 23.5T840-720v560q0 33-23.5 56.5T760-80H200Zm0-80h560v-400H200v400Zm0-480h560v-80H200v80Zm0 0v-80 80Z" />
								</svg>
							</span>
							<?= @$translations['calendar']; ?>
						</a>
					</div>
				</div>

				<div class="calendar_wrapper events_calendar_js" id="events_calendar" style="display:none;" data-events-alias="<?= @$lang_alias . @$item_page['alias'] . '/'; ?>">
					<div class="calendar_narrow">
						<div class="calendar_top">
							<span class="events_calendar_load_prev1_js"><?= @$events_month['m_0']; ?></span>
							<a href="#" data-month="<?= @$events_month['month_year_prev']; ?>" class="events_calendar_load_prev_js"><i class="material-icons">chevron_left</i></a>
							<div class="calendar_top_current events_calendar_months_year_head_js"><?= @$events_month['months_year_head'] ?></div>
							<a href="#" data-month="<?= @$events_month['month_year_next']; ?>" class="events_calendar_load_next_js"><i class="material-icons">navigate_next</i></a>
							<span class="events_calendar_load_next1_js"><?= @$events_month['m_1']; ?></span>
						</div>
						<div class="calendar_table_wrapper">
							<table class="calendar_table">
								<thead class="calendar_head">
									<tr class="calendar_row">
										<?php
										$calendar_start_day = ((intval(@$GLOBALS['settings']['events_calendar_start_day']) >= 1 and intval(@$GLOBALS['settings']['events_calendar_start_day']) <= 7) ? intval(@$GLOBALS['settings']['events_calendar_start_day']) : 1);
										$days_time = explode(", ", @$translations['calendar_days']);
										$days = array();
										if (correct_array($days_time)) {
											foreach ($days_time as $d_i => $day) {
												$days[$d_i + 1] = $day;
											}
										}
										?>
										<?php $d = 0;
										while ($d++ < 7) {
											$dd = $d + $calendar_start_day - 1;
											if ($dd > 7) {
												$dd = $dd - 7;
											} ?>
											<td class="calendar_cell"><span><?= mb_substr($days[$dd], 0, 3); ?></span><span class="calendar_cell_mobile_title"><?= mb_substr($days[$dd], 3); ?></span></td>
										<?php } ?>
									</tr>
								</thead>

								<tbody class="calendar_body events_calendar_body_js">
									<?php $events_alias = @$lang_alias . @$item_page['alias'] . '/';
									include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/events_calendar_body.php'); ?>
								</tbody>
							</table>
							<div class="calendar_table_pop_up calendar_table_pop_up_js">
								<a href="#" class="calendar_table_close_pop_up calendar_table_close_pop_up_js"><i class="material-icons">close</i></a>
								<div class="calendar_table_inner_pop_up">
									<div class="calendar_table_content_pop_up calendar_table_content_pop_up_js"></div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<?php if (!empty($design_options['separate_past_future_events_by_title'])) { ?>
					<?php if (!empty($upcoming_events)): ?>
						<?php if (!empty($design_options['display_past_future_titles'])) { ?>
							<h2 class="events_section_title"><?= @$translations['upcoming_events'] ?: 'Upcoming Events' ?></h2>

						<?php } ?>
						<div id="events_cards">
							<div class="<?= ((@$item_page['events_types_id'] == 4 or @$item_page['events_types_id'] == 5) ? 'events_itms' : 'events_items'); ?>">
								<div class="<?= ((@$item_page['events_types_id'] == 4 or @$item_page['events_types_id'] == 5) ? 'events_itms' : 'events_items'); ?>">

									<?php foreach ($upcoming_events as $events_item): ?>
										<?php include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/events_item.php'); ?>
									<?php endforeach; ?>
								</div>
							</div>
						</div>
					<?php endif; ?>

					<?php if (!empty($past_events) && !empty($design_options['toggle_past_events'])): ?>
						<div class="text_center">

							<div id="past_events_wrapper" style="display:none;"></div>
							<button id="show_past_events_btn" class="btn btn-simple"><?= @$translations['show_past_events'] ?: 'Show Past Events' ?></button>
							<button id="load_more_past_events_btn" style="display:none;" class="btn btn-small">Load More</button>


							<script>
								let pastEventsPage = 1;
								let loading = false;

								document.getElementById('show_past_events_btn')?.addEventListener('click', function() {
									if (loading) return;
									loading = true;

									const wrapper = document.getElementById('past_events_wrapper');
									const loadMoreBtn = document.getElementById('load_more_past_events_btn');

									wrapper.style.display = 'block';
									this.style.display = 'none';

									loadPastEvents(pastEventsPage);
								});

								document.getElementById('load_more_past_events_btn')?.addEventListener('click', function() {
									if (loading) return;
									loadPastEvents(pastEventsPage);
								});

								function loadPastEvents(page) {
									loading = true;
									const wrapper = document.getElementById('past_events_wrapper');
									const loadMoreBtn = document.getElementById('load_more_past_events_btn');

									loadMoreBtn.textContent = 'Loading...';

									fetch(`/events/load_past_events?page=${page}`)
										.then(res => res.json())
										.then(data => {
											wrapper.insertAdjacentHTML('beforeend', data.html);
											pastEventsPage = data.next_page;

											if (data.has_more) {
												loadMoreBtn.style.display = 'inline-block';
												loadMoreBtn.textContent = 'Load More';
											} else {
												loadMoreBtn.style.display = 'none';
											}

											loading = false;
										});
								}
							</script>

						</div>
					<?php endif; ?>

					<?php if (!empty($past_events) && !empty($design_options['show_past_events'])): ?>

						<?php if (!empty($design_options['display_past_future_titles'])) { ?>
							<h2 class="events_section_title"><?= @$translations['past_events'] ?: 'Past Events' ?></h2>
						<?php } ?>
						<div id="events_cards">
							<div class="<?= ((@$item_page['events_types_id'] == 4 or @$item_page['events_types_id'] == 5) ? 'events_itms' : 'events_items'); ?>">
								<div class="<?= ((@$item_page['events_types_id'] == 4 or @$item_page['events_types_id'] == 5) ? 'events_itms' : 'events_items'); ?>">
									<?php foreach ($past_events as $events_item): ?>

										<?php include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/events_item.php'); ?>
									<?php endforeach; ?>
								</div>
							</div>
						</div>
					<?php endif; ?>


				<?php } else if ($events) { ?>
					<div id="events_cards">
						<div class="<?= ((@$item_page['events_types_id'] == 4 or @$item_page['events_types_id'] == 5) ? 'events_itms' : 'events_items'); ?>">
							<?php
							foreach ($events as $events_item) {
								include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/events_item.php');
							}
							?>
						</div>
						<div class="text_center pagination ajax_items_pagination_js" data-area="events">
							<?= @$pagination_links; ?>
						</div>
					</div>
				<?php
				} ?>


				<div class="clear"></div>
			<?php } ?>
		</div>
	</div>