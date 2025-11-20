	<div id="content_wrapper" class="wrapper_block content_wrapper">
		<div id="content" class="block content_block">
			<h1 class="title_big"><?= @$seo['h1']; ?></h1>
			<div class="albums_items<?php if (correct_array(@$albums) and count(@$albums) > 2) {
										echo ' masonry_lazy_loading album_items_js';
									} else {
										echo ' album_items_few';
									} ?>">
				<?php
				if (@$albums) {
					foreach ($albums as $albums_item) {
						include($_SERVER['DOCUMENT_ROOT'] . '/application/views/site/blocks/albums_item.php');
					}
				}
				?>
			</div>
			<div class="text_center pagination ajax_items_pagination_js" data-area="albums">
				<?= @$this->pagination->create_links(); ?>
			</div>
		</div>
		<div class="clear"></div>
	</div>
	<?php
	if (@$albums) {
		$GLOBALS['fancybox']  	= true;
		$GLOBALS['masonry']		= true;
		$GLOBALS['scripts'][]	= '<script>
				$(function() {
					var $grid = $(".album_items_js").masonry({});
					$grid.imagesLoaded().progress(function(){
						$grid.masonry("layout");
					});
					
					$grid.one("layoutComplete", function( event, laidOutItems ) {
						$(".album_items_js").addClass("loaded");
					} );
				});
			</script>';
	}
	?>