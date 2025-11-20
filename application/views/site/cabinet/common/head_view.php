<!DOCTYPE html>
<html prefix="og: https://ogp.me/ns#" lang="<?=@$GLOBALS['current_lang']['alias'];?>">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
	<title><?=@$seo['seo_title'];?></title>
	<meta name="keywords" content="<?=htmlspecialchars(@$seo['seo_keywords']);?>">
	<meta name="description" content="<?=htmlspecialchars(@$seo['seo_description']);?>">
	<meta name="viewport" content="width=device-width">
	<meta name="viewport" content="initial-scale=1, maximum-scale=1">
	<meta property="og:title" content="<?=htmlspecialchars(@$seo['og_title']);?>">
	<meta property="og:description" content="<?=htmlspecialchars(@$seo['og_description']);?>">
	<meta property="og:image" content="<?=((!empty($seo['og_image']) and preg_match_all('/\.(jpg|JPG|jpeg|JPEG)$/',$seo['og_image'],$siq)) ? @$seo['og_image'] : base_url('/assets/site/images/logo.png'));?>">
	<meta property="og:type" content="website">
	<meta property="og:url" content="<?=preg_replace('/\/index\.php/', '', current_url());?>">
	<meta property="og:site_name" content="<?=htmlspecialchars(@$settings['og_site_name']);?>">
	<link rel="canonical" href="<?=base_url(@$GLOBALS['current_lang']['alias_url'].@$langs_menu[@$GLOBALS['current_lang']['id']])?>">
	<?php if (count(@$GLOBALS['langs'])>1 and is_array(@$GLOBALS['langs'])) { ?>
	<?php foreach ($GLOBALS['langs'] as $l) { ?>
	<link rel="alternate" hreflang="<?=$l['hreflang'];?>" href="<?=base_url($l['alias_url'].@$langs_menu[$l['id']])?>">
	<?php }	?>
	<?php }	?>
	<script>
		var referer				= '<?=@$_SERVER['HTTP_REFERER'];?>';
		var form_ajax_sending	= '<?=htmlspecialchars(@$translations['form_ajax_sending']);?>';
		var form_ajax_success	= '<?=htmlspecialchars(@$translations['form_ajax_success']);?>';
		var form_ajax_error		= '<?=htmlspecialchars(@$translations['form_ajax_error']);?>';
		var more				= '<?=htmlspecialchars(@$translations['more']);?>';
		var lang_id 			= '<?=@$GLOBALS['current_lang']['id'];?>';
		var alias_url 			= '<?=@$GLOBALS['current_lang']['alias_url'];?>';
		var form_sending 		= '<?=@$translations['sending'];?>';
	</script>
	
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Material+Icons+Outlined" rel="stylesheet">
	<link href="/assets/libs/materialize/css/materialize.min.css" rel="stylesheet" type="text/css">
	
	<link href="/assets/site/css/cabinet.css?v=<?=filectime('assets/site/css/cabinet.css');?>" rel="stylesheet" type="text/css">
	<link href="/assets/site/css/login.css?v=<?=filectime('assets/site/css/login.css');?>" rel="stylesheet" type="text/css">
	<link href="/custom/css/style.css?v=<?=@filectime('custom/css/style.css');?>" rel="stylesheet" type="text/css">
	
	<link rel="apple-touch-icon" sizes="57x57" href="/custom/images/favicons/apple-icon-57x57.png">
	<link rel="apple-touch-icon" sizes="60x60" href="/custom/images/favicons/apple-icon-60x60.png">
	<link rel="apple-touch-icon" sizes="72x72" href="/custom/images/favicons/apple-icon-72x72.png">
	<link rel="apple-touch-icon" sizes="76x76" href="/custom/images/favicons/apple-icon-76x76.png">
	<link rel="apple-touch-icon" sizes="114x114" href="/custom/images/favicons/apple-icon-114x114.png">
	<link rel="apple-touch-icon" sizes="120x120" href="/custom/images/favicons/apple-icon-120x120.png">
	<link rel="apple-touch-icon" sizes="144x144" href="/custom/images/favicons/apple-icon-144x144.png">
	<link rel="apple-touch-icon" sizes="152x152" href="/custom/images/favicons/apple-icon-152x152.png">
	<link rel="apple-touch-icon" sizes="180x180" href="/custom/images/favicons/apple-icon-180x180.png">
	<link rel="icon" type="image/png" sizes="192x192"  href="/custom/images/favicons/android-icon-192x192.png">
	<link rel="icon" type="image/png" sizes="32x32" href="/custom/images/favicons/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="96x96" href="/custom/images/favicons/favicon-96x96.png">
	<link rel="icon" type="image/png" sizes="16x16" href="/custom/images/favicons/favicon-16x16.png">
	<meta name="msapplication-TileColor" content="#ffffff">
	<meta name="msapplication-TileImage" content="/custom/images/favicons/ms-icon-144x144.png">
	<meta name="theme-color" content="#ffffff">
</head>
<body>