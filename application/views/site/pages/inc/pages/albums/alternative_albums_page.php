	<?php
	function truncateWords($string, $word_limit = 10, $suffix = '...')
	{
		// Split the string into an array of words
		$words = explode(' ', $string);

		// Check if the number of words exceeds the limit
		if (count($words) > $word_limit) {
			// Truncate the array and add the suffix
			return implode(' ', array_slice($words, 0, $word_limit)) . $suffix;
		} else {
			// If the word count is within the limit, return the string as is
			return $string;
		}
	}


	?>

	<div id="content_wrapper" class="wrapper_block content_wrapper">

		<div id="content" class="block content_block">
			<h1 class="title_big"><?= @$seo['h1']; ?></h1>
			<div class="albums_items inc__alt-albums-page">
				<div class="inc__albums-item--wrapper">
					<?php



					if (@$albums) {
						foreach ($albums as $index => $albums_item) {
							// Process the quotes
							if (!empty($albums_item['quotes'])) {
								$albums_item['quotes'] = preg_replace('/\<hr(\s+|)(\/|)(\s+|)\>/', '<hr>', $albums_item['quotes']);
								$albums_item['quotes'] = explode("<hr>", $albums_item['quotes']);
							}


							// Process album services
							$albums_item['services'] = $this->site_model->albums_services($albums_item['services']);
					?>




							<div class="inc__albums-item">


								<div class="inc__albums-item--content">
									<div class="inc__albums-item--right--title"><span><?= @$albums_item['name']; ?></span>
										<?php if (correct_array($albums_item['services'])) { ?>
											<div class="inc__albums-item--services-wrapper inc__service-icon-trigger--js">
												<?php foreach ($albums_item['services'] as $service) { ?>


													<a href="<?= htmlspecialchars($service['link']); ?>" class="inc__albums-item--services__item-link" target="_blank" data-service="<?= htmlspecialchars(@$service['name']); ?>">

													</a>


												<?php } ?>
											</div>
										<?php } ?>
									</div>
									<div class="inc__albums-item--right--text"><?= !empty($albums_item['tracks']) ? truncateWords($albums_item['tracks'], $word_limit = 12, $suffix = '...') : ''; ?></div>

									<div class="inc__albums-item--btn-container">
										<a href="<?= @$lang_alias . @$item_page['alias'] . '/' . @$albums_item['alias']; ?>" class=""><?= @$translations['read_more_album']; ?></a>


									</div>
								</div>


							</div>
						<?php } ?>
					<?php

					}
					?>
				</div> <!-- Close .inc__albums-item--wrapper -->
			</div><!-- albums_items -->
			<div class="text_center pagination ajax_items_pagination_js" data-area="albums">
				<?= @$this->pagination->create_links(); ?>
			</div>
		</div>
		<div class="clear"></div>
	</div>