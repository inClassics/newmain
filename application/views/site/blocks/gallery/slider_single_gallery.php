				<?php
                $id = !empty($id) ? $id : "single-slider-gallery";
                ?>
				<div class="swipre_gallery__wrappper">
				    <div class="swiper swipre_gallery__container--single" id="<?= $id ?>">
				        <div class="swiper-wrapper">
				            <?php foreach ($images as $i_i => $image) { ?>
				                <div class="swiper-slide">
				                    <a href="<?= ((!empty($image['image'])) ? htmlspecialchars(@$image['image']) : '#'); ?>" data-fancybox="gallery">
				                        <img
				                            alt="<?= !empty($image['alt']) ? htmlspecialchars($image['alt']) : 'gallery image' ?>"
				                            src="<?= get_thumb_url($image['image']) ?>">
				                    </a>
				                </div>
				            <?php } ?>
				        </div>

				        <div class="swiper-button-next"></div>
				        <div class="swiper-button-prev"></div>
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