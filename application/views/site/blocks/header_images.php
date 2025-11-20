<?php

$header_images_desktop;
$header_images_mobile;


?>
<?php


if (!empty($header_images_desktop) || !empty($header_images_mobile)) { ?>
    <div class="inc__header-img-wrapper">

        <?php
        if (count($header_images_desktop) == 1 and count($header_images_mobile) == 1) { ?>

            <img alt="cover image" class="inc__header-img-wrapper__img" src="<?= $header_images_desktop[0]['image'] ?>" srcset="<?= $header_images_desktop[0]['image'] ?>,  <?= $header_images_mobile[0]['image'] ?> 1050w">

        <?php } else if (count($header_images_desktop) == 1 and empty($header_images_mobile)) { ?>
            <img alt="cover image" class="inc__header-img-wrapper__img" src="<?= $header_images_desktop[0]['image'] ?>">
        <?php

        } else if (count($header_images_mobile) == 1 and empty($header_images_desktop)) { ?>
            <img alt="cover image" class="inc__header-img-wrapper__img" src="<?= $header_images_mobile[0]['image'] ?>">
            <?php

        } else {

            if ($item_page['header_gallery_style'] == 0) {
                $max_images = max(count($header_images_desktop), count($header_images_mobile)); ?>



                <div class="gallery-swiper main_slider simple_swiper swiper">
                    <div class="swiper-wrapper">
                        <?php for ($i = 0; $i < $max_images; $i++): ?>
                            <?php
                            $desktop = $header_images_desktop[$i]['image'] ?? null;
                            $mobile = $header_images_mobile[$i]['image'] ?? null;
                            $alt_text = $header_images_desktop[$i]['alt'] ?? $header_images_mobile[$i]['alt'] ?? 'Gallery image';
                            ?>
                            <div class="main_slide swiper-slide flex_block">
                                <div class="main_slide_image">
                                    <picture>
                                        <source srcset="<?= $mobile ?>" media="(max-width: 768px)">
                                        <img class="gallery-img swiper-lazy"
                                            src="<?= $desktop ?: $mobile ?>"
                                            data-src="<?= $desktop ?: $mobile ?>"
                                            alt="<?= htmlspecialchars($alt_text) ?>">
                                    </picture>
                                </div>
                                <div class="swiper-lazy-preloader"></div>
                            </div>
                        <?php endfor; ?>
                    </div>

                    <!-- Swiper Navigation & Pagination -->
                    <div class="swiper-navigation">

                        <div class="swiper-button-prev">

                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:serif="http://www.serif.com/" width="100%" height="39px" viewBox="0 0 231 231" version="1.1" xml:space="preserve" style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;">
                                <g id="circle" transform="matrix(-1,0,0,1,303,-82)">
                                    <circle cx="187.5" cy="197.5" r="115.5" />
                                </g>
                                <g transform="matrix(-10.5,0,0,10.5,237.75,-10.5)">
                                    <path d="M10,17L10,7L15,12L10,17Z" style="fill:white;fill-rule:nonzero;" />
                                </g>
                            </svg>


                        </div>
                        <div class="swiper-pagination"></div>
                        <div class="swiper-button-next">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:serif="http://www.serif.com/" width="100%" height="39px" viewBox="0 0 231 231" version="1.1" xml:space="preserve" style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;">
                                <g id="circle" transform="matrix(1,0,0,1,-72,-82)">
                                    <circle cx="187.5" cy="197.5" r="115.5" />
                                </g>
                                <g transform="matrix(10.5,0,0,10.5,-6.75,-10.5)">
                                    <path d="M10,17L10,7L15,12L10,17Z" style="fill:white;fill-rule:nonzero;" />
                                </g>
                            </svg>
                        </div>

                    </div>
                </div>

                <!-- Swiper JS Initialization -->
                <?php $GLOBALS['swiper'] = true; ?>
                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        new Swiper(".gallery-swiper", {
                            loop: true,
                            lazy: {
                                loadPrevNext: true // ✅ Preload adjacent images for smooth transitions
                            },
                            navigation: {
                                nextEl: ".swiper-button-next",
                                prevEl: ".swiper-button-prev"
                            },
                            pagination: {
                                el: ".swiper-pagination",
                                clickable: true
                            }
                        });
                    });
                </script>
                <?php
            } else {
                $max_images = max(count($header_images_desktop), count($header_images_mobile));

                if (count($header_images_desktop) > 1) {
                    $images = $header_images_desktop;
                    $screen_size = 'desktop';
                    $position = 'data-header-gallery="true"';
                ?>

                    <?php include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/gallery/animated_slideshow_crossfade.php');
                    ?>
                <?php
                }

                if (count($header_images_mobile) > 1) {
                    $images  = $header_images_mobile;
                    $screen_size = 'mobile';

                ?>

                    <?php include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/gallery/animated_slideshow_crossfade.php');
                    ?>
                <?php
                }

                ?>

        <?php   }
        } ?>
    </div>
<?php }
