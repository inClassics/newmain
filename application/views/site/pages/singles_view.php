<div id="content_wrapper" class="wrapper_block content_wrapper">
    <div id="content" class="block content_block">
        <h1 class="title_big"><?= @$seo['h1']; ?></h1>
        <div class="inc__singles--wrapper">
            <?php foreach ($grouped_singles as $album_id => $singles_in_album):
                $css_classes = empty($album_id) ? 'inc__single--group-container__no-cd' : ($album_count % 2 == 0 ? 'inc__single--group-container__even' : 'inc__single--group-container__odd');
            ?>
                <div class="inc__single--group-container <?= $css_classes ?>">
                    <?php if (!empty($album_id) && isset($albums[$album_id])):
                        $album = reset($albums[$album_id]);
                    ?>
                        <div class="inc__single--album__container">
                            <div class="inc__single--album__content">
                                <?php if (!empty($album['image'])): ?>
                                    <div class="inc__single--album__img">
                                        <a href="/uploads/albums/small/<?= $album['image'] ?>" data-fancybox="article_slider_1">
                                            <img src="/uploads/albums/small/<?= $album['image'] ?>" loading="lazy">
                                        </a>
                                    </div>
                                <?php endif; ?>
                                <div class="inc__single--album___text content_text">
                                    <h2 style="text-align: center;"><?= $album['name'] ?></h2>
                                    <p><?= inc_truncate_words($album['content'], 10, '...') ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="inc__single--song-items-wrapper">
                        <div class="inc__single--song-item-container">
                            <?php foreach ($singles_in_album as $single): ?>
                                <?php include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/singles_item.php'); ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>