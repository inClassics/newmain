			<?php
			$read_more_link;
			if (!empty(@$single['alias'])) {
				$read_more_link = @$lang_alias . @$item_page['alias'] . '/' . @$single['alias'];
			} ?>
			<?php $read_more_link = trim($read_more_link);
			if (empty(@$read_more_link)) {
				$read_more_link = '#';
			} ?>

			<div class="inc__single--song-item">

				<?php $services 	= !empty($single['services']) ? explode("\n", $single['services']) : []; ?>

				<div class="inc__single--song-item--content">
					<div class="inc__single--song-item--right--title"><span><?= $single['name'] ?></span>
						<div class="inc__single--song-item--services-wrapper">
							<?php foreach ($services as $service) { ?>
								<div class="inc__single--song-item--services--item inc__service-icon-trigger--js">
									<a href="<?= htmlspecialchars($service); ?>" data-service="<?= parse_url($service, PHP_URL_HOST) ?>" class="inc__single--song-item--services__item-link" target="_blank">
									</a>
								</div>
							<?php } ?>
						</div>
					</div>

					<div class="inc__single--song-item--right--text">
						<p><?= inc_truncate_words($single['content'], 20, '...')  ?></p>
					</div>

					<div class="inc__single--song-item--btn-container">
						<a href="<?= $read_more_link ?>" class="">Read more</a>


					</div>
				</div>


			</div>