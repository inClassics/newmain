<?php

$design_options = $GLOBALS['design_options']['events-page'] ?? [];
// Assume $c_i is your block counter, incremented elsewhere in your loop
// and $content contains the “tabs” block as shown.

// 1) Optional block title
if (!empty($content['title'])): ?>
    <div class="title_semibig"><?= htmlspecialchars($content['title']) ?></div>
<?php endif; ?>

<?php if (!empty($content['tabs']) && is_array($content['tabs'])): ?>
    <!-- 2) Tab nav -->
    <ul class="tabs">
        <?php
        // Determine the first tab ID to mark it active
        $firstTab = array_key_first($content['tabs']);
        foreach ($content['tabs'] as $tabIndex => $tab): ?>
            <li
                id="tab-<?= $c_i ?>--<?= $tabIndex ?>"
                class="<?= $tabIndex === $firstTab ? 'active-tab' : '' ?>"
                data-tab-id="<?= $tabIndex ?>">
                <?= htmlspecialchars($tab['name']) ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- 3) Tab content panes -->
    <div class="tabs-content">
        <?php foreach ($content['tabs'] as $tabIndex => $tab): ?>
            <div
                id="tab-content-<?= $c_i ?>--<?= $tabIndex ?>"
                class="tab-pane <?= $tabIndex === $firstTab ? 'active' : '' ?>"
                data-tab-id="<?= $tabIndex ?>">
                <?php

                if (!empty($tab['blocks']) && is_array($tab['blocks'])):
                    foreach ($tab['blocks'] as $c_i => $content):




                        if ($content['type'] == 'images') { ?>
                            <?php include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/pages/content_blocks/content_type_images.php'); ?>
                        <?php } else { ?>
                            <?php if (empty(@$article['content'][$c_i - 1]) or @$article['content'][$c_i - 1]['type'] == 'images') { ?>
                                <div class="wrapper_block content_wrapper">
                                    <div class="block content_block">
                                    <?php } ?>
                                    <?php if (@$content['type'] == 'chess') {
                                        include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/pages/content_blocks/content_type_chess.php');
                                    } else if (@$content['type'] == 'event') {

                                        include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/pages/content_blocks/content_type_event.php');
                                    } else if (@$content['type'] == 'newests') {
                                        include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/pages/content_blocks/content_type_newests.php');
                                    } else if (@$content['type'] == 'cards') {
                                        include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/pages/content_blocks/content_type_cards.php');
                                    } else if (!empty(@$content['type'] == 'repertoire')) {
                                        include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/pages/content_blocks/content_type_repertoire.php');
                                    } else if (!empty($content['text'])) {
                                        include(@$_SERVER['DOCUMENT_ROOT'] . '/application/views/site/pages/content_blocks/content_type_text.php');
                                    } ?>
                                    <?php if (empty(@$article['content'][$c_i + 1]) or @$article['content'][$c_i + 1]['type'] == 'images') { ?>
                                        <div class="clear"></div>
                                    </div>
                                </div>
                            <?php } ?>
                <?php }
                    endforeach;
                endif;
                ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>