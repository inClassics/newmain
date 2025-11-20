<div id="content_wrapper" class="wrapper_block content_wrapper">
    <div id="content" class="block content_block">
        <h1 class="area_page_title"><?= @$seo['h1']; ?></h1>

        <div class="inc__page-single__head-block">

            <?php if ($single['image']) { ?>
                <div class="inc__page-single__head-block--image">
                    <div class="inc__page-single__head-block--image-inner">

                        <?php if (!empty($single['youtube_1_embed'])) {
                            echo $single['youtube_1_embed'];
                        } else { ?>
                            <img src="<?= ((!empty($single['image'])) ? @$single['image'] : ''); ?>">



                        <?php } ?>
                    </div>
                    <div class="content_text">
                        <?php if (!empty($single['date'])) { ?>
                            <div><strong><?= @$translations['release_year']; ?>:</strong> <?= date('Y', @$single['date']); ?></div>
                        <?php } ?>
                        <?php if (!empty($single['label'])) { ?>
                            <div><strong><?= @$translations['label']; ?>:</strong> <?= @$single['label']; ?></div>
                        <?php } ?>
                    </div>

                </div>
            <?php } ?>
            <div class="inc__page-single__head-block--content">
                <div class="inc__page-single__head-block--content-inner">


                    <?php if (!empty($single['shop_link'])) { ?>
                        <div class="inc__page-single__head-block--button">
                            <a href="<?= htmlspecialchars($single['shop_link']); ?>" class="btn btn-simple btn-block" target="_blank"><?= @$translations['buy_cd']; ?></a>
                        </div>
                    <?php } ?>

                    <?php if (!empty($single['spotify']) or correct_array($single['services'])) { ?>
                        <div class="title_semibig"><?= @$translations['listen_online']; ?></div>

                        <div class="inc__page-single__services--wrapper">

                            <?php if (correct_array($single['services'])) { ?>
                                <div class="inc__page-single__services--container">
                                    <div class="inc__page-single__services--inner">
                                        <div class="inc__page-single__services--items inc__service-icon-trigger--js">
                                            <?php foreach ($single['services'] as $service) { ?>
                                                <div class="inc__page-single__services--item">
                                                    <div class="inc__page-single__services--item_inner">
                                                        <a href="<?= htmlspecialchars($service['link']); ?>" data-service="<?= htmlspecialchars(@$service['name']); ?>" class="inc__page-single__services--item-link" target="_blank">
                                                            <p class="inc__page-single__services--title"><?= htmlspecialchars(@$service['name']); ?></p>

                                                            <p class="inc__page-single__services--btn-text btn">Play</p>

                                                        </a>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>



                            <?php if (!empty($single['spotify'])) { ?>
                                <div class="inc__page-single__spotify-iframe">
                                    <div class="inc__page-single__spotify-iframe-inner">
                                        <iframe src="<?= htmlspecialchars($single['spotify']); ?>" width="100%" height="320px" frameborder="0"></iframe>
                                    </div>
                                </div>
                            <?php } ?>


                        </div>
                    <?php } ?>



                </div>
            </div>
        </div>


        <div class="inc__page-single__content-top">
            <div class="inc__page-single__content-top__tw">
                <!-- about - change to translations -->
                <h2 class="inc__page-single__content-top__title">About</h2>

                <div class="inc__page-single__content-top__cw">



                    <div class="content_text">
                        <?= $single['content'] ?>

                    </div>
                </div>
            </div>
            <?php if (isset($single['performers_ids']) and correct_array($single['performers_ids'])) { ?>


                <div class="people_items">
                    <h3 class="people_items--name">Performers</h3>
                    <div class="people_items--people-w">
                        <?php foreach ($persons as $person) { ?>
                            <!-- change back t o $_SERVER['DOCUMENT_ROOT'] -->
                            <?php include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/persons_item.php'); ?>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>

        </div>




        <?php echo !empty($score['images']) || !empty($single['file']) ? '<div class="inc__page-single__scores-wrapper">' : '' ?>

        <?php if (!empty($score['images'])) { ?>
            <h3>Scores</h3>



            <?php $GLOBALS['fancybox'] = true;
            $GLOBALS['swiper'] = true;
            $images_count = is_array($score['images']) ? count($score['images']) : 0;

            ?>
            <div class="inc__page-single__img-wrapper">
                <div class="inc__page-single__img-wrapper__block">
                    <?php $slider_id = 'article_slider_1' ?>
                    <div class="article_image_block_slider_wrapper">
                        <div class="swiper article_image_block_slider simple_swiper" id="<?= $slider_id ?>">
                            <div class="swiper-wrapper">

                                <?php
                                if ($images_count > 0) {
                                    foreach ($score['images'] as $i_i => $image) { ?>
                                        <div class="swiper-slide">

                                            <a href="<?= $image['image'] ?>" data-fancybox="<?= $slider_id ?>">


                                                <img src="<?= $image['image'] ?>" loading="lazy">



                                            </a>
                                        </div>

                                    <?php }
                                } else {
                                    ?>
                                    <a href="<?= $image['image']  ?>" data-fancybox="<?= $slider_id ?>">


                                        <img src="<?= $image['image']  ?>" loading="lazy">



                                    </a>
                                <?php
                                }
                                ?>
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
                <div class="clear"></div>
            </div>

            <?php
            $swiper_slides_per_view = ($images_count > 1) ? '2' : '1';
            ?>
            <script>
                window.addEventListener('load', function() {
                    var swiderOptionsWide = {
                        slidesPerView: <?= $swiper_slides_per_view ?>,


                        freeMode: true,
                        watchSlidesProgress: true,
                        preloadImages: false,
                        lazy: true,
                        lazy: {
                            loadPrevNext: true,
                            loadPrevNextAmount: 3,
                        },
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        },
                        on: {
                            lazyImageReady: function(swiper) {
                                swiper.update();
                            }
                        }
                    };

                    var swiderOptionsNarrow = {
                        slidesPerView: 'auto',
                        freeMode: true,
                        watchSlidesProgress: true,
                        preloadImages: false,
                        lazy: true,
                        lazy: {
                            loadPrevNext: true,
                            loadPrevNextAmount: 3,
                        },
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        },
                        on: {
                            lazyImageReady: function(swiper) {
                                swiper.update();
                            }
                        }
                    };

                    new Swiper('#article_slider_1', swiderOptionsWide);
                });
            </script>
        <?php
        }
        ?>

        <?php if (!empty($single['file'])) {
        ?>



            <canvas id="pdfViewer" class="pdf_viewer_canva"></canvas>
            <div class="score--pagination">
                <div class="score--pagination__btns">
                    <button class="btn" id="prev">Previous</button>
                    <button class="btn" id="next">Next</button>
                </div>

                <span>Page: <span id="page_num"></span> / <span id="page_count"></span></span>
            </div>



            <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
            <script>
                var url = "<?= $single['file'] ?>"; // Ensure this file is protected
                var pdfjsLib = window["pdfjs-dist/build/pdf"];
                var pdfDoc = null,
                    pageNum = 1,
                    pageRendering = false,
                    pageNumPending = null,
                    scale = .8,
                    canvas = document.getElementById("pdfViewer"),
                    ctx = canvas.getContext("2d");

                // Load PDF
                pdfjsLib.getDocument(url).promise.then(function(pdf) {
                    pdfDoc = pdf;
                    document.getElementById("page_count").textContent = pdf.numPages;
                    renderPage(pageNum);
                });

                function renderPage(num) {
                    pageRendering = true;
                    pdfDoc.getPage(num).then(function(page) {
                        var viewport = page.getViewport({
                            scale: scale
                        });
                        canvas.height = viewport.height;
                        canvas.width = viewport.width;

                        var renderContext = {
                            canvasContext: ctx,
                            viewport: viewport
                        };
                        var renderTask = page.render(renderContext);

                        renderTask.promise.then(function() {
                            pageRendering = false;
                            if (pageNumPending !== null) {
                                renderPage(pageNumPending);
                                pageNumPending = null;
                            }
                        });
                    });

                    document.getElementById("page_num").textContent = num;
                }

                function queueRenderPage(num) {
                    if (pageRendering) {
                        pageNumPending = num;
                    } else {
                        renderPage(num);
                    }
                }

                document.getElementById("prev").addEventListener("click", function() {
                    if (pageNum <= 1) return;
                    pageNum--;
                    queueRenderPage(pageNum);
                });

                document.getElementById("next").addEventListener("click", function() {
                    if (pageNum >= pdfDoc.numPages) return;
                    pageNum++;
                    queueRenderPage(pageNum);
                });

                document.addEventListener("DOMContentLoaded", function() {
                    var pdfContainer = document.getElementById("pdfViewer");

                    // Disable right-click inside PDF container only
                    pdfContainer.addEventListener("contextmenu", (event) => event.preventDefault());

                    // Prevent Ctrl+S and Ctrl+P inside PDF container
                    pdfContainer.addEventListener("keydown", (event) => {
                        if (event.ctrlKey && (event.key === "s" || event.key === "p")) {
                            event.preventDefault();
                            alert("Downloading is disabled for this document.");
                        }
                    });
                });
            </script>

        <?php } ?>

        <?php echo !empty($score['images']) || !empty($single['file']) ? '</div>' : '' ?>




        <?php


        // Check if quotes exist and are in the correct format
        if (correct_array($single['quotes'])) {

        ?>


            <!-- quote start -->


            <div id="album-item-page-quotes" class="incquote">
                <div class="incquote__items">
                    <div class="incquote__item">
                        <div class="incquote__left content_text">
                            <svg class="incquote__icon--open" width="100%" height="100%" viewBox="0 0 28 20" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xml:space="preserve" xmlns:serif="http://www.serif.com/" style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;">
                                <g transform="matrix(1,0,0,1,-10,-14)">
                                    <rect x="0" y="0" width="48" height="48" style="fill:none;fill-rule:nonzero;" />
                                </g>
                                <g transform="matrix(1,0,0,1,-10,-14)">
                                    <path d="M12,34L18,34L22,26L22,14L10,14L10,26L16,26L12,34ZM28,34L34,34L38,26L38,14L26,14L26,26L32,26L28,34Z" style="fill-rule:nonzero;" />
                                </g>
                            </svg>

                            <div class="incquote__left-content">

                                <?php if (correct_array($inc_quote_text)) {
                                    foreach ($inc_quote_text as $index => $quote) {
                                ?>
                                        <div class="incquote__left-text <?= $index == 0 ? 'active' : '' ?>" data-quote="<?= $index ?>">
                                            <p><?= $quote ?></p>
                                        </div>
                                <?php
                                    }
                                } ?>
                            </div>
                        </div>

                        <div class="incquote__right content_text">
                            <div class="incquote__right-content">
                                <?php
                                foreach ($quote_auth as $index => $quote_author) {
                                ?>
                                    <p class="incquote__right-author <?= $index == 0 ? 'active' : '' ?>" data-quote="<?= $index ?>"><?= $quote_author ?></p>
                                <?php
                                }
                                ?>
                            </div>
                            <svg class="incquote__icon--close" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:serif="http://www.serif.com/" width="100%" height="100%" viewBox="0 0 28 20" version="1.1" xml:space="preserve" style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;">
                                <g transform="matrix(1,0,0,1,-10,-14)">
                                    <rect x="0" y="0" width="48" height="48" style="fill:none;fill-rule:nonzero;" />
                                </g>
                                <g transform="matrix(1,0,0,1,-10,-14)">
                                    <path d="M12,34L18,34L22,26L22,14L10,14L10,26L16,26L12,34ZM28,34L34,34L38,26L38,14L26,14L26,26L32,26L28,34Z" style="fill:white;fill-rule:nonzero;" />
                                </g>
                                <script xmlns="" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="incquote__btn-wrapper">

                    <?php if ($quote_count > 1) { ?>
                        <div class="incquote__buttons">
                            <div class="incquote__btn incquote__btn--prev"><span class="material-icons"> west </span></div>
                            <div class="incquote__btn incquote__btn--next"><span class="material-icons"> east </span></div>
                        </div>

                        <div class="incquote__counter">

                            <p><span class="incquote__counter--current">1</span> /<span class="incquote__counter--total"><?= $quote_count ?></span></p>
                        </div>
                    <?php } ?>

                </div>
            </div>


            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    let maxHeight = 0;
                    document.querySelectorAll(".incquote__left-text").forEach(el => {
                        const currentHeight = el.offsetHeight;
                        if (currentHeight > maxHeight) maxHeight = currentHeight;
                    });
                    document.querySelector(".incquote__left-content").style.height = `${maxHeight + 113}px`;

                    let currentActiveSlide = 0;
                    const quotesText = document.querySelectorAll(".incquote__left-text");
                    const authors = document.querySelectorAll(".incquote__right-author");
                    const totalSlides = quotesText.length;

                    const updateCounter = () => {
                        document.querySelector(".incquote__counter--current").textContent = currentActiveSlide + 1;
                    };

                    const moveToSlide = (newSlide) => {
                        quotesText.forEach((quote, index) => {
                            quote.style.transform = `translateX(${index === newSlide ? 0 : -100}%)`;
                            quote.classList.toggle("active", index === newSlide);
                        });

                        authors.forEach((author, index) => {
                            author.style.transform = `translateX(${index === newSlide ? 0 : -100}%)`;
                            author.classList.toggle("active", index === newSlide);
                        });

                        currentActiveSlide = newSlide;
                        updateCounter();
                    };

                    document.querySelector(".incquote__btn--next").addEventListener("click", () => {
                        const nextSlide = (currentActiveSlide + 1) % totalSlides;
                        moveToSlide(nextSlide);
                    });

                    document.querySelector(".incquote__btn--prev").addEventListener("click", () => {
                        const prevSlide = (currentActiveSlide - 1 + totalSlides) % totalSlides;
                        moveToSlide(prevSlide);
                    });

                    moveToSlide(currentActiveSlide);
                });
            </script>
        <?php


        }
        ?>




        <?php if (!empty($single['youtube_2_embed'])) { ?>
            <div class="inc__page-single__behind-scenes-container">
                <div class="content_text">
                    <h3>Behind the Scenes</h3>
                    <div class="inc__page-single__behind-scenes-container--iframe">
                        <?= $single['youtube_2_embed'] ?>
                    </div>
                </div>
            </div>
        <?php } ?>




        <?php if (@$singles) { ?>
            <div class="items_also_block items_also_block--single">

                <div class="title_semibig"><?= @$translations['more_recordings']; ?></div>


                <div class="inc__single--song-items-wrapper">
                    <div class="inc__single--song-item-container">
                        <?php foreach ($singles as $single) {
                            $singles_item['services'] = $this->site_model->albums_services($single['services']);
                        ?>

                            <?php include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/singles_item.php'); ?>


                        <?php } ?>
                    </div>
                </div>

                <div class="btn-container text-center">
                    <a href="<?= @$lang_alias . @$item_page['alias']; ?>" class="btn btn-simple-filled"><?= @$translations['see_all']; ?></a>
                </div>
            </div>


        <?php } ?>
    </div>
    <div class="clear"></div>
</div>