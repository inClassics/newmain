				<?php
				$imageAlt = '';








				if (!empty($press_files_item['image'])) {
					$imageAlt = !empty($press_files_item['file'])
						? htmlspecialchars($press_files_item['file'])
						: (!empty($press_files_item['link'])
							? htmlspecialchars($press_files_item['link'])
							: htmlspecialchars($press_files_item['name'] ?? ''));


					$imageAlt = generateAltTextFromUrl($imageAlt, $press_files_item['name']);
				}
				?>


				<div class="press_item">
					<?php if (!empty($press_files_item['file'])) { ?>
						<div class="press_item_button_simple">
							<a href="<?= htmlspecialchars(@$press_files_item['file']); ?>" class="btn btn-simple btn-block"><?= @$translations['download']; ?></a>
						</div>
					<?php } ?>
					<a href="<?= ((!empty($press_files_item['file'])) ? htmlspecialchars(@$press_files_item['file']) : ((!empty($press_files_item['link'])) ? htmlspecialchars(@$press_files_item['link']) : '#')); ?>" class="press_item_link" target="_blank">
						<div class="press_item_image">
							<div class="press_item_image_narrow">
								<img
									alt="<?= $imageAlt ?>"
									src="<?= ((!empty($press_files_item['image'])) ? '/uploads/press_files/small/' . @$press_files_item['image'] : ''); ?>">
							</div>
						</div>
						<div class="press_item_content_block">
							<div class="press_item_content">
								<div class="press_item_content_text">
									<?php if (!empty($press_files_item['date'])) { ?>
										<div class="press_item_date"><?= inc_format_date(@$press_files_item['date']); ?></div>
									<?php } ?>
									<div class="press_item_title"><?= @$press_files_item['name']; ?></div>
								</div>
							</div>
						</div>
					</a>
				</div>