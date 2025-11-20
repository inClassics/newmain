<?php defined('BASEPATH') or exit('No direct script access allowed');

$autoload['packages']     = array();
$autoload['libraries']     = array('session', 'database', 'templates', 'info', 'form_validation');
$autoload['helper']     = array('url', 'text', 'autoload', 'cookie', 'inc');
$autoload['config']     = array();
$autoload['language']     = array();
$autoload['model']         = array('autoload_model', 'auth_model', 'admin_auth_model', 'site_model');
