				<?php if (correct_array(@$this->breadcrumbs) or @$show_item_save) { ?>
					<nav class="horisontal_noscroll">
						<div class="nav-wrapper">
							<?php if (@$show_item_save) { ?>
								<a href="#" class="breadcrumb breadcrumb_button item_form_submit_js"><span class="material-icons">save</span></a>
							<?php } ?>
							<?php if (@$item['front_link']) { ?>
								<a href="<?= htmlspecialchars(preg_replace('/^\/\/$/', '/', @$item['front_link'])); ?>" class="breadcrumb breadcrumb_button" target="_blank"><span class="material-icons">visibility</span></a>
							<?php } ?>
							<a href="/<?= @$GLOBALS['admin_root_url']; ?>" class="breadcrumb"><span class="material-icons">home</span></a>
							<?php if (correct_array(@$this->breadcrumbs)) { ?>
								<?php foreach ($this->breadcrumbs as $b) { ?>
									<a href="<?= @$b['link'] ?>" class="breadcrumb"><?= @$b['name'] ?></a>
								<?php } ?>
							<?php } ?>
						</div>
					</nav>
				<?php } ?>