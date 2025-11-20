	<div class="login_page">
		<div class="login_page_inner">
			<div class="login_page_content">
				<div class="login_page_content_head">
					<a href="/"><img src="/custom/images/logo.png"></a>
				</div>
				<div class="show_form_tabs_js">
					<form action="#" method="POST" class="show_form_tab_js cabinet__form-js" id="login_form" data-action="login">
						<div class="input-field">
							<input type="text" id="login_email" name="login" value="email@email.com" required>
							<label for="login_email">Email</label>
						</div>
						<div class="input-field">
							<input type="password" id="login_password" name="password" value="11112222" required>
							<label for="login_password">Password</label>
						</div>
						<div class="form_result ajax_form_result_js"></div>
						<div class="input-field text-center">
							<button class="btn btn-simple btn-block waves-effect waves-light" type="submit">Login</button>
						</div>
						<div class="text-center">
							<a href="#forgot_form" class="login_page_link show_form_tab_link_js">Forgot password</a>
						</div>
					</form>
					<form action="#" method="POST" class="show_form_tab_js cabinet__form-js" id="forgot_form" style="display:none;" data-action="forgot">
						<div class="input-field">
							<input type="text" id="forgot_email" name="email" required>
							<label for="forgot_email">Email</label>
						</div>
						<div class="form_result ajax_form_result_js"></div>
						<div class="input-field text-center">
							<button class="btn btn-simple btn-block waves-effect waves-light" type="submit">Restore</button>
						</div>
						<div class="text-center">
							<a href="#login_form" class="login_page_link show_form_tab_link_js">Login</a>
						</div>
					</form>
					<form action="#" method="POST" class="show_form_tab_js cabinet__form-js" id="restore_form" style="display:none;" data-action="restore">
						<div class="input-field">
							<input type="password" id="restore_password" name="password" required>
							<label for="restore_password">Password</label>
						</div>
						<div class="input-field">
							<input type="password" id="restore_password_confirm" name="password_confirm" required>
							<label for="restore_password_confirm">Confirm Password</label>
						</div>
						<div class="form_result ajax_form_result_js"></div>
						<div class="input-field text-center">
							<button class="btn btn-simple btn-block waves-effect waves-light" type="submit">Restore</button>
						</div>
						<div class="text-center">
							<a href="#login_form" class="login_page_link show_form_tab_link_js">Login</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	
	<div class="alerts alerts_js"></div>

	<script src="/assets/libs/jquery/jquery-3.6.0.min.js"></script>
	<script src="/assets/libs/materialize/js/materialize.min.js"></script>
	
	<script>
		$('.show_form_tab_link_js').click(function(e){
			e.preventDefault();
			var show_form_tab_id = $(this).attr('href').replace(/^\#/,'');
			$(this).closest('.show_form_tabs_js').find('.show_form_tab_js').each(function(){
				if (show_form_tab_id == $(this).attr('id')) {
					$(this).slideDown(200);
				} else {
					$(this).slideUp(200);
				}
			});
		});

		$('.cabinet__form-js').submit(function (e) {
			e.preventDefault();
			if ($(this).find('.input_error').length == 0) {
				if (!$(this).hasClass('ajax_form_sending_js')) {
					var form_id = $(this).attr('id');
				
					$('#'+form_id).addClass('ajax_form_sending_js');
					
					$('#'+form_id).find('button[type="submit"]').attr('disabled', true);
					
					var formData = new Array;
					formData = $(this).serialize();
					formData = formData+'&form_id='+form_id;
					
					$('#'+form_id).find('.ajax_form_result_js').append('<div class="form_result_success">Sending...</div>');
					$('#'+form_id).find('.ajax_form_result_js *').each(function(){
						if ($(this).css('display')=='none') {
							$(this).slideDown(200);
						} else {
							$(this).slideUp(200, function() {$(this).remove();});
						}
					});
					
					xhr = $.post(
						'/ajax_cabinet/'+$(this).attr('data-action'),
						formData,
						function(data,status){
							if(status=='success') {
								setTimeout(function(){
									$('#'+data.form_id).find('.ajax_form_result_js').append(data.html);
									$('#'+data.form_id).find('.ajax_form_result_js *').each(function(){
										if ($(this).css('display')=='none') {
											$(this).slideDown(200);
										} else {
											$(this).slideUp(200, function() {$(this).remove();});
										}
									});
									
									if (data.status != '1'){
										$('#'+data.form_id).removeClass('ajax_form_sending_js');
										$('#'+data.form_id).find('button[type="submit"]').removeAttr('disabled');
									}
									
									if (data.status == 1) {
										if (data.refresh == 1) {
											setTimeout(function(){
												location.href = '/cabinet';
											}, 1000);
										} else {
											if (data.form_id == 'login_form') {
												setTimeout(function(){location.reload();}, 1000);
											} else if (data.form_id == 'recovery_form') {
												$('.recovery_form_inner').slideUp(200);
											}
										}
									}
								}, 1000);
							} else {
								$('#'+form_id).removeClass('ajax_form_sending_js');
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