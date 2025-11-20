<?php
include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/header_images.php');

?>
<style>
    .repertoire-links-container {
        display: flex;
        width: 100%;
        justify-content: space-between;
        justify-items: center;
    }

    .content_text .repertoire-links__link {
        margin-top: 15px;
    }

    .ic__input-text-search-box:focus::placeholder {
        opacity: 0.3;
    }

    .ic__input-text-search-box:focus:-ms-input-placeholder {
        opacity: 0.3;
    }

    .ic__input-text-search-box:focus::-ms-input-placeholder {
        opacity: 0.3;
    }

    .inc__repertoire-links-container.content_text {
        text-align: left;
    }

    .inc__repertoire-links-container.content_text *+* {
        margin-top: 0;
    }

    .content_text .inc__repertoire-link-btn {
        background: var(--color_1);
        color: var(--text_color);
        padding: 5px 10px;
        display: inline-block;
        border-radius: 5px;
    }

    body.inc__filter-active [data-incblock]:not([data-incblock="repertoire-block"]) {
        display: none;
    }

    body.inc__filter-active .inc__repertoire-subheading {
        display: none;
    }
</style>
<div class="wrapper_block content_wrapper">
    <div class="block content_block">
        <h1 class="article_page_title"><?= ((!empty($article['h1'])) ? @$article['h1'] : @$article['name']); ?></h1>

    </div>
    <div class="clear"></div>
</div>

<div class="article_content_block inc__searchbar">
    <div class="article_content_text">
        <div class="content_text">
            <p><input class="ic__input-text-search-box" id="inc__repertoire-input--js" onkeyup="sortRepertoireByTextInput()" placeholder="Search for names.." type="text"></p>
        </div>
    </div>
    <div class="article_content_block inc__repertoire-subheading">
        <div class="article_content_text">
            <div class="content_text inc__repertoire-links-container">

            </div>
        </div>
    </div>
</div>

<div class="article_content_block inc__repertoire-subheading">
    <div class="article_content_text">
        <div class="content_text inc__repertoire-links-container">
            <?php


            foreach ($article['content'] as $block) {
                if (isset($block['type']) && $block['type'] === 'repertoire') {
                    if (!empty($block['title'])) { ?>

                        <a class="inc__repertoire-link-btn" href="#<?= slugify($block['title']) ?>"><?= $block['title'] ?></a>

            <?php  }
                }
            } ?>

        </div>
    </div>
</div>
<?php include('article_content__view.php'); ?>

<script>
    function sortRepertoireByTextInput() {
        const input = document.getElementById("inc__repertoire-input--js");
        const filter = input.value.toUpperCase();

        if (filter.length > 0) {
            document.body.classList.add("inc__filter-active");
        } else {
            document.body.classList.remove("inc__filter-active");
        }

        if ($(".inc__repertoire-links-container")[0] !== undefined) {
            if (input.value.length > 0) {
                $(".inc__repertoire-links-container").addClass("inc__hidden");
            } else {
                $(".inc__repertoire-links-container").removeClass("inc__hidden");
            }
        }

        $("[data-incblock='repertoire-block']").each(function() {
            const $block = $(this);
            const titleEl = $block.find(".inc__repertoire__title-js");
            const textContainer = $block.find(".inc__repertoire__text-js");
            const pieces = textContainer.find("p");
            let visibleCount = 0;

            pieces.each(function() {
                const txt = $(this).text();
                if (txt.toUpperCase().includes(filter)) {
                    $(this).show();
                    visibleCount++;
                } else {
                    $(this).hide();
                }
            });

            // Show/hide title
            if (visibleCount > 0) {
                titleEl.show();
                $block.show(); // Make sure the block is visible
            } else {
                titleEl.hide();
                $block.hide(); // Hide the entire block if no matching items
            }
        });
    }
</script>