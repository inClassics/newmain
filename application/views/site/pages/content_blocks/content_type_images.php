<?php if (correct_array(@$content['images'])) {
    $GLOBALS['fancybox'] = true; ?>
    <?php if (@$content['scheme'] == 'gallery') {
        $gallery_id = 'gallery_photos_' . (count($array_galleries) + 1); ?>
        <div class="article_image_wrapper_block<?= ((!empty($content['class'])) ? ' ' . @$content['class'] : '') ?>" data-incblock="image-block-masonry">
            <div class="article_image_block block">
                <div class="gallery_photos masonry_lazy_loading" id="<?= $gallery_id ?>">
                    <?php foreach ($content['images'] as $i_i => $image) { ?>
                        <div class="gallery_photo">
                            <div class="gallery_photo_inner">
                                <?php include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/article_image_item.php'); ?>
                            </div>
                        </div>
                    <?php }
                    $array_galleries[] = array('id' => $gallery_id, 'type' => 'wide'); ?>
                </div>
            </div>
            <div class="clear"></div>
        </div>
    <?php } else { ?>
        <div class="article_image_wrapper_block<?= ((!empty($content['class'])) ? ' ' . @$content['class'] : '') ?>" data-incblock="image-block-slider">
            <div class="article_image_block">
                <?php if (count(@$content['images']) > 1) {
                    $slider_id = 'article_slider_' . (count($array_swipers) + 1); ?>
                    <div class="article_image_block_slider_wrapper">
                        <div class="swiper article_image_block_slider simple_swiper" id="<?= $slider_id ?>">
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
                <?php } else { ?>
                    <?php foreach ($content['images'] as $i_i => $image) { ?>
                        <?php include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/article_image_item.php'); ?>
                    <?php } ?>
                <?php } ?>
            </div>
            <div class="clear"></div>
        </div>
    <?php } ?>
<?php } ?>