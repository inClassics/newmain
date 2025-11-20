							<?php $calendar_start_day = ((intval(@$GLOBALS['settings']['events_calendar_start_day']) >= 1 and intval(@$GLOBALS['settings']['events_calendar_start_day']) <= 7) ? intval(@$GLOBALS['settings']['events_calendar_start_day']) : 1); ?>
							<?php $calendar_start 	= $events_month['month_start']; ?>
							<?php $calendar_end 	= $events_month['month_end']; ?>
							<?php $calendar_day = $calendar_start;
							while ($calendar_day <= $calendar_end) { ?>
								<?php if (date('N', $calendar_day) == $calendar_start_day) { ?>
									<tr class="calendar_row">
									<?php } ?>
									<td class="calendar_cell calendar_cell_js<?= ((!empty($events_month['events'][date('Y/m/d', $calendar_day)])) ? ' calendar_cell_has_event' : ''); ?><?= ((date('m', $calendar_day) == $events_month['month']) ? (($calendar_day >= $events_month['today']) ? ' calendar_cell_future' : '') : ' calendar_cell_other_month'); ?>">
										<div class="calendar_cell_day"><?= date('d', $calendar_day); ?></div>
										<?php if (correct_array(@$events_month['events'][date('Y/m/d', $calendar_day)])) { ?>

											<?php if (count($events_month['events'][date('Y/m/d', $calendar_day)]) == 1) { ?>
												<?php $calendar_day_link = $events_month['events'][date('Y/m/d', $calendar_day)][0]['link'];
												$calendar_day_link = trim($calendar_day_link); ?>
												<?php if (empty($calendar_day_link)) {
													$calendar_day_link = @$events_alias . $events_month['events'][date('Y/m/d', $calendar_day)][0]['id'] . '-' . $events_month['events'][date('Y/m/d', $calendar_day)][0]['alias'];
												}
												$calendar_day_link = trim($calendar_day_link); ?>
												<?php if (!empty($calendar_day_link)) { ?>
													<a href="<?= htmlspecialchars($calendar_day_link); ?>" class="calendar_cell_events_link calendar_cell_events_link_js" <?= ((preg_match_all('/^http/', @$calendar_day_link, $q_m)) ? ' target="_blank"' : ''); ?>></a>
												<?php } ?>
											<?php } ?>

											<div class="calendar_cell_events calendar_cell_events_js">
												<?php foreach ($events_month['events'][date('Y/m/d', $calendar_day)] as $events_item) { ?>
													<?php $events_item['link'] = trim($events_item['link']);
													if (empty(@$events_item['link'])) {
														$events_item['link'] = $events_alias . @$events_item['id'] . '-' . @$events_item['alias'];
													} ?>
													<?php $events_item['link'] = trim($events_item['link']);
													if (empty(@$events_item['link'])) {
														$events_item['link'] = '#';
													} ?>
													<div class="calendar_cell_event">

														<a href="<?= @$events_alias . $events_item['id'] . '-' . $events_item['alias']; ?>" <?= ((preg_match_all('/^http/', $events_item['link'], $q_m)) ? ' target="_blank"' : ''); ?>>
															<span><?= date('H:i', $events_item['date']); ?> </span>


															<?php if (!empty($events_item['country']) && !empty($events_item['location_city'])) { ?>
																<?= $events_item['country'] . ', ' . $events_item['location_city']; ?>
															<?php } elseif (!empty($events_item['country']) && !empty($events_item['city'])) { ?>
																<?= $events_item['country'] . ', ' . $events_item['city']; ?>
															<?php } else { ?>
																<?= '<br>' . $events_item['name'] ?>
															<?php } ?>
														</a>
													</div>
												<?php } ?>
											</div>
										<?php } ?>
									</td>
									<?php $calendar_day = strtotime(date('Y/m/d', $calendar_day) . ' +1 day'); ?>
									<?php if (date('N', ($calendar_day)) == $calendar_start_day) { ?>
									</tr>
								<?php } ?>
							<?php } ?>