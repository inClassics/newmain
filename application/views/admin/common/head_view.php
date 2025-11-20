<!DOCTYPE HTML>
<html>

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title><?php if (@$title_head != '') {
				echo @$title_head;
			} else {
				echo $this->lang->line('adm_seo_title');
			} ?></title>
	<meta name="viewport" content="width=device-width">
	<meta name="viewport" content="initial-scale=1, maximum-scale=1">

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
	<link href="/custom/images/favicons/favicon.ico" rel="shortcut icon" type="images/x-icon">

	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Material+Icons+Outlined" rel="stylesheet">
	<link href="/assets/libs/materialize/css/materialize.min.css" rel="stylesheet" type="text/css">
	<link href="/assets/site/css/fonts/gilroy/stylesheet.css" rel="stylesheet" type="text/css">
	<link href="/assets/libs/datatables/datatables.min.css" rel="stylesheet" type="text/css">
	<link href="/assets/admin/css/style.css?v=<?= filectime('assets/admin/css/style.css'); ?>" rel="stylesheet" type="text/css">
	<link href="/assets/admin/css/inc-common-styles.css?v=<?= filectime('assets/admin/css/inc-common-styles.css'); ?>" rel="stylesheet" type="text/css">
	<link href="/custom/css/style_admin.css?v=<?= filectime('custom/css/style_admin.css'); ?>" rel="stylesheet" type="text/css">


	<!-- code mirror for custom code editing  -->


	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/6.65.7/codemirror.min.css" integrity="sha512-uf06llspW44/LZpHzHT6qBOIVODjWtv4MxCricRxkzvopAlSWnTf6hpZTFxuuZcuNE9CBQhqE0Seu1CoRk84nQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/6.65.7/theme/monokai.min.css" integrity="sha512-R6PH4vSzF2Yxjdvb2p2FA06yWul+U0PDDav4b/od/oXf9Iw37zl10plvwOXelrjV2Ai7Eo3vyHeyFUjhXdBCVQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/6.65.7/codemirror.min.js" integrity="sha512-8RnEqURPUc5aqFEN04aQEiPlSAdE0jlFS/9iGgUyNtwFnSKCXhmB6ZTNl7LnDtDWKabJIASzXrzD0K+LYexU9g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/6.65.7/mode/javascript/javascript.min.js" integrity="sha512-I6CdJdruzGtvDyvdO4YsiAq+pkWf2efgd1ZUSK2FnM/u2VuRASPC7GowWQrWyjxCZn6CT89s3ddGI+be0Ak9Fg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/6.65.7/mode/css/css.min.js" integrity="sha512-rQImvJlBa8MV1Tl1SXR5zD2bWfmgCEIzTieFegGg89AAt7j/NBEe50M5CqYQJnRwtkjKMmuYgHBqtD1Ubbk5ww==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

	<script src="/assets/libs/jquery/jquery-3.6.0.min.js"></script>
	<script src="/assets/libs/datatables/datatables.min.js"></script>
	<script src="/assets/libs/jquery/jquery-ui.js"></script>
	<script src="/assets/libs/jquery/touch/jquery.ui.touch-punch.js"></script>
	<script src="/ckeditor/ckeditor.js"></script>
	<script src="/ckfinder/ckfinder.js"></script>
	<script>
		var admin_folder = '/<?= @$GLOBALS['admin_root_url']; ?>';
		var table = '<?= @$unit_table_prefix . @$unit . @$unit_table_suffix; ?>';
		<?php if (@$this->unit_new) { ?>
			var table = '<?= @$unit_table_prefix . @$this->unit_new . @$unit_table_suffix; ?>';
		<?php } ?>
		var table_counter = <?= ((isset($counter) and is_numeric(@$counter)) ? $counter : 0); ?>;
		var page_not_saved = false;
		var sort_type = '<?= ((@$this->sort_info['type'] == "DESC") ? "DESC" : "ASC"); ?>';
	</script>
</head>

<body class="has-fixed-sidenav" data-admin-type="<?= $GLOBALS['current_admin']['admin_type'] ?>">

	<?php
	$this->load->view('admin/tutorials/sidebar_view.php')
	?>

	<a href="#" id="inc__info-sidenav-trigger" class="inc__info-icon waves-effect waves-dark">
		<i class="material-icons">help</i>
	</a>