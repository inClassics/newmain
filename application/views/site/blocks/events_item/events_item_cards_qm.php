<div class="events_itm <?= $event_past ? 'inc__past-event--index' : ''; ?>">
    <?php if (!empty($events_item['tickets'])) { ?>
        <div class="events_itm_button_simple">
            <a href="<?= htmlspecialchars($events_item['tickets']); ?>" class="btn btn-simple btn-block" target="_blank"><?= @$translations['tickets']; ?></a>
        </div>
    <?php } ?>
    <a href="<?= htmlspecialchars($events_item['link']); ?>" class="events_itm_link" <?= ((preg_match_all('/^http/', $events_item['link'], $q_m)) ? ' target="_blank"' : ''); ?>>
        <div class="events_itm_image">
            <div class="events_itm_image_narrow">
                <?php if ($event_past) { ?>
                    <div class="events_itm_past_block">
                        <div class="events_itm_past"><?= @$translations['events_past']; ?></div>
                    </div>
                <?php } ?>
                <img src="<?= ((!empty($events_item['image'])) ? htmlspecialchars(@$events_item['image']) : ((@$settings['items_default_images']) ? @$settings['items_default_images'][($events_item['id'] % count(@$settings['items_default_images']))] . '' : '')); ?>">
            </div>
        </div>
        <div class="events_itm_content_block">
            <div class="events_itm_content">

                <div class="events_itm_content_info">
                    <div class="events_itm_city_block">
                        <div class="events_itm_city">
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
                    </div>
                    <div class="events_itm_date_block">
                        <?php if (!empty($events_item['inc_date_start'])): ?>

                            <div class="events_itm_date">
                                <?= '<span class="events_item_date__date events_item_date__date--start">' . format_single_date($events_item['inc_date_start']) . '</span>' ?>

                                <?php if (!empty($events_item['inc_time_start']) && empty($events_item['inc_date_end'])): ?>
                                    <?= '<span>' . format_single_time($events_item['inc_time_start']) . '</span>' ?>
                                <?php endif; ?>


                                <?php if (!empty($events_item['inc_date_end'])): ?>
                                    <?= '<span class="events_item_date__date events_item_date__date--end">' . format_single_date($events_item['inc_date_end'])  . '</span>' ?>
                                <?php endif; ?>

                                <?php if (!empty($events_item['inc_time_end']) && empty($events_item['inc_date_end'])): ?>
                                    <?= '<span>' . format_single_time($events_item['inc_time_end']) . '</span>' ?>
                                <?php endif; ?>
                            </div>

                        <?php endif; ?>
                    </div>


                </div>

                <?php if (!empty($events_item['location_name'])) { ?>
                    <div class="events_itm_venue">
                        <?= htmlspecialchars($events_item['location_name']) ?>
                    </div>

                <?php } ?>
                <div class="events_itm_content_text">
                    <div class="events_itm_text">
                        <div><strong><?= @$events_item['name']; ?></strong></div>
                        <div><?= @$events_item['location_info']; ?></div>
                        <?php if (!empty($events_item['persons']) && $design_options['display_persons_in_card']) { ?>
                            <div class="events_itm_persons"><?= getPersonsForCards($events_item['persons'],  $design_options); ?></div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </a>
</div>