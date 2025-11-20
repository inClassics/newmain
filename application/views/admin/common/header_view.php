	<?php $this->current_user = @$GLOBALS['current_admin']; ?>
	<?php $privileges = @$GLOBALS['current_admin']['privileges'];
	$admin = $this->admin_auth_model->is_admin(); ?>
	<header>
		<div class="navbar-fixed">
			<nav class="navbar white">
				<div class="nav-wrapper">
					<ul id="nav-mobile" class="right">
						<li><a href="/<?= @$GLOBALS['admin_root_url']; ?>admins" class="waves-effect"><i class="material-icons">person</i></a></li>
						<li><a href="/<?= @$GLOBALS['admin_root_url']; ?>login/logout" class="waves-effect"><i class="material-icons">logout</i></a></li>
					</ul>
					<a href="#" data-target="sidenav-left" class="sidenav-trigger left"><i class="material-icons black-text">menu</i></a>

					<!--a href="/" class="brand-logo grey-text text-darken-4"><?= @$GLOBALS['site_name']; ?></a-->

					<div class="header-info">
						<?php if (@$unit and @$this->privileges['create']) { ?>
							<a href="/<?= @$GLOBALS['admin_root_url']; ?><?= @$unit; ?>/create"><span class="material-icons">add_circle</span></a>
						<?php } ?>
						<?= @$title_head; ?>
					</div>
				</div>
			</nav>
		</div>
		<ul id="sidenav-left" class="sidenav sidenav-fixed">
			<li><a href="/" class="logo-container"><img src="/custom/images/logo_admin.png"></a></li>
			<li class="no-padding">
				<ul class="collapsible collapsible-accordion">
					<?php if (correct_array(@$GLOBALS['menu_array'])) { ?>
						<?php foreach ($GLOBALS['menu_array'] as $menu) { ?>
							<li class="bold waves-effect<?= ((@$menu['active']) ? ' active' : ''); ?>">
								<?php if (correct_array(@$menu['items'])) { ?>
									<a class="collapsible-header" tabindex="0" <?= @$menu['attr']; ?>><?= @$menu['icon']; ?><?= @$menu['name']; ?><i class="material-icons chevron">chevron_left</i></a>
									<div class="collapsible-body">
										<ul>
											<?php foreach ($menu['items'] as $menu_) { ?>
												<li>
													<a href="<?= preg_replace('/\{adm\}/', @$GLOBALS['admin_root_url'], @$menu_['link']); ?>" class="waves-effect<?= ((@$menu_['active']) ? ' active' : ''); ?>"><?= @$menu_['icon']; ?><?= @$menu_['name']; ?></a>
												</li>
											<?php } ?>
										</ul>
									</div>
								<?php } else { ?>
									<a class="collapsible-header" href="<?= preg_replace('/\{adm\}/', @$GLOBALS['admin_root_url'], @$menu['link']); ?>" <?= @$menu['attr']; ?>><?= @$menu['icon']; ?><?= @$menu['name']; ?></a>
								<?php } ?>
							</li>
						<?php } ?>
					<?php } ?>
				</ul>
			</li>
		</ul>
	</header>