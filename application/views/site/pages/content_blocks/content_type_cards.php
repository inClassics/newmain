<div class="article_content_block<?= ((!empty($content['class'])) ? ' ' . @$content['class'] : '') ?>" data-incblock="cards-block">
    <?php if (!empty(@$content['title'])) { ?>
        <div class="title_semibig"><?= @$content['title']; ?></div>
    <?php } ?>
    <?php if (correct_array(@$content['items'])) { ?>
        <div class="items_also press_items press_items_center">
            <?php foreach ($content['items'] as $card) { ?>

                <?php
                $imageAlt = '';

                if (!empty($card['image'])) {
                    $imageAlt = !empty($card['file'])
                        ? htmlspecialchars($card['file'])
                        : (!empty($card['link'])
                            ? htmlspecialchars($card['link'])
                            : htmlspecialchars($card['name'] ?? ''));


                    $imageAlt = generateAltTextFromUrl($imageAlt, $card['name']);
                }
                ?>

                <div class="press_item">
                    <?php if (!empty($card['button'])) { ?>
                        <div class="press_item_button_simple">
                            <a href="<?= ((!empty($card['file'])) ? htmlspecialchars(@$card['file']) : ((!empty($card['link'])) ? htmlspecialchars(@$card['link']) : '#')); ?>" class="btn btn-simple btn-block"><?= @$card['button']; ?></a>
                        </div>
                    <?php } ?>
                    <a href="<?= ((!empty($card['file'])) ? htmlspecialchars(@$card['file']) : ((!empty($card['link'])) ? htmlspecialchars(@$card['link']) : '#')); ?>" class="press_item_link" target="_blank">
                        <div class="press_item_image">
                            <div class="press_item_image_narrow">
                                <img
                                    alt="<?= $imageAlt ?>"
                                    src="<?= ((!empty($card['image'])) ? @$card['image'] : ''); ?>">
                            </div>
                        </div>
                        <div class="press_item_content_block">
                            <div class="press_item_content">
                                <div class="press_item_content_text">
                                    <div class="press_item_title"><?= @$card['name']; ?></div>
                                    <?php if (!empty($card['info'])) { ?>
                                        <div class="press_item_info"><?= @$card['info']; ?></div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</div>