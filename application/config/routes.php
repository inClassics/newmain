<?php defined('BASEPATH') or exit('No direct script access allowed');

require('site.php');

$route['default_controller']	= 'main';
$route['404_override']			= 'errors/error_404';
$route['feed.xml']				= 'feed';
if (@$GLOBALS['admin_root']) {
	$route[@$GLOBALS['admin_root']]	= @$GLOBALS['admin_root'] . '/admin';
}

require_once(BASEPATH . 'database/DB.php');
$db = &DB();

$uri_array		= parse_url(@$_SERVER['REQUEST_URI']);
$uri_path		= explode('/', preg_replace('/\/$/', '', preg_replace('/^\//', '', $uri_array['path'])));
$uri_segment_1	= @$uri_path[0];

if (!empty($uri_segment_1) and !empty($uri_segment_1)) {
	$redirects = $db->query("SELECT * FROM redirects as r WHERE r.from = '" . $db->escape_str(urldecode(@$uri_array['path'])) . "' AND r.status = 1 AND r.from != r.to ORDER BY r.id DESC")->result_array();
	if (count($redirects) > 0) {
		$base_url = 'http' . ((isset($_SERVER['HTTPS']) and @$_SERVER['HTTPS'] == 'on') ? 's' : '') . '://' . $_SERVER['HTTP_HOST'] . '/';
		header('HTTP/1.1 301 Moved Permanently');
		header('Location: ' . $base_url . @$redirects[0]['to']);
		exit();
	}
}

$uri_langs 				= '';
$GLOBALS['langs'] 		= array();
$GLOBALS['current_lang'] = false;
$GLOBALS['default_lang'] = false;

if (@$GLOBALS['multi_langs']) {
	$time_langs 		= $db->query("SELECT * FROM langs WHERE status = 1 ORDER BY sort_order ASC")->result_array();
	$GLOBALS['langs'] 	= array();
	$alias_lang			= false;
	if (count($time_langs) > 0 and is_array($time_langs)) {
		$GLOBALS['default_lang'] = @$time_langs[0];
		foreach ($time_langs as $tl_i => $tl) {
			$tl['alias_url'] 		= @$tl['alias'] . '/';
			$tl['alias_url_home'] 	= @$tl['alias'];
			if ($tl_i == 0) {
				$tl['alias_url_home'] = '';
				$tl['alias_url'] = '';
			}
			$GLOBALS['langs'][$tl['id']] 	= $tl;
			if (!$alias_lang and $uri_segment_1 == $tl['alias']) {
				$alias_lang 				= $tl;
				$GLOBALS['current_lang'] 	= $tl;
			}
		}
		if (!$GLOBALS['current_lang'] and isset($GLOBALS['langs'][intval(@$_POST['lang_id'])])) {
			$GLOBALS['current_lang'] = $GLOBALS['langs'][@$_POST['lang_id']];
		}
		if (!$GLOBALS['current_lang']) {
			$GLOBALS['current_lang'] = $GLOBALS['default_lang'];
		}
		if ($GLOBALS['default_lang']['id'] != $GLOBALS['current_lang']['id']) {
			$uri_langs = $GLOBALS['current_lang']['alias'] . '/';
		}
	}
}

$route[preg_replace('/\/$/', '', @$uri_langs)] = $route['default_controller'];

$routes = $db->query("
	SELECT mi.*," . (($GLOBALS['current_lang']) ? " mit.*," : "") . " c.alias as controller FROM menus_items as mi
	" . (($GLOBALS['current_lang']) ? " INNER JOIN menus_items_texts as mit ON mit.id=mi.id AND mit.langs_id = '" . @$GLOBALS['current_lang']['id'] . "'" : "") . "
	INNER JOIN controllers c ON mi.controllers_id = c.id
	WHERE mi.status = 1 AND mi.controllers_id > 1 AND mi" . (($GLOBALS['current_lang']) ? "t" : "") . ".alias != '/'
")->result_array();

$query_controllers 	= $db->query("SELECT m.id as id, m.alias as alias FROM controllers m WHERE id > 1 AND status = 1");
$controllers_temp 	= $query_controllers->result_array();
$controllers 		= array();

foreach ($controllers_temp as $c) {
	$controllers[$c['alias']] = $c;
}

if (count($routes) > 0) {
	foreach ($routes as $point) {
		if (in_array($point['controller'], array('news', 'events', 'medias', 'galleries', 'albums', 'singles', 'compositions_page'))) {
			$route[$uri_langs . $point['alias']]				= 'main/' . $point['controller'] . '/' . $point['id'];
			$route[$uri_langs . $point['alias'] . '/(:any)']	= 'main/' . $point['controller'] . '_item/' . $point['id'] . '/$1';
		} else if ($point['controller'] == 'person') {
			$route[$uri_langs . $point['alias'] . '/(:any)']	= 'main/' . $point['controller'] . '/' . $point['id'] . '/$1';
		} else {
			$route[$uri_langs . $point['alias']] = 'main/' . $point['controller'] . '/' . $point['id'];
			if (isset($controllers[$point['alias']])) {
				unset($controllers[$point['alias']]);
			}
		}
	}
}

if (@$_GET['routes'] == 1) {
	echo '<pre>';
	print_r($route);
	echo '</pre>';
	exit();
}
