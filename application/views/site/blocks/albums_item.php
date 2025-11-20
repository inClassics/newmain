				<div class="albums_item">
					<div class="albums_item_inner">
						<a href="<?= @$lang_alias . @$item_page['alias'] . '/' . @$albums_item['alias']; ?>" class="albums_item_link">
							<div class="albums_item_image">
								<img src="<?= ((!empty($albums_item['image'])) ? '/uploads/albums/small/' . @$albums_item['image'] : ''); ?>">
							</div>
							<div class="albums_item_content">
								<div class="albums_item_content_inner">
									<div class="albums_item_content_name"><?= @$albums_item['name']; ?></div>
									<div class="albums_item_content_info"><?= date('Y', @$albums_item['date']); ?><?= ((!empty($albums_item['label'])) ? ' • ' . @$albums_item['label'] : ''); ?></div>
								</div>
							</div>
						</a>
					</div>
				</div>