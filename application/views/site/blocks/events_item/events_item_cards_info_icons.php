<div class="events_itm events_itm__info-icons <?= $event_past ? 'inc__past-event--index' : ''; ?>">
    <div class="events_itm_button_simple <?= !empty($events_item['tickets']) ? 'events_itm_button_simple--double' : '' ?>">
        <?php if (!empty($events_item['tickets'])) { ?>

            <a href="<?= htmlspecialchars($events_item['tickets']); ?>" class="btn btn-simple btn-block" target="_blank"><?= @$translations['tickets']; ?></a>
        <?php } ?>

        <a href="<?= htmlspecialchars($events_item['link']); ?>" class="events_itm_button_simple__read-more"><?= !empty($translations['read_more_event_card']) ? htmlspecialchars($translations['read_more_event_card'])  : ''  ?></a>

    </div>
    <a href="<?= htmlspecialchars($events_item['link']); ?>" class="events_itm_link" <?= ((preg_match_all('/^http/', $events_item['link'], $q_m)) ? ' target="_blank"' : ''); ?>>
        <?php
        $timestamp = (int)$events_item['inc_date_start'];
        ?>

        <div class="events_itm_date-block">
            <div class="events_itm_date-block__day"><?= date('d', $timestamp); ?></div>
            <div class="events_itm_date-block__month"><?= date('M', $timestamp); ?></div>
        </div>
        <div class="events_itm_image">
            <div class="events_itm_image_narrow">

                <img src="<?= ((!empty($events_item['image'])) ? htmlspecialchars(@$events_item['image']) : ((@$settings['items_default_images']) ? @$settings['items_default_images'][($events_item['id'] % count(@$settings['items_default_images']))] . '' : '')); ?>">
            </div>
        </div>

        <div class="events_itm_content_block">
            <div class="events_itm_content">
                <?php if (!empty($events_item['events_labels_info']) && !empty($design_options['show_label'])): ?>
                    <?php
                    $labelIDNum = $events_item['events_labels_info']['id'];
                    $labelClass = ' inc_event-label__in-item--label__' . $labelIDNum;
                    ?>
                    <div class="inc_event-label__in-item">
                        <div class="inc_event-label__in-item--label<?= $labelClass ?>" data-labelid="<?= htmlspecialchars($labelIDNum) ?>">
                            <?= htmlspecialchars($events_item['events_labels_info']['name']) ?>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="events_itm_content_text">
                    <div class="events_itm_text">
                        <div><strong><?= @$events_item['name']; ?></strong></div>
                    </div>
                </div>


                <div class="events_itm_info__wrapper">
                    <div class="events_itm_info__container">
                        <span class="events_itm_info__icon">
                            <?php if (!empty($GLOBALS['design_options']['event-item__location-icon'])): ?>
                                <?= $GLOBALS['design_options']['event-item__location-icon']['text'] ?? '' ?>
                            <?php endif; ?>
                        </span>
                        <div class="events_itm_info__inner-wrapper">
                            <div class="events_itm_info__main-text">

                                <?php
                                $event_address = array();
                                if (!empty($events_item['location_name'])) {
                                    $event_address[] = @$events_item['location_name'];
                                }
                                if (!empty($events_item['city'])) {
                                    $event_address[] = @$events_item['city'];
                                } else if (!empty($events_item['location_city'])) {
                                    $event_address[] = @$events_item['location_city'];
                                }
                                echo implode(', ', $event_address);
                                ?>
                            </div>

                            <div class="events_itm_info__location-address">
                                <?php
                                if (!empty($events_item['location'])) {
                                    echo htmlspecialchars($events_item['location']);
                                }
                                ?>
                            </div>
                        </div>

                    </div>

                    <div class="events_itm_info__container">
                        <span class="events_itm_info__icon">
                            <?php if (!empty($GLOBALS['design_options']['event-item__calendar-icon'])): ?>
                                <?= $GLOBALS['design_options']['event-item__calendar-icon']['text'] ?? '' ?>
                            <?php endif; ?>
                        </span>
                        <div class="events_itm_info__inner-wrapper events_itm_info__main-text">
                            <?php if (!empty($events_item['inc_date_start'])): ?>

                                <?= format_single_date($events_item['inc_date_start']) ?>

                                <?php if (!empty($events_item['inc_time_start']) && empty($events_item['inc_date_end'])): ?>
                                    <?= format_single_time($events_item['inc_time_start']) ?>
                                <?php endif; ?>

                                <?php if (!empty($events_item['inc_date_end']) or !empty($events_item['inc_time_end'])): ?>
                                    <?= '—' ?>
                                <?php endif; ?>
                                <?php if (!empty($events_item['inc_date_end'])): ?>
                                    <?= format_single_date($events_item['inc_date_end']) ?>
                                <?php endif; ?>

                                <?php if (!empty($events_item['inc_time_end']) && empty($events_item['inc_date_end'])): ?>
                                    <?= format_single_time($events_item['inc_time_end']) ?>
                                <?php endif; ?>

                            <?php endif; ?>

                        </div>

                    </div>


                    <?php if (!empty($events_item['persons']) && $design_options['display_persons_in_card']) { ?>

                        <div class="events_itm_info__container">
                            <span class="events_itm_info__icon">
                                <?php if (!empty($GLOBALS['design_options']['event-item__people-icon'])): ?>
                                    <?= $GLOBALS['design_options']['event-item__people-icon']['text'] ?? '' ?>
                                <?php endif; ?>
                            </span>


                            <div class="events_itm_info__inner-wrapper">
                                <div class="events_itm_persons"><?= getPersonsForCards($events_item['persons'],  $design_options); ?></div>
                            </div>

                        </div>

                    <?php  } ?>

                </div>
            </div>
        </div>
    </a>
</div>