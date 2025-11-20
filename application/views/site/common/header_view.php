	<?php
	$main_menu = $this->autoload_model->get_item_lang('menus', 2, @$GLOBALS['current_lang']['id']);
	if ($main_menu and $main_menu['status'] == 1) {
		$main_menu_items 	= $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'menus_items', array('status' => 1, 'menus_id' => $main_menu['id']), false, array(array('field' => 'sort_order', 'type' => 'ASC')));
		$main_menu					= array();
		if ($main_menu_items) {
			foreach ($main_menu_items as $main_menu_item) {
				$main_menu[intval($main_menu_item['parent_id'])][$main_menu_item['id']] = $main_menu_item;
			}
		}
	}
	?>
	<header id="main_menu_block" class="main_menu_block_<?= intval(@$settings['main_menu_type']); ?>">
		<div id="main_menu_wrapper" class="wrapper_block ">
			<div id="main_menu" class="block">
				<?php if (!empty($settings['logo_html']) or !empty($settings['logo'])) { ?>
					<a href="/<?= preg_replace('/\/$/', '', @$GLOBALS['current_lang']['alias_url_home']); ?>" class="logo_main_menu">
						<?php if (!empty($settings['logo_html'])) { ?>
							<?= preg_replace('/\{alt\}/', ' alt="' . htmlspecialchars(@$translations['logo_alt']) . '"', $settings['logo_html']); ?>
						<?php } else if (!empty($settings['logo'])) { ?>
							<img src="<?= htmlspecialchars($settings['logo']); ?>" alt="<?= @$translations['logo_alt']; ?>">
						<?php } ?>
					</a>
				<?php } ?>
				<?php if (correct_array(@$main_menu[0])) { ?>
					<div class="menu_block main_menu_js" id="menu" tabindex="-1">
						<div class="menu_inner right-sheet">
							<div class="menu_narrow">
								<div class="menu_content">
									<nav class="main_menu">
										<ul>
											<?php if (false) { ?>
												<?php foreach ($main_menu[0] as $menu_item) { ?>
													<li <?= (($menu_item['id'] == @$item_page['id']) ? ' class="current"' : ''); ?>><a href="<?= @$lang_alias . (($menu_item['alias'] != '/') ? $menu_item['alias'] : ''); ?>"><?= @$menu_item['name']; ?></a></li>
												<?php } ?>
											<?php } ?>
											<?php foreach ($main_menu[0] as $menu_item) { ?>
												<?php if (correct_array(@$main_menu[$menu_item['id']])) { ?>
													<li class="dropdown__items main_menu_dropdown_js">
														<a href="#" class="main_menu_dropdown_trigger_js" data-target="header__menu-<?= @$menu_item['id']; ?>"><?= @$menu_item['name']; ?> <i class="material-icons dropdown__items-main-menu-arrow">expand_more</i></a>
														<ul id="header__menu-<?= @$menu_item['id']; ?>" class="dropdown-content">
															<?php foreach ($main_menu[$menu_item['id']] as $menu_item_2) { ?>
																<li <?= (($menu_item_2['id'] == @$item_page['id']) ? ' class="current"' : ''); ?>><a href="<?= @$lang_alias . (($menu_item_2['alias'] != '/') ? $menu_item_2['alias'] : ''); ?>"><?= @$menu_item_2['name']; ?></a></li>
															<?php } ?>
														</ul>
													</li>
												<?php } else { ?>
													<li <?= (($menu_item['id'] == @$item_page['id']) ? ' class="current"' : ''); ?>><a href="<?= @$lang_alias . (($menu_item['alias'] != '/') ? $menu_item['alias'] : ''); ?>"><?= @$menu_item['name']; ?></a></li>
												<?php } ?>
											<?php } ?>
										</ul>
									</nav>
								</div>
							</div>
						</div>
					</div>
				<?php } ?>
				<?php if (is_array(@$GLOBALS['langs']) and count(@$GLOBALS['langs']) > 1) { ?>
					<div class="main_menu_langs">
						<div class="langs_menu dropdown__items">
							<a href="#" class="langs_menu_button langs_menu_dropdown_trigger_js" data-target="header_langs" aria-haspopup="true" aria-label="<?= @$translations['languages']; ?>" aria-expanded="true"><?= @$GLOBALS['current_lang']['name_2']; ?> <i class="material-icons">expand_more</i></a>
							<ul id="header_langs" class="dropdown-content" role="listbox" aria-labelledby="hl_list">
								<?php foreach ($GLOBALS['langs'] as $lang) { ?>
									<li class="<?= (($lang['id'] == @$GLOBALS['current_lang']['id']) ? ' current' : ''); ?>">
										<a href="/<?= preg_replace('/\/$/', '', @$lang['alias_url'] . @$langs_menu[$lang['id']]); ?>">
											<?= @$lang['name_2']; ?>
										</a>
									</li>
								<?php } ?>
							</ul>
						</div>
					</div>
				<?php } ?>
				<?php if (correct_array(@$main_menu[0])) { ?>
					<button class="menu_button modal-trigger" href="#menu">
						<span class="material-icons">menu</span>
					</button>
				<?php } ?>
				<div class="clear"></div>
			</div>
		</div>
	</header>
	<main>