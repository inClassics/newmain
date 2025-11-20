				<?php $screen_size = !empty($screen_size) ? $screen_size : 'desktop'; ?>
				<div class="inc__autoplay-gallery">
				    <div class="inc__autoplay-gallery--wrapper">


				        <div class="inc__autoplay-gallery--<?= $screen_size ?>" data-autoplay-gallery="cross-fade" data-autoplay-gallery-screen="<?= $screen_size ?>" <?= !empty($position) ? $position : '' ?>>
				            <?php foreach ($images as $image) { ?>
				                <img src="<?= $image['image'] ?>"
				                    alt="<?= $image['alt'] ? htmlspecialchars($image['alt']) : 'Gallery image' ?>"
				                    class="inc__slide-img <?= $screen_size ?>-img" />

				            <?php } ?>
				        </div>



				    </div>
				</div>