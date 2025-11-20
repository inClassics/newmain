				<?php if (empty(@$news_item['link'])) {
					$news_item['link'] = @$lang_alias . @$item_page['alias'] . '/' . @$news_item['alias'];
				} ?>
				<?php $news_item['link'] = trim($news_item['link']);
				if (empty(@$news_item['link'])) {
					$news_item['link'] = '#';
				} ?>
				<div class="articles_item<?= ((!empty($item_page['news_types_id'])) ? ' articles_type_' . $item_page['news_types_id'] : '') ?>">
					<a href="<?= htmlspecialchars($news_item['link']); ?>" class="articles_item_link btn-link" <?= ((preg_match_all('/^http/', $news_item['link'], $q_m)) ? ' target="_blank"' : ''); ?>>
						<div class="articles_item_image">
							<div class="articles_item_image_narrow">
								<img src="<?= ((!empty($news_item['image'])) ? @$news_item['image'] : ((@$settings['items_default_images']) ? @$settings['items_default_images'][($news_item['id'] % count(@$settings['items_default_images']))] : '')); ?>">
							</div>
						</div>
						<div class="articles_item_content_block">
							<div class="articles_item_content">
								<div class="articles_item_content_info">
									<div class="articles_item_date_block">
										<div class="articles_item_date">
											<?= ((@$GLOBALS['news_list_page'] and @$news_item['on_top'] == 1) ? '<i class="material-icons">push_pin</i> ' : ''); ?>
											<span><?= inc_format_date(@$news_item['date']); ?></span>
										</div>
									</div>
									<div class="articles_item_label_block">
										<div class="articles_item_label<?= ((!empty($GLOBALS['news_labels'][@$news_item['news_labels_id']])) ? ' articles_item_label_' . $GLOBALS['news_labels'][@$news_item['news_labels_id']]['id'] : ''); ?>"><?= ((!empty($GLOBALS['news_labels'][@$news_item['news_labels_id']])) ? $GLOBALS['news_labels'][@$news_item['news_labels_id']]['name'] : @$translations['new_item']); ?></div>
									</div>
								</div>
								<div class="articles_item_content_text">
									<div class="articles_item_name"><?= @$news_item['name']; ?></div>
									<div class="articles_item_text" style="min-height:50px;"><?= @$news_item['preview']; ?></div>
									<div class="articles_item_button"><span class="btn btn-simple btn-block"><?= @$translations['read_more']; ?></span></div>
								</div>
							</div>
						</div>
					</a>
				</div>