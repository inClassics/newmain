<?php
$design_options = $GLOBALS['design_options']['events-page'] ?? [];
$item_page['events_types_id'] = $events_types_id;
$data['lang_alias'] = @$GLOBALS['lang_alias'];
$data['events_alias'] = @$GLOBALS['lang_alias'] . @$data['item_page']['alias'] . '/';
$data['settings'] = @$GLOBALS['settings']; // needed for images fallback
?>

<div class="<?= ((@$item_page['events_types_id'] == 4 or @$item_page['events_types_id'] == 5) ? 'events_itms' : 'events_items'); ?>">

    <?php if (correct_array($events)) : ?>
        <?php foreach ($events as $events_item) : ?>
            <?php include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/events_item.php'); ?>
        <?php endforeach; ?>
    <?php else : ?>
        <p class="no-events-found"><?= @$translations['no_events_found'] ?? 'No events found.' ?></p>
    <?php endif; ?>

</div>