<?php $id = !empty($id) ? $id : 'row_gallery' ?>
<div class="row_gallery_wrapper swipre_gallery_wrappper">
    <div class="swiper row_gallery simple_swiper inc__swiper-loading-js" id="<?= $id ?>">
        <div class="swiper-wrapper">


            <?php foreach ($images as $slider_image) { ?>

                <div class="swiper-slide">
                    <a href="<?= ((!empty($slider_image['image'])) ? htmlspecialchars(@$slider_image['image']) : '#'); ?>" data-fancybox="gallery">
                        <img
                            alt="<?= !empty($slider_image['alt']) ? htmlspecialchars($slider_image['alt']) : 'gallery image' ?>"
                            src="<?= get_thumb_url($slider_image['image']) ?>">
                    </a>
                </div>
            <?php } ?>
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

<?php
$GLOBALS['fancybox']      = true;
$GLOBALS['swiper']        = true;
$GLOBALS['scripts'][]     = '<script>
				$(window).on("load", function() {
					var swiper = new Swiper("#' . $id . '", {
						' . ((count($images) == 1) ? 'centeredSlides: true,' : '') . '
						slidesPerView: "auto",
						freeMode: true,
						watchSlidesProgress: true,
						preloadImages: false,
						lazy: true,
						lazy: {
							loadPrevNext: true,
							loadPrevNextAmount: 3,
						},
						navigation: {
							nextEl: ".swiper-button-next",
							prevEl: ".swiper-button-prev",
						},
						on: {
                            init: function() {
                                    document.getElementById("' . $id . '").classList.remove("inc__swiper-loading-js");
                                },
                                lazyImageReady: function(swiper) {
                                    swiper.update();
                                }
                            },
					});
				});
			</script>';
?>