<!DOCTYPE html>
<html prefix="og: https://ogp.me/ns#" lang="<?= @$GLOBALS['current_lang']['alias']; ?>">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title><?= @$seo['seo_title']; ?></title>
	<meta name="keywords" content="<?= htmlspecialchars(@$seo['seo_keywords']); ?>">
	<meta name="description" content="<?= htmlspecialchars(@$seo['seo_description']); ?>">
	<meta name="viewport" content="width=device-width">
	<meta name="viewport" content="initial-scale=1, maximum-scale=1">
	<meta property="og:title" content="<?= htmlspecialchars(@$seo['og_title']); ?>">
	<meta property="og:description" content="<?= htmlspecialchars(@$seo['og_description']); ?>">

	<?php
	// Ensure $settings['og_image'] is an array
	$og_images = is_array($settings['og_image']) ? $settings['og_image'] : [$settings['og_image']];

	// Filter valid strings (remove nested arrays)
	$og_images = array_filter($og_images, 'is_string');

	// Take the first valid image path, if exists
	$og_image = reset($og_images) ?: '';

	// Validate and generate correct URL
	$og_image_url = (!empty($og_image) && preg_match('/\.(jpg|jpeg|png|webp)$/i', $og_image))
		? base_url($og_image)
		: base_url('default-image.jpg'); // Fallback image if empty
	?>

	<?php if (!empty($og_image_url)) { ?>
		<meta property="og:image" content="<?= htmlspecialchars($og_image_url, ENT_QUOTES, 'UTF-8'); ?>">
	<?php } ?>
	<meta property="og:type" content="website">
	<meta property="og:url" content="<?= preg_replace('/\/index\.php/', '', current_url()); ?>">
	<link rel="canonical" href="<?= preg_replace('/\/index\.php/', '', current_url()); ?>">
	<?php if (count(@$GLOBALS['langs']) > 1 and is_array(@$GLOBALS['langs'])) { ?>
		<?php foreach ($GLOBALS['langs'] as $l) { ?>
			<link rel="alternate" hreflang="<?= $l['hreflang']; ?>" href="<?= base_url($l['alias_url'] . @$langs_menu[$l['id']]) ?>">
		<?php }	?>
	<?php }	?>
	<script>
		var referer = '<?= @$_SERVER['HTTP_REFERER']; ?>';
		var form_ajax_sending = '<?= htmlspecialchars(@$translations['form_ajax_sending']); ?>';
		var form_ajax_success = '<?= htmlspecialchars(@$translations['form_ajax_success']); ?>';
		var form_ajax_error = '<?= htmlspecialchars(@$translations['form_ajax_error']); ?>';
		var more = '<?= htmlspecialchars(@$translations['more']); ?>';
		var lang_id = '<?= @$GLOBALS['current_lang']['id']; ?>';
		var alias_url = '<?= @$GLOBALS['current_lang']['alias_url']; ?>';
		var form_sending = '<?= @$translations['sending']; ?>';
	</script>

	<?php if (@$GLOBALS['current_admin']) { ?>
		<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
		<link href="https://fonts.googleapis.com/css2?family=Material+Icons+Outlined" rel="stylesheet">
		<link href="/assets/libs/materialize/css/materialize.min.css" rel="stylesheet" type="text/css">

	<?php } ?>

	<link href="/assets/site/css/style.css?v=<?= filectime('assets/site/css/style.css'); ?>" rel="stylesheet" type="text/css">
	<link href="/assets/site/css/inc-common-styles-front.css?v=<?= filectime('assets/site/css/inc-common-styles-front.css'); ?>" rel="stylesheet" type="text/css">

	<link href="/custom/css/style.css?v=<?= @filectime('custom/css/style.css'); ?>" rel="stylesheet" type="text/css">

	<?php if (isset($settings['custom-favicon-path']) && !empty($settings['custom-favicon-path'])) {

		echo $settings['custom-favicon-path'];
	} else { ?>

		<link rel="icon" type="image/png" href="/custom/images/favicons/favicon-96x96.png" sizes="96x96" />
		<link rel="icon" type="image/svg+xml" href="/custom/images/favicons/favicon.svg" />
		<link rel="shortcut icon" href="/custom/images/favicons/favicon.ico" />
		<link rel="apple-touch-icon" sizes="180x180" href="/custom/images/favicons/apple-touch-icon.png" />
		<link rel="manifest" href="/custom/images/favicons/site.webmanifest" />
		<meta name="apple-mobile-web-app-title" content="<?= htmlspecialchars($GLOBALS['site_name']); ?>">

	<?php } ?>





	<meta name="msapplication-TileColor" content="#da532c">
	<meta name="theme-color" content="#ffffff">

	<?php if (!empty($settings['gtm_id'])) { ?>
		<!-- head Google Tag Manager -->
		<script>
			(function(w, d, s, l, i) {
				w[l] = w[l] || [];
				w[l].push({
					'gtm.start': new Date().getTime(),
					event: 'gtm.js'
				});
				var f = d.getElementsByTagName(s)[0],
					j = d.createElement(s),
					dl = l != 'dataLayer' ? '&l=' + l : '';
				j.async = true;
				j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
				f.parentNode.insertBefore(j, f);
			})(window, document, 'script', 'dataLayer', '<?= @$settings['gtm_id']; ?>');
		</script>
		<!-- End Google Tag Manager -->
	<?php } ?>
</head>


<body class="<?= @$this->router->fetch_method() ?><?= ((@$page_item['id'] > 0) ? '_' . @$page_item['id'] : '_' . @$item_page['id']); ?> <?= !empty(@$item_page['page_view']) ? @$item_page['page_view'] . "_page-view" : '' ?>" <?= !empty($settings['inc__website-classes']) ? 'data-incglobal="' . $settings['inc__website-classes'] . '"' : '' ?>>
	<?php if (!empty($settings['gtm_id'])) { ?>
		<!-- body Google Tag Manager (noscript) -->
		<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= @$settings['gtm_id']; ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
		<!-- End Google Tag Manager (noscript) -->
	<?php } ?>
	<?php if (isset($GLOBALS['settings']['incl__load-gsap'])) { ?>
		<div id="smooth-wrapper">
			<div id="smooth-content">

			<?php } ?>