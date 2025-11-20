	<div class="events_item events_item__2 <?= $event_past ? 'inc__past-event--index' : ''; ?>">
		<div class="events_item_inner">
			<div class="events_item_content">
				<a href="<?= htmlspecialchars($events_item['link']); ?>" class="events_item_link" <?= ((preg_match_all('/^http/', $events_item['link'], $q_m)) ? ' target="_blank"' : ''); ?>>
					<div class="events_item_content_inner">
						<div class="events_item_city">
							<?php
							$event_address = array();
							if (!empty($events_item['country'])) {
								$event_address[] = $events_item['country'];
							}
							if (!empty($events_item['city'])) {
								$event_address[] = @$events_item['city'];
							} else if (!empty($events_item['location_city'])) {
								$event_address[] = @$events_item['location_city'];
							}
							echo implode(', ', $event_address);
							?>
						</div>

						<?php if (!empty($events_item['location_name'])) { ?>
							<div class="events_item_venue">
								<?= htmlspecialchars($events_item['location_name']) ?>
							</div>

						<?php } ?>
						<div class="events_item_info">

							<?php if (!empty($events_item['inc_date_start'])): ?>
								<div class="events_item_date">
									<?= '<span class="events_item_date__date events_item_date__date--start">' . format_single_date($events_item['inc_date_start']) . '</span>' ?>

									<?php if (!empty($events_item['inc_time_start'])): ?>
										<?= '<span class="inc__event-date-time-dot"> • </span>' . '<span>' . format_single_time($events_item['inc_time_start']) . '</span>' ?>
									<?php endif; ?>

									<?php if (!empty($events_item['inc_date_end']) or !empty($events_item['inc_time_end'])): ?>
										<?= '—' ?>
									<?php endif; ?>
									<?php if (!empty($events_item['inc_date_end'])): ?>
										<?= '<span class="events_item_date__date events_item_date__date--end">' . format_single_date($events_item['inc_date_end'])  . '</span>' ?>
									<?php endif; ?>

									<?php if (!empty($events_item['inc_time_end'])): ?>
										<?= '<span>' . format_single_time($events_item['inc_time_end']) . '</span>' ?>
									<?php endif; ?>
								</div>


							<?php endif; ?>


							<div class="events_item_author"><?= @$events_item['location_info']; ?></div>
						</div>
						<div class="events_item_title"><?= @$events_item['name']; ?></div>
						<?php if (!empty($events_item['persons']) && $design_options['display_persons_in_card']) { ?>

							<div class="events_item_persons"><?= getPersonsForCards($events_item['persons'],  $design_options); ?></div>
						<?php } ?>
					</div>
				</a>
				<?php if ($event_past) { ?>
					<div class="events_item_past"><?= @$translations['events_past']; ?></div>
				<?php } else if (!empty($events_item['tickets'])) { ?>
					<a href="<?= htmlspecialchars($events_item['tickets']); ?>" class="events_item_button btn btn-simple"><?= @$translations['tickets']; ?></a>
				<?php } ?>
			</div>
		</div>
	</div>