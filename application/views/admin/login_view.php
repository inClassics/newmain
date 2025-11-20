<html lang="en">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<title><?= $GLOBALS['site_name']; ?> - <?= $this->lang->line('adm_log_in'); ?></title>
	<meta name="viewport" content="width=device-width">
	<meta name="viewport" content="initial-scale=1, maximum-scale=1">

	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Material+Icons+Outlined" rel="stylesheet">
	<link href="/assets/libs/materialize/css/materialize.min.css" rel="stylesheet" type="text/css">
	<link href="/assets/site/css/fonts/gilroy/stylesheet.css" rel="stylesheet" type="text/css">
	<link href="/assets/admin/css/login.css" rel="stylesheet" type="text/css">

	<link rel="apple-touch-icon" sizes="57x57" href="/custom/images/favicons/apple-icon-57x57.png">
	<link rel="apple-touch-icon" sizes="60x60" href="/custom/images/favicons/apple-icon-60x60.png">
	<link rel="apple-touch-icon" sizes="72x72" href="/custom/images/favicons/apple-icon-72x72.png">
	<link rel="apple-touch-icon" sizes="76x76" href="/custom/images/favicons/apple-icon-76x76.png">
	<link rel="apple-touch-icon" sizes="114x114" href="/custom/images/favicons/apple-icon-114x114.png">
	<link rel="apple-touch-icon" sizes="120x120" href="/custom/images/favicons/apple-icon-120x120.png">
	<link rel="apple-touch-icon" sizes="144x144" href="/custom/images/favicons/apple-icon-144x144.png">
	<link rel="apple-touch-icon" sizes="152x152" href="/custom/images/favicons/apple-icon-152x152.png">
	<link rel="apple-touch-icon" sizes="180x180" href="/custom/images/favicons/apple-icon-180x180.png">
	<link rel="icon" type="image/png" sizes="192x192" href="/custom/images/favicons/android-icon-192x192.png">
	<link rel="icon" type="image/png" sizes="32x32" href="/custom/images/favicons/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="96x96" href="/custom/images/favicons/favicon-96x96.png">
	<link rel="icon" type="image/png" sizes="16x16" href="/custom/images/favicons/favicon-16x16.png">
	<link rel="manifest" href="/custom/images/favicons/manifest.json">
	<meta name="msapplication-TileColor" content="#ffffff">
	<meta name="msapplication-TileImage" content="/custom/images/favicons/ms-icon-144x144.png">
	<meta name="theme-color" content="#ffffff">
	<link rel="shortcut icon" href="/custom/images/favicons/favicon.ico">
</head>

<body>
	<div class="login_page">
		<div class="login_page_inner">
			<div class="login_page_content">
				<div class="login_page_content_head">
					<a href="/"><img src="/custom/images/logo_admin.png"></a>
				</div>
				<div class="login_page_content_body show_form_tabs_js">
					<form action="#" method="POST" class="ajax_form_js show_form_tab_js" id="login_form" <?php if (@$this->account_restore) {
																												echo ' style="display:none;"';
																											} ?>>
						<input type="hidden" name="action" value="login">
						<div class="input-field">
							<input type="text" id="login_email" name="login" class="login_text_input_text" id="login_input" required>
							<label for="login_email" class=""><?= $this->lang->line('auth_field_login'); ?></label>
						</div>
						<div class="input-field">
							<input type="password" id="login_password" name="password" required>
							<label for="login_password" class=""><?= $this->lang->line('auth_field_password'); ?></label>
						</div>
						<div class="form_result ajax_form_result_js"></div>
						<div class="input-field text-center">
							<button class="btn btn-simple btn-block waves-effect waves-light" type="submit"><?= $this->lang->line('auth_button_login'); ?></button>
						</div>
						<div class="text-center">
							<a href="#forgot_form" class="login_page_link show_form_tab_link_js"><?= $this->lang->line('auth_link_forgot'); ?></a>
						</div>
					</form>

					<form action="#" method="POST" class="ajax_form_js show_form_tab_js" id="forgot_form" style="display:none;">
						<input type="hidden" name="action" value="forgot">
						<div class="input-field">
							<input type="text" name="email" id="forgot_email" required>
							<label for="forgot_email"><?= $this->lang->line('auth_field_email'); ?></label>
						</div>
						<div class="form_result ajax_form_result_js"></div>
						<div class="input-field text-center">
							<button class="btn btn-simple btn-block waves-effect waves-light" type="submit"><?= $this->lang->line('auth_button_forgot'); ?></button>
						</div>
						<div class="text-center">
							<a href="#login_form" class="login_page_link show_form_tab_link_js"><?= $this->lang->line('auth_link_login'); ?></a>
						</div>
					</form>
					<?php if (@$this->account_restore) { ?>
						<form action="#" method="POST" class="ajax_form_js show_form_tab_js" id="restore_form">
							<?php if (@$this->account_restore_id) { ?>
								<input type="hidden" name="action" value="restore">
								<input type="hidden" name="admin" value="<?= htmlspecialchars(@$_GET['admin']); ?>">
								<input type="hidden" name="code" value="<?= htmlspecialchars(@$_GET['code']); ?>">
								<div class="input-field">
									<input type="password" name="password" id="restore_password" required>
									<label for="restore_password"><?= $this->lang->line('auth_field_password'); ?></label>
								</div>
								<div class="input-field">
									<input type="password" name="password_confirm" id="restore_password_confirm" required>
									<label for="restore_password_confirm"><?= $this->lang->line('auth_field_password_confirm'); ?></label>
								</div>
								<div class="form_result ajax_form_result_js"></div>
								<div class="input-field text-center">
									<button class="btn btn-simple btn-block waves-effect waves-light" type="submit"><?= $this->lang->line('auth_button_restore'); ?></button>
								</div>
								<div class="text-center">
									<a href="#login_form" class="login_page_link show_form_tab_link_js"><?= $this->lang->line('auth_link_login'); ?></a>
								</div>
							<?php } else { ?>
								<div class="form_result ajax_form_result_js"><?= $this->lang->line('auth_forgot_link_expired'); ?></div>
								<div class="text-center">
									<a href="#forgot_form" class="login_page_link show_form_tab_link_js"><?= $this->lang->line('auth_link_forgot'); ?></a>
								</div>
							<?php } ?>
						</form>
					<?php } ?>
				</div>
				<br>
				<div class="login_page_content_footer">
					<div><?= $this->lang->line('adm_powered_by'); ?> <a href="https://inclassics.com" target="_blank">inClassics</a></div>
					<div>
						<a href="https://inclassics.com" target="_blank">
							<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:serif="http://www.serif.com/" width="50px" height="50px" viewBox="0 0 800 857" version="1.1" xml:space="preserve" style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;margin-top:10px;">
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
							</svg>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script src="/assets/libs/materialize/js/materialize.min.js"></script>
	<script src="/assets/libs/jquery/jquery-3.6.0.min.js"></script>
	<script>
		$('.show_form_tab_link_js').click(function(e) {
			e.preventDefault();
			var show_form_tab_id = $(this).attr('href').replace(/^\#/, '');
			$(this).closest('.show_form_tabs_js').find('.show_form_tab_js').each(function() {
				if (show_form_tab_id == $(this).attr('id')) {
					$(this).slideDown(200);
				} else {
					$(this).slideUp(200);
				}
			});
		});

		$('.ajax_form_js').submit(function(e) {
			e.preventDefault();
			if ($(this).find('.input_error').length == 0) {
				if (!$(this).hasClass('ajax_form_sending_js')) {
					var form_id = $(this).attr('id');

					$('#' + form_id).addClass('ajax_form_sending_js');

					$('#' + form_id).find('button[type="submit"]').attr('disabled', true);

					var formData = new Array;
					formData = $(this).serialize();
					formData = formData + '&form_id=' + form_id;

					$('#' + form_id).find('.ajax_form_result_js').append('<div class="form_result_success"><?= $this->lang->line('auth_form_sending'); ?></div>');
					$('#' + form_id).find('.ajax_form_result_js *').each(function() {
						if ($(this).css('display') == 'none') {
							$(this).slideDown(200);
						} else {
							$(this).slideUp(200, function() {
								$(this).remove();
							});
						}
					});

					xhr = $.post(
						'/<?= @$GLOBALS['admin_root_url']; ?>login/ajax',
						formData,
						function(data, status) {
							if (status == 'success') {
								setTimeout(function() {
									$('#' + data.form_id).find('.ajax_form_result_js').append(data.html);
									$('#' + data.form_id).find('.ajax_form_result_js *').each(function() {
										if ($(this).css('display') == 'none') {
											$(this).slideDown(200);
										} else {
											$(this).slideUp(200, function() {
												$(this).remove();
											});
										}
									});

									if (data.status != '1') {
										$('#' + data.form_id).removeClass('ajax_form_sending_js');
										$('#' + data.form_id).find('button[type="submit"]').removeAttr('disabled');
									}

									if (data.status == 1) {
										if (data.refresh == 1) {
											setTimeout(function() {
												location.reload();
											}, 1000);
										} else {
											if (data.form_id == 'login_form') {
												setTimeout(function() {
													location.reload();
												}, 1000);
											} else if (data.form_id == 'recovery_form') {
												$('.recovery_form_inner').slideUp(200);
											}
										}
									}
								}, 1000);
							} else {
								$('#' + form_id).removeClass('ajax_form_sending_js');
							}
						},
						'json');
				}
			} else {
				$(this).find('.input_error').focus();
			}
			return false;
		});
	</script>
</body>

</html>