	<div class="wrapper_block content_wrapper">
		<div class="block content_block">
			<h1 class="title_big"><?= @$seo['h1']; ?></h1>
			<?php if (correct_array(@$news_labels)) { ?>
				<div class="calendar_filter_wrapper">
					<div class="calendar_filter_block">
						<a href="#" data-target="events_countries" class="news_labels_dropdown_js dropdown-trigger">
							<?= ((@$news_labels[$_GET['labels_id']]) ? @$news_labels[$_GET['labels_id']]['name'] : @$translations['category']); ?>
							<i class="material-icons">expand_more</i>
						</a>
						<ul id="events_countries" class="dropdown-content">
							<li><a href="<?= @$lang_alias . @$item_page['alias']; ?>"><?= @$translations['all']; ?></a></li>
							<?php foreach (@$news_labels as $label) { ?>
								<li><a href="<?= @$lang_alias . @$item_page['alias'] . '?labels_id=' . $label['id']; ?>"><?= @$label['name']; ?></a></li>
							<?php } ?>
						</ul>
					</div>
					<?php $GLOBALS['scripts'][] = "<script>$('.news_labels_dropdown_js').dropdown({closeOnClick: false});</script>"; ?>
				</div>
			<?php } ?>
			<div class="articles_items">
				<?php
				if (@$news) {
					$GLOBALS['news_list_page'] = true;
					foreach ($news as $news_item) {
						include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/news_item.php');
					}
				}
				?>
			</div>
			<div class="text_center pagination ajax_items_pagination_js" data-area="news">
				<?= @$this->pagination->create_links(); ?>
			</div>
			<div class="clear"></div>
		</div>
	</div>