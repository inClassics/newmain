					<?php if (empty(@$person['link'])) {
						$person['link'] = @$lang_alias . @$persons_page_alias . '/' . @$person['alias'];
					} ?>
					<?php $person['link'] = trim($person['link']);
					if (empty(@$person['link'])) {
						$person['link'] = '#';
					} ?>
					<div class="people_item">
						<div class="people_item_inner">
							<a href="<?= htmlspecialchars($person['link']); ?>" class="people_item_link" <?= ((preg_match_all('/^http/', $person['link'], $q_m)) ? ' target="_blank"' : ''); ?>>
								<?php if (!empty($GLOBALS['settings']['person_image_ckfinder'])) { ?>

									<div class="people_item_image">
										<img src="<?= ((!empty($person['image'])) ? @$person['image'] : ''); ?>">
									</div>
								<?php } else { ?>
									<div class="people_item_image">
										<img src="<?= ((!empty($person['image'])) ? '/uploads/persons/640w/' . @$person['image'] : ''); ?>">
									</div>
								<?php } ?>
								<div class="people_item_name"><?= @$person['name']; ?></div>
								<div class="people_item_instrument"><?= @$person['position']; ?></div>
							</a>
						</div>
					</div>