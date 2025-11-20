<div class="article_content_block<?= ((!empty($content['class'])) ? ' ' . @$content['class'] : '') ?>" data-incblock="event-block">
    <div class="article_content_text">
        <?php if (!empty(@$content['title']) or !empty(@$content['subtitle'])) { ?>
            <div class="event_page_point">
                <?php if (!empty(@$content['title'])) { ?>
                    <div class="event_page_point_title"><?= @$content['title']; ?></div>
                <?php } ?>
                <?php if (!empty(@$content['subtitle'])) { ?>
                    <div class="event_page_point_text"><?= @$content['subtitle']; ?></div>
                <?php } ?>
            </div>
        <?php } ?>
        <?php if (!empty(@$content['text'])) { ?>
            <div class="content_text"><?= @$content['text']; ?></div>
        <?php } ?>
        <?php if (correct_array(@$content['persons'])) {
            $persons_page_alias = @$content['persons_page_alias']; ?>
            <div class="people_items">
                <?php foreach ($content['persons'] as $person) { ?>
                    <?php include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/persons_item.php'); ?>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>