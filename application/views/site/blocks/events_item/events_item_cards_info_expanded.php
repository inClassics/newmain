<div class="inc__event-card">
    <div class="inc__event-card__img">
        <img alt="cover image" src="<?= ((!empty($events_item['image'])) ? htmlspecialchars(@$events_item['image']) : ((@$settings['items_default_images']) ? @$settings['items_default_images'][($events_item['id'] % count(@$settings['items_default_images']))] . '' : '')); ?>">
    </div>

    <div class="concert-card__info">

        <?php if (!empty($events_item['events_labels_info'])): ?>
            <div class="inc_event-label__in-item--label inc_event-label__in-item--label__<?= $events_item['events_labels_info']['id'] ?>" data-labelid="<?= $events_item['events_labels_info']['id'] ?>">
                <?= htmlspecialchars($events_item['events_labels_info']['name']) ?>
            </div>
        <?php endif; ?>

        <div class="inc__event-card__venue-info">
            <?= htmlspecialchars(implode(', ', array_filter([
                @$events_item['location_name'],
                @$events_item['city'] ?: @$events_item['location_city'],
                @$events_item['location_country']
            ]))) ?>
        </div>

        <div class="inc__event-card__title">
            <?= htmlspecialchars(@$events_item['name']) ?>
        </div>

        <div class="inc__event-card__program">

            <?php if (!empty($events_item['inc_date_start'])): ?>
                <p class="inc__event-card__date">
                    <?= date('j F', (int)@$events_item['inc_date_start']) ?><?= !empty($events_item['inc_time_start']) ? ', ' . format_single_time($events_item['inc_time_start']) : '' ?>
                </p>
            <?php endif; ?>

            <?php

            $blocks = (is_array($events_item['content'])) ? $events_item['content'] : json_decode($events_item['content'], true);
            ?>
            <?php if (correct_array($blocks)): ?>

                <?php
                // Collect unique persons
                $all_persons = [];
                if (!empty($events_item['persons']) && $design_options['display_persons_in_card']) {
                    foreach ($events_item['persons'] as $person) {
                        $hash = md5($person['name'] . $person['position']);
                        $all_persons[$hash] = $person;
                    }
                }
                ?>

                <?php if (!empty($all_persons)): ?>
                    <p class="event_page_text__artist-title">
                        <?= @$GLOBALS['translations']['events_artists_title'] ?: 'Artists' ?>
                    </p>
                    <p class="event_page_text__artist-list">
                        <?= getPersonsForCards(array_values($all_persons), $design_options); ?>
                    </p>
                <?php endif; ?>

                <?php
                // Show the overall program title once
                $program_has_content = false;
                foreach ($blocks as $block) {
                    if (!empty($block['text'])) {
                        $program_has_content = true;
                        break;
                    }
                }
                ?>

                <?php if ($program_has_content): ?>
                    <div class="event_page_text__program-title">
                        <?= !empty($events_item['program_title']) ? htmlspecialchars($events_item['program_title']) : @$translations['program']; ?>
                    </div>
                <?php endif; ?>

                <?php foreach ($blocks as $block): ?>
                    <?php if (!empty($block['text'])): ?>

                        <?php if (!empty($block['title']) || !empty($block['subtitle'])): ?>
                            <div class="event_page_point">
                                <?php if (!empty($block['title'])): ?>
                                    <div class="event_page_point_title"><?= $block['title']; ?></div>
                                <?php endif; ?>
                                <?php if (!empty($block['subtitle'])): ?>
                                    <div class="event_page_point_text"><?= $block['subtitle']; ?></div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <div class="event_page_text">
                            <div class="content_text">
                                <?= $block['text'] ?>
                            </div>
                        </div>

                    <?php endif; ?>
                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <div class="concert-card__action">

            <?php if (!empty($events_item['tickets'])) { ?>

                <a href="<?= htmlspecialchars($events_item['tickets']); ?>" class="btn btn-simple btn-block" target="_blank"><?= @$translations['tickets']; ?></a>
            <?php } ?>

            <a href="<?= htmlspecialchars($events_item['link']); ?>" class="events_itm_button_simple__read-more"><?= !empty($translations['read_more_event_card']) ? htmlspecialchars($translations['read_more_event_card'])  : ''  ?></a>


        </div>

    </div>
</div>