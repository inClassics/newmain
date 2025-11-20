<?php
if (!function_exists('image_exist')) {
	function image_exist($image = false, $path = false)
	{
		if (!empty($image) and file_exists($_SERVER['DOCUMENT_ROOT'] . ((preg_match_all('/^\//', $path, $q_r)) ? '' : '/') . htmlspecialchars($path . $image))) {
			return true;
		} else {
			return false;
		}
	}
}
if (!function_exists('correct_array')) {
	function correct_array($array = false)
	{
		if (is_array($array) and count($array) > 0) {
			return true;
		} else {
			return false;
		}
	}
}

if (!function_exists('text_simple')) {
	function text_simple($text = '', $strip_tags = false)
	{
		//	$text = str_replace("\n", "<br>", $text);
		$text = nl2br($text);
		if ($strip_tags) {
			$text = strip_tags($text, 'a, br');
		}
		$text = preg_replace('(http(s|)://[\w+?\.\w+]+[a-zA-Z0-9\~\!\@\#\$\%\^\&amp;\*\(\)_\-\=\+\\\/\?\:\;\'\.\/]+[\.]*[a-zA-Z0-9\/]+)', "<a href='$0' target='_blank'>$0</a>", $text);
		return $text;
	}
}

function generate_password($max = 7)
{
	$chars = "qazxswedcvfrtgbnhyujmkiolp1234567890QAZXSWEDCVFRTGBNHYUJMKIOLP";
	$size = StrLen($chars) - 1;
	$password = null;
	while ($max--)
		$password .= $chars[rand(0, $size)];
	return $password;
}
