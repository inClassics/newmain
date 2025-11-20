	<!-- simple page -->
	<?php
	include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/header_images.php');

	?>

	<?php
	if (!empty($article['custom_css'])) {
		echo '<style>' . $article['custom_css'] . '</style>';
	}
	?>
	<?php if (!empty($article['image'])) { ?>
		<div id="main_slide_wrapper" class="main_slide_wrapper">
			<div id="event_page_main_slide">
				<?php $image = @getimagesize($_SERVER['DOCUMENT_ROOT'] . htmlspecialchars(@$article['image'])); ?>
				<img width="<?= @$image[0]; ?>" height="<?= @$image[1]; ?>"
					src="<?= htmlspecialchars($article['image']); ?>"

					<?php if (!empty($article['image_mobile'])) { ?>
					srcset="<?= htmlspecialchars($article['image']); ?>,
				<?= htmlspecialchars(@$article['image_mobile']); ?> 1050w"
					<?php } ?>

					alt="<?= htmlspecialchars(@$article['name']); ?>">
			</div>
			<div class="clear"></div>
		</div>
	<?php } ?>

	<div class="wrapper_block content_wrapper" <?php if (!empty($article['image'])) { ?>style="padding-bottom:0px;" <?php } ?>>
		<div class="block content_block">
			<h1 class="article_page_title"><?= ((!empty($article['h1'])) ? @$article['h1'] : @$article['name']); ?></h1>
			<?php if (@$article['date'] > 0) { ?>
				<div class="articles_page_date_block">
					<div class="articles_item_date"><?= inc_format_date(@$article['date']); ?></div>
				</div>
			<?php } ?>
			<?php if (!empty($GLOBALS['news_labels'][@$article['news_labels_id']])) { ?>
				<div class="articles_page_label_block">
					<div class="articles_item_label articles_item_label_<?= $GLOBALS['news_labels'][@$article['news_labels_id']]['id']; ?>"><?= $GLOBALS['news_labels'][@$article['news_labels_id']]['name']; ?></div>
				</div>
			<?php } else if (!empty($article['label'])) { ?>
				<div class="articles_page_label_block">
					<div class="articles_item_label"><?= $article['label']; ?></div>
				</div>
			<?php } ?>
		</div>
		<div class="clear"></div>
	</div>

	<?php include('article_content__view.php'); ?>

	<?php if (!empty($comments_script)) { ?>
		<div class="wrapper_block content_wrapper">
			<div class="block content_block">
				<?= @$comments_script; ?>
			</div>
			<div class="clear"></div>
		</div>
	<?php } ?>

	<?php if (@$news) { ?>
		<div class="wrapper_block content_wrapper">
			<div class="block content_block">
				<div class="title_semibig"><?= @$translations['also']; ?></div>
				<div class="news_items">
					<?php
					foreach ($news as $news_item) {
						include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/news_item.php');
					}
					?>
				</div>
				<div class="btn-container text-center">
					<a href="<?= @$lang_alias . @$item_page['alias']; ?>" class="btn btn-simple-filled"><?= @$translations['see_all']; ?></a>
				</div>
			</div>
			<div class="clear"></div>
		</div>
	<?php } ?>

	<?php
	if (!empty($article['custom_js'])) {
		echo '<style>' . $article['custom_js'] . '</style>';
	}
	?>