	<div id="content_wrapper" class="wrapper_block">
		<div id="content" class="block">
			<div class="content_inner">
				<div class="content_left sidenav" id="sidenav">
					<div class="content_left_inner">
						<div class="content_left_inner">
							<div class="content_left_main">
								<div class="content_left_logout">
									<a href="/cabinet/logout">
										<img src="/custom/images/logout_img.png">
									</a>
								</div>
								<div class="content_left_avatar">
									<img src="/assets/site/images/no_avatar.png">
								</div>
								<div class="content_left_name"><?=@$GLOBALS['current_user']['first_name'];?> <?=@$GLOBALS['current_user']['last_name'];?></div>
							</div>
							<?php if (correct_array(@$GLOBALS['cabinet_menu'])) { ?>
							<div class="content_left_menu">
								<ul>
									<?php foreach ($GLOBALS['cabinet_menu'] as $menu_name=>$menu_item) { ?>
									<li><a href="<?=@$GLOBALS['virtual_office_link'];?><?=@$menu_item['link'];?>"><?=@$menu_item['name'];?></a></li>
									<?php } ?>
								</ul>
							</div>
							<?php } ?>
						</div>
					</div>
				</div>
				<!--a href="#" data-target="sidenav" class="sidenav-trigger"><i class="material-icons">menu</i></a-->
				<div class="content_main">
					<div class="content_main_inner">
					