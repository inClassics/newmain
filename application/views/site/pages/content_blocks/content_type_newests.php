<?php
if (!empty($content['events_type'])) {
    $content['item_page']['events_types_id'] = $content['events_type'];
}
if (!empty($content['news_type'])) {
    $content['item_page']['news_types_id'] = $content['news_type'];
}
if ($content['area'] == 'albums') {
    $GLOBALS['newests_block_albums'] = intval(@$GLOBALS['newests_block_albums']) + 1;
}
$content_newests_class = $GLOBALS['newests_areas'][@$content['area']]['block_class'];
if ($content['area'] == 'events' and $content['item_page']['events_types_id'] == 4) {
    $content_newests_class = 'events_itms';
}
?>


<?php if (array_key_exists('alternative_album', $settings) && $content['area'] == 'albums') { ?>

    <div class="article_content_block<?= ((!empty($content['class'])) ? ' ' . @$content['class'] : '') ?>" data-incblock="items-block">
        <?php if (!empty(@$content['title'])) { ?>
            <div class="title_semibig"><?= @$content['title']; ?></div>
        <?php } ?>
        <div class="inc__recordings--wrapper-inner">
            <?php $item_page_save = @$item_page;
            include($_SERVER['DOCUMENT_ROOT'] . 'custom/php/pages/' . $settings['alternative_album'] . '.php');

            ?>
        </div>

    </div>

<?php } else { ?>
    <div class="article_content_block<?= ((!empty($content['class'])) ? ' ' . @$content['class'] : '') ?>" data-incblock="items-block">
        <?php if (!empty(@$content['title'])) { ?>
            <div class="title_semibig"><?= @$content['title']; ?></div>
        <?php } ?>
        <div class="items_also <?= @$content_newests_class; ?><?= (($content['area'] == 'albums') ? ((correct_array(@$content['items']) and count(@$content['items']) > 2) ? ' album_items_' . $GLOBALS['newests_block_albums'] . '_js' : ' album_items_few') : ''); ?>">
            <?php
            $item_page_save = @$item_page;
            foreach ($content['items'] as $item) {
                $item_name     = $content['area'] . '_item';
                $$item_name = $item;
                $item_page     = $content['item_page'];
                include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/' . $content['area'] . '_item.php');
            }
            $item_page = $item_page_save;
            if ($content['area'] == 'albums') {
                $GLOBALS['fancybox']  = true;
                if (@$GLOBALS['newests_block_albums'] == 1) {
                    $GLOBALS['masonry'] = true;
                }
                $GLOBALS['scripts'][] = '<script>
						var $grid = $(".album_items_' . $GLOBALS['newests_block_albums'] . '_js").masonry({});
						$grid.imagesLoaded().progress(function(){
							$grid.masonry("layout");
						});
					</script>';
            }
            ?>
        </div>
        <?php if (!empty($content['item_page'])) { ?>
            <div class="btn-container text-center">
                <a href="<?= @$lang_alias . $content['item_page']['alias']; ?>" class="btn btn-simple-filled"><?= @$translations['see_all']; ?></a>
            </div>
        <?php } ?>
    </div>

<?php } ?>