	<div class="article_content_block<?= ((!empty($content['class'])) ? ' ' . @$content['class'] : '') ?>" data-incblock="repertoire-block">
	    <div class="article_content_text">
	        <h3 class="inc__repertoire__title-js" id="<?= slugify($content['title']) ?>"><?= @$content['title'] ?></h3>
	        <div class="content_text inc__repertoire__text-js"><?= @$content['text']; ?></div>
	    </div>
	</div>