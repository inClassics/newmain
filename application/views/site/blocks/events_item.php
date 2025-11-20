<?php require_once(APPPATH . 'views/site/blocks/events_item/partials/get_persons.php'); ?>


	<?php $events_item['link'] = trim($events_item['link']);
	if (empty(@$events_item['link'])) {
		$events_item['link'] = @$lang_alias . @$item_page['alias'] . '/' . @$events_item['id'] . '-' . @$events_item['alias'];
	} ?>
	<?php $events_item['link'] = trim($events_item['link']);
	if (empty(@$events_item['link'])) {
		$events_item['link'] = '#';
	} ?>
	<?php
	$event_past = $events_item['inc_date_start'] < time() and @$events_item['inc_date_end'] < time();
	?>

	
	<?php if (@$item_page['events_types_id'] == 4) {

		include('events_item/events_item_cards_qm.php');
	} else if (@$item_page['events_types_id'] == 3) {

		include('events_item/events_item_chess.php');
	} else if (@$item_page['events_types_id'] == 2) {

		include('events_item/events_item_simple.php');
	} else if (@$item_page['events_types_id'] == 5) {

		include('events_item/events_item_cards_info_icons.php');
	} else if (@$item_page['events_types_id'] == 6) {

		include('events_item/events_item_cards_info_expanded.php');
	} else {
		include('events_item/events_item_classic.php');
	} ?>