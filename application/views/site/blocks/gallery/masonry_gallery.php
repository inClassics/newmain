<?php
$id = !empty($gallery_id) ? $gallery_id : 'masonry-gallery';
?>
<div class="gallery_photos masonry_lazy_loading <?= !empty($gallery_photos_class) ? $gallery_photos_class : '' ?>" id="<?= $id ?>">
    <?php foreach ($images as $gallery_image) { ?>
        <div class="gallery_photo">
            <div class="gallery_photo_inner">
                <a href="<?= ((!empty($gallery_image['image'])) ? @$gallery_image['image'] : '#'); ?>" data-fancybox="gallery" data-caption="<?= htmlspecialchars($gallery_image['alt'] ?? 'Gallery image', ENT_QUOTES, 'UTF-8') ?>">>
                    <img
                        alt="<?= htmlspecialchars(!empty($gallery_image['alt']) ? $gallery_image['alt'] : 'gallery image', ENT_QUOTES, 'UTF-8') ?>"
                        src="<?= @$gallery_image['image'] ?>">
                    <div class="gallery_photo_img">
                        <img src="<?= get_thumb_url($gallery_image['image']) ?>">
                    </div>
                    <?php if (isset($GLOBALS['settings']['media_item_display_alt'])) { ?>
                        <?php if (!empty($gallery_image['alt'])) { ?>
                            <p class="inc__img-title"><?= htmlspecialchars($gallery_image['alt'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php   } ?>
                    <?php } ?>
                </a>
            </div>
        </div>
    <?php } ?>
</div>

<?php

$GLOBALS['fancybox']    = true;
$GLOBALS['masonry']        = true;
$GLOBALS['scripts'][]    = '<script>
				
				var $grid = $("#' . $id . '").masonry({});
				$grid.imagesLoaded().progress(function(){
					$grid.masonry("layout");
				});
				
				$grid.one("layoutComplete", function(event, laidOutItems) {
					$("#' . $id . '").addClass("loaded");
				});
				
			</script>';

?>