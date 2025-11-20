	</main>

	<?php
	// var_dump($this->autoload_model->get_options()['footer-block-2']);
	?>
	<footer id="footer_wrapper" class="wrapper_block" <?= ((!empty($settings['footer_bg'])) ? ' style="background-image:url(\'' . htmlspecialchars($settings['footer_bg']) . '\');"' : ''); ?>>
		<?php if (!empty($settings['footer_bg'])) { ?><div id="footer_wrapper_bg"></div><?php } ?>
		<div id="footer" class="block">
			<div id="footer_narrow">
				<div class="footer_content">
					<div class="footer_blocks">
						<div class="footer_block">
							<div class="footer_block_inner">
								<div class="footer_title text-center"><?= @$translations['footer_title']; ?></div>
								<div class="footer_button">

									<a href="#subscribe_email" class="btn btn-simple btn-block modal-trigger"><?= @$translations['footer_email_button']; ?></a>

								</div>
								<?php $socials = $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'info_socials', array('status' => 1), false, array(array('field' => 'sort_order', 'type' => 'ASC'))); ?>
								<?php if ($socials) { ?>
									<nav class="footer_socials">
										<ul>
											<?php foreach ($socials as $social) { ?>
												<li><a href="<?= htmlspecialchars(@$social['link']); ?>" target="_blank" alt="<?= htmlspecialchars(@$social['name']); ?>"><?= @$social['image']; ?></a></li>
											<?php } ?>
										</ul>
									</nav>
								<?php } ?>
							</div>
						</div>
						<?php
						$footer_menu_1 			= $this->autoload_model->get_item_lang('menus', 3, @$GLOBALS['current_lang']['id']);
						$footer_menu_2 			= $this->autoload_model->get_item_lang('menus', 4, @$GLOBALS['current_lang']['id']);
						if ($footer_menu_1 and $footer_menu_1['status'] == 1) {
							$footer_menu_1['items'] = $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'menus_items', array('status' => 1, 'menus_id' => $footer_menu_1['id']), false, array(array('field' => 'sort_order', 'type' => 'ASC')));
						}
						if ($footer_menu_2 and $footer_menu_2['status'] == 1) {
							$footer_menu_2['items'] = $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'menus_items', array('status' => 1, 'menus_id' => $footer_menu_2['id']), false, array(array('field' => 'sort_order', 'type' => 'ASC')));
						}
						?>
						<?php if (correct_array(@$footer_menu_1['items'])) { ?>
							<div class="footer_block">
								<div class="footer_block_inner">
									<nav class="footer_menu">
										<ul>
											<?php foreach ($footer_menu_1['items'] as $menu_item) { ?>
												<li><a href="/<?= @$GLOBALS['current_lang']['alias_url']; ?><?= (($menu_item['alias'] != '/') ? $menu_item['alias'] : ''); ?>"><?= @$menu_item['name']; ?></a></li>
											<?php } ?>
										</ul>
									</nav>
								</div>
							</div>
						<?php } ?>
						<?php if (correct_array(@$footer_menu_2['items'])) { ?>
							<div class="footer_block">
								<div class="footer_block_inner">
									<nav class="footer_menu">
										<ul>
											<?php foreach ($footer_menu_2['items'] as $menu_item) { ?>
												<li><a href="/<?= @$GLOBALS['current_lang']['alias_url']; ?><?= (($menu_item['alias'] != '/') ? $menu_item['alias'] : ''); ?>"><?= @$menu_item['name']; ?></a></li>
											<?php } ?>
										</ul>
									</nav>
								</div>
							</div>
						<?php } ?>
					</div>
				</div>

				<div class="copyright">
					<div class="copyright_left"><?= @$translations['copyright']; ?></div>
					<div class="copyright_right"><a href="https://inclassics.com" target="_blank"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:serif="http://www.serif.com/" width="30px" height="30px" viewBox="0 0 800 857" version="1.1" xml:space="preserve" style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;vertical-align: bottom;">
								<g transform="matrix(4.16667,0,0,4.16667,-322.924,-812.014)">
									<g opacity="0.2">
										<g transform="matrix(1,0,0,1,262.367,242.15)">
											<path d="M0,110.975C-17.815,137.286 -47.943,154.58 -82.111,154.58C-136.838,154.58 -181.203,110.215 -181.203,55.488C-181.203,0.761 -136.838,-43.605 -82.111,-43.605C-47.105,-43.605 -16.341,-25.452 1.287,1.952L4.584,0.311C-13.659,-28.294 -45.669,-47.267 -82.111,-47.267C-138.86,-47.267 -184.865,-1.262 -184.865,55.488C-184.865,112.237 -138.86,158.242 -82.111,158.242C-46.506,158.242 -15.134,140.13 3.304,112.62L0,110.975Z" style="fill:white;fill-rule:nonzero;"></path>
										</g>
									</g>
								</g>
								<g transform="matrix(4.16667,0,0,4.16667,-322.924,-812.014)">
									<g opacity="0.6">
										<g transform="matrix(1,0,0,1,180.256,376.762)">
											<path d="M0,-158.246C-43.698,-158.246 -79.122,-122.822 -79.122,-79.123C-79.122,-35.425 -43.698,0 0,0C26.326,0 49.644,-12.861 64.027,-32.638L59.979,-34.653C46.373,-16.332 24.574,-4.459 0,-4.459C-41.235,-4.459 -74.664,-37.888 -74.664,-79.123C-74.664,-120.359 -41.235,-153.788 0,-153.788C25.417,-153.788 47.864,-141.083 61.349,-121.683L65.382,-123.69C51.135,-144.551 27.168,-158.246 0,-158.246" style="fill:white;fill-rule:nonzero;"></path>
										</g>
									</g>
								</g>
								<g transform="matrix(4.16667,0,0,4.16667,-322.924,-812.014)">
									<g opacity="0.8">
										<g transform="matrix(1,0,0,1,180.256,352.535)">
											<path d="M0,-109.793C-30.318,-109.793 -54.896,-85.215 -54.896,-54.897C-54.896,-24.578 -30.318,0 0,0C16.795,0 31.818,-7.55 41.889,-19.431L36.482,-22.123C27.504,-12.135 14.487,-5.85 0,-5.85C-27.088,-5.85 -49.047,-27.809 -49.047,-54.897C-49.047,-81.984 -27.088,-103.943 0,-103.943C15.348,-103.943 29.044,-96.89 38.038,-85.852L43.385,-88.513C33.342,-101.455 17.649,-109.793 0,-109.793" style="fill:white;fill-rule:nonzero;"></path>
										</g>
									</g>
								</g>
								<g transform="matrix(4.16667,0,0,4.16667,-322.924,-812.014)">
									<g opacity="0.2">
										<g transform="matrix(1,0,0,1,262.367,242.15)">
											<path d="M0,110.975C-17.815,137.286 -47.943,154.58 -82.111,154.58C-136.838,154.58 -181.203,110.215 -181.203,55.488C-181.203,0.761 -136.838,-43.605 -82.111,-43.605C-47.105,-43.605 -16.341,-25.452 1.288,1.952L4.584,0.311C-13.659,-28.294 -45.668,-47.267 -82.111,-47.267C-138.86,-47.267 -184.865,-1.262 -184.865,55.488C-184.865,112.237 -138.86,158.242 -82.111,158.242C-46.506,158.242 -15.133,140.13 3.304,112.62L0,110.975Z" style="fill:rgb(235,170,91);fill-rule:nonzero;"></path>
										</g>
									</g>
								</g>
								<g transform="matrix(4.16667,0,0,4.16667,-322.924,-812.014)">
									<g opacity="0.6">
										<g transform="matrix(1,0,0,1,180.256,376.762)">
											<path d="M0,-158.246C-43.698,-158.246 -79.123,-122.822 -79.123,-79.123C-79.123,-35.425 -43.698,0 0,0C26.326,0 49.644,-12.861 64.027,-32.638L59.979,-34.653C46.373,-16.332 24.574,-4.459 0,-4.459C-41.236,-4.459 -74.664,-37.888 -74.664,-79.123C-74.664,-120.359 -41.236,-153.788 0,-153.788C25.417,-153.788 47.864,-141.083 61.348,-121.683L65.382,-123.69C51.135,-144.551 27.168,-158.246 0,-158.246" style="fill:rgb(235,170,91);fill-rule:nonzero;"></path>
										</g>
									</g>
								</g>
								<g transform="matrix(4.16667,0,0,4.16667,-322.924,-812.014)">
									<g opacity="0.8">
										<g transform="matrix(1,0,0,1,180.256,352.535)">
											<path d="M0,-109.793C-30.319,-109.793 -54.897,-85.215 -54.897,-54.897C-54.897,-24.578 -30.319,0 0,0C16.794,0 31.818,-7.55 41.888,-19.431L36.482,-22.123C27.503,-12.135 14.487,-5.85 0,-5.85C-27.088,-5.85 -49.047,-27.809 -49.047,-54.897C-49.047,-81.984 -27.088,-103.943 0,-103.943C15.348,-103.943 29.044,-96.89 38.038,-85.852L43.384,-88.513C33.342,-101.455 17.649,-109.793 0,-109.793" style="fill:rgb(235,170,91);fill-rule:nonzero;"></path>
										</g>
									</g>
								</g>
							</svg><?= @$translations['developers']; ?></a></div>
				</div>

				<div class="clear"></div>
			</div>
		</div>
		<?php if (!empty($settings['footer_bg'])) { ?><div id="footer_bottom"></div><?php } ?>
	</footer>
	<?php if (@$GLOBALS['news_labels']) { ?>
		<style>
			<?php foreach ($GLOBALS['news_labels'] as $news_label) { ?>.articles_item_label_<?= $news_label['id']; ?> {
				<?= ((!empty($news_label['color'])) ? 'color:' . $news_label['color'] . ';' : ''); ?><?= ((!empty($news_label['color_bg'])) ? 'background:' . $news_label['color_bg'] . ';' : ''); ?>
			}

			<?php } ?>
		</style>
	<?php } ?>
	<?php if (@$GLOBALS['current_admin']) { ?>


		<a href="#adm_panel_link" data-target="adm_panel" data-admin-type='<?= $GLOBALS['current_admin']['admin_type'] ?>' class="adm_panel_link sidenav-trigger waves-effect waves-dark"><i class="material-icons">settings</i></a>

		<div class="adm_panel_wrapper sidenav" id="adm_panel" role="dialog">
			<div class="adm_panel_head">
				<a href="/<?= @$GLOBALS['admin_root_url']; ?>login/logout" class="adm_panel_logout"><i class="material-icons">logout</i></a>
				<div class="adm_panel_head_name"><?= @$GLOBALS['current_admin']['first_name'] . ' ' . @$GLOBALS['current_admin']['last_name']; ?></div>
			</div>
			<div class="adm_panel_menu">
				<ul>
					<?php if (!empty($admin_area_item)) { ?>
						<li><a href="/<?= @$GLOBALS['admin_root_url']; ?><?= @$admin_area; ?>/edit/<?= @$admin_area_item['id']; ?>"><i class="material-icons">edit</i> <?= @$translations['front_adm_edit_page']; ?></a></li>
					<?php } else if (!empty($item_page)) { ?>
						<li><a href="/<?= @$GLOBALS['admin_root_url']; ?>menus_items/edit/<?= @$item_page['id']; ?>"><i class="material-icons">edit</i> <?= @$translations['front_adm_edit_page']; ?></a></li>
					<?php } ?>
					<?php if (!empty($admin_area)) { ?>
						<li><a href="/<?= @$GLOBALS['admin_root_url']; ?><?= @$admin_area; ?>/create"><i class="material-icons">add_box</i> <?= @$translations['front_adm_create_page']; ?></a></li>
					<?php } ?>
					<li><a href="/<?= @$GLOBALS['admin_root']; ?>"><i class="material-icons">admin_panel_settings</i> <?= @$translations['front_adm_panel']; ?></a></li>
				</ul>
			</div>




			<p>Total Visits: <?= @$visit_stats['total_visits']; ?></p>
			<p>Bounce Count: <?= @$visit_stats['bounce_count']; ?></p>
			<p>Avg Duration: <?= @$visit_stats['avg_duration']; ?> seconds</p>
		</div>

		<?php $GLOBALS['scripts'][] = '<script>$(document).ready(function(){$(\'#adm_panel\').sidenav({edge:\'right\'});});</script>'; ?>
	<?php } ?>
	<?php
	if (intval(@$settings['notifications_speed']) >= 1 and intval(@$settings['notifications_speed']) < 1000) {
		$cond_array							=	array('status' => 1, 't.date >=' => time());
		$join_array							=	array();

		$join_array[] = array(
			'table'		=>	'events_locations as el',
			'condition'	=>	't.locations_id = el.id AND el.status = 1',
			'type'		=>	'left'
		);

		$join_array[] = array(
			'table'		=>	'countries as c',
			'condition'	=>	'((c.id = t.countries_id AND t.countries_id > 0) OR (c.id = el.countries_id AND t.countries_id IS NULL)) AND c.status = 1',
			'type'		=>	'left'
		);
		$join_array[] = array(
			'table'		=>	'countries_texts as ct',
			'condition'	=>	'ct.id = c.id AND ct.langs_id = ' . @$GLOBALS['current_lang']['id'],
			'type'		=>	'left'
		);


		$this->db->group_by('t.id');
		$this->db->select('t.*, tt.*, el.city as location_city, ct.name as country');

		//	$this->db->order_by('period_date', 'RANDOM');
		$this->db->order_by('date', 'ASC');
		$notifications_events = $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'events', $cond_array, $join_array, array(), 50);

		if ($notifications_events) {
			$persons_item_page = $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'menus_items', array('status' => 1, 'controllers_id' => 4));
			if ($persons_item_page) {
				$persons_page_alias = @$persons_item_page[0]['alias'];
			}
	?>
			<div class="notifications_bottom">
				<div class="notifications notifications_js">
					<?php $n = 0;
					foreach ($notifications_events as $notifications_event) {
						$n++; ?>
						<div class="notification_item notifications_item_js" <?= (($n == 1) ? ' style="display:block;"' : ''); ?>>
							<a href="<?= @$lang_alias . @$persons_page_alias . '/' . @$notifications_event['id'] . '-' . @$notifications_event['alias']; ?>">
								<div class="notification_item_inner block">
									<i class="material-icons-outlined">event_available</i>
									<div class="notification_item_content">
										<?= date('d/m/Y', @$notifications_event['date']); ?>
										<?= @$notifications_event['location_city']; ?>,
										<?= @$notifications_event['country']; ?>
										| <?= @$notifications_event['name']; ?>
									</div>
								</div>
							</a>
						</div>
					<?php } ?>
				</div>
				<div class="notifications_hidden notifications_hidden_js"></div>
			</div>
			<?php
			$GLOBALS['scripts'][] = "<script>
			var autoplay_speed	= " . intval(@$settings['notifications_speed']) . ";
			var speed 			= autoplay_speed*1000;
			var k 				= 400;

			$('.notifications_js').find('.notifications_item_js:first-child').slideDown(k);
			setInterval(async function() {
				$('.notifications_js').find('.notifications_item_js:first-child').slideUp(k, function(){
					$('.notifications_js').find('.notifications_item_js:first-child+.notifications_item_js').slideDown(k);
					
					$('.notifications_hidden_js').append($('.notifications_js').find('.notifications_item_js:first-child').clone());
					$('.notifications_hidden_js').find('.notifications_item_js').removeAttr('style');
					var first_element = $('.notifications_hidden_js').html();
					$('.notifications_js').append(first_element);
					$('.notifications_hidden_js').html('');
					
					$('.notifications_js').find('.notifications_item_js:first-child').remove();
					$('.notifications_hidden_js').html('');
				});
			}, speed);
		</script>";
			?>
	<?php }
	} ?>

	<?php if (!empty($settings['subscribe_email_form_code'])) { ?>
		<div class="modal modal-special modal_js" id="subscribe_email">
			<div class="modal-content">
				<?= @$settings['subscribe_email_form_code']; ?>
			</div>
		</div>
	<?php } else { ?>
		<div class="modal modal-small modal_js" id="subscribe_email">
			<div class="modal-content">
				<div class="1">
					<div class="title_small"><?= @$translations['popup_email_title']; ?></div>
					<form action="#" method="POST" class="show_block_js ajax_auth_form_js" id="subscribe_email_form">
						<div class="input-field">
							<input type="text" name="first_name" id="subscribe_first_name_field" required="">
							<label for="subscribe_first_name_field" class="active"><?= @$translations['newsletter_first_name']; ?><span class="required">*</span></label>
						</div>
						<div class="input-field">
							<input type="text" name="email" id="subscribe_email_field" required="">
							<label for="subscribe_email_field" class="active"><?= @$translations['newsletter_email']; ?><span class="required">*</span></label>
						</div>
						<div class="input-field text-center">
							<button class="btn btn-simple btn-block waves-effect waves-light" type="submit"><?= @$translations['popup_email_button']; ?></button>
						</div>
						<div class="text-center form_result ajax_form_result_js"></div>
					</form>
				</div>
			</div>
		</div>

		<style>
			.newsletter-message {

				padding: 5px;
				background: green;
				color: white;
				border-radius: 5px;

			}

			.newsletter-message--danger {
				background-color: #dc3545;
			}

			.newsletter-message--success {
				background-color: #28a745;

			}
		</style>

		<!-- <script>
			document.addEventListener("DOMContentLoaded", function() {
				// Select the form element
				const form = document.getElementById("subscribe_email_form");

				// Add submit event listener
				form.addEventListener("submit", function(e) {
					e.preventDefault(); // Prevent default form submission

					// Create a new FormData object
					const formData = new FormData(form);

					// Send AJAX request
					fetch("/qm/newsletter/submit_email_form_backup", {
							method: "POST",
							body: new URLSearchParams(formData) // Converts FormData to URL-encoded format
						})
						.then(response => response.json())
						.then(response => {
							const resultContainer = document.querySelector("#subscribe_email .form_result");
							if (response.status === "success") {
								// Display success message
								resultContainer.innerHTML = '<div class="alert alert-success">' + response.message + "</div>";
							} else {
								// Display error message
								resultContainer.innerHTML = '<div class="alert alert-danger">' + response.message + "</div>";
							}
						})
						.catch(() => {
							// Handle any errors that occur during the fetch
							document.querySelector("#subscribe_email .form_result").innerHTML = '<div class="alert alert-danger">An unexpected error occurred. Please try again later.</div>';
						});
				});
			});
		</script> -->
	<?php } ?>

	<div class="alert texter_info texter_info_js"></div>

	<script src="/assets/libs/jquery/jquery-3.6.0.min.js"></script>
	<script src="/assets/libs/materialize/js/materialize.min.js"></script>
	<script src="/assets/libs/functions.js?v=<?= @filectime('assets/libs/functions.js'); ?>"></script>
	<script src="/assets/site/js/scripts.js?v=<?= @filectime('assets/site/js/scripts.js'); ?>"></script>
	<script src="/assets/site/js/inc-common-scripts-front.js?v=<?= @filectime('assets/site/js/inc-common-scripts-front.js'); ?>"></script>


	<?php if (isset($settings['incl__load-gsap'])) {
		echo $settings['incl__load-gsap'];
	} ?>
	<script src="/custom/js/script.min.js?v=<?= @filectime('custom/js/script.min.js'); ?>"></script>

	<?php if (@$GLOBALS['swiper']) { ?>
		<link href="/assets/libs/swiper/swiper-bundle.min.css" rel="stylesheet" type="text/css">
		<script src="/assets/libs/swiper/swiper-bundle.min.js"></script>
	<?php } ?>
	<?php if (@$GLOBALS['fancybox']) { ?>
		<link href="/assets/libs/jquery/fancybox/jquery.fancybox.min.css" rel="stylesheet" type="text/css">
		<script src="/assets/libs/jquery/fancybox/jquery.fancybox.min.js"></script>
	<?php } ?>
	<?php if (@$GLOBALS['masonry']) { ?>
		<script src="/assets/libs/masonry/masonry.pkgd.js"></script>
		<script src="/assets/libs/masonry/imagesloaded.pkgd.js"></script>
	<?php } ?>
	<?php if (is_array(@$GLOBALS['scripts'])) { ?>
		<?php foreach (@$GLOBALS['scripts'] as $script) {
			echo $script;
		} ?>
	<?php } ?>
	<?php if (@$_GET['enable_profiler'] == 1) {
		$this->output->enable_profiler(TRUE);
	} ?>

	<?php if (isset($GLOBALS['settings']['incl__load-gsap'])) { ?>

		<!-- 
		closing these in head_view
			<div id="smooth-wrapper">
			<div id="smooth-content">
		-->
		</div>
		</div>



	<?php } ?>

	</body>

	</html>