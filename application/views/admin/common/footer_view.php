	<div id="input_choice_modal" class="modal" style="width:90%;height:calc(70vh);">
		<div>
			<div id="input_choice_modal_content" style="height:calc(70vh);"></div>
		</div>
	</div>

	<script>
		window.userSettings = {
			timeFormat: <?= json_encode($GLOBALS['settings']['inc_time_format__admin'] ?? 'H:i') ?>, // 'H:i' = 24-hour, 'h:i A' = 12-hour
			dateFormat: <?= json_encode($GLOBALS['settings']['inc_date_format__admin'] ?? 'd.m.Y') ?>
		};

		console.log(window.userSettings.timeFormat)
		console.log(window.userSettings.dateFormat)
	</script>

	<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	<script src="/assets/libs/materialize/js/materialize.min.js"></script>
	<script src="/assets/libs/functions.js"></script>
	<script src="/assets/admin/js/scripts.js?v=<?= @filectime('assets/admin/js/scripts.js'); ?>"></script>
	<script src="/assets/admin/js/inc-common-functions.js?v=<?= @filectime('assets/admin/js/inc-common-functions.js'); ?>"></script>
	<script src="/assets/admin/js/inc-admin-tutorial.js?v=<?= @filectime('assets/admin/js/inc-admin-tutorial.js'); ?>"></script>

	<script src="/custom/js/script_admin.js?v=<?= @filectime('custom/js/script_admin.js'); ?>"></script>


	<link href="/assets/libs/jquery/fancybox/jquery.fancybox.min.css" rel="stylesheet">
	<script src="/assets/libs/jquery/fancybox/jquery.fancybox.min.js"></script>

	<?php if (@$GLOBALS['datepicker']) { ?>
		<?php $GLOBALS['scripts'][] = '<script>$(function(){$(".datepicker").datepicker({format:"dd.mm.yyyy", parse:"dd.mm.yyyy"}); });</script>'; ?>
	<?php } ?>

	<?php if (is_array(@$GLOBALS['scripts'])) { ?>
		<?php foreach (@$GLOBALS['scripts'] as $script) {
			echo $script;
		} ?>
	<?php } ?>

	<div id="inc__sidenav-overlay--js" class='inc__sidenav-overlay'></div>
	</body>

	</html>