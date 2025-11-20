<?php if (@$article['content'][$c_i - 1]['type'] != 'chess' or !correct_array(@$article['content'][$c_i - 1]['images'])) { ?>
    <div class="article_content_block" data-incblock="chess-block">
        <div class="article_block_items">
        <?php } ?>
        <div class="article_block_item<?= ((!empty($content['align'])) ? ' article_block_item_' . $content['align'] : ''); ?><?= ((!empty($content['class'])) ? ' ' . @$content['class'] : '') ?>">
            <div class="article_block_item_inner">
                <?php if (count(@$content['images']) > 1) {
                    $GLOBALS['fancybox'] = true;
                    $slider_id = 'article_slider_' . (count($array_swipers) + 1); ?>
                    <div class="article_block_item_img article_block_item_img_width_slider">
                        <div class="article_block_item_img_slider_wrapper">
                            <div class="swiper article_block_item_img_slider simple_swiper" id="<?= $slider_id ?>">
                                <div class="swiper-wrapper">
                                    <?php foreach ($content['images'] as $i_i => $image) { ?>
                                        <div class="swiper-slide">
                                            <?php include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/article_image_item.php'); ?>
                                        </div>
                                    <?php }
                                    $array_swipers[] = array('id' => $slider_id, 'type' => 'wide'); ?>
                                </div>
                                <div class="swiper-button-prev"><svg width="30" height="51">
                                        <use xlink:href="/custom/images/icons.svg#arrow-l"></use>
                                    </svg></div>
                                <div class="swiper-button-next"><svg width="30" height="51">
                                        <use xlink:href="/custom/images/icons.svg#arrow-r"></use>
                                    </svg></div>
                                <div class="swiper-pagination"></div>
                            </div>
                        </div>
                    </div>
                <?php } else { ?>
                    <div class="article_block_item_img">
                        <?php foreach ($content['images'] as $i_i => $image) { ?>
                            <?php include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/article_image_item.php'); ?>
                        <?php } ?>
                    </div>
                <?php } ?>
                <div class="article_block_text">
                    <div class="article_block_text_inner">
                        <div class="content_text"><?= @$content['text']; ?></div>
                    </div>
                </div>
            </div>
        </div>
        <?php if (@$article['content'][$c_i + 1]['type'] != 'chess' or !correct_array(@$article['content'][$c_i + 1]['images'])) { ?>
        </div>
    </div>
<?php } ?>