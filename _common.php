<?php
date_default_timezone_set('Asia/Tokyo');
// Find out if register globals is enabled and destroy them if so

//while (@ob_end_clean());  // destroy all ouput buffering
//ob_start();             // start our own.
mb_language('ja');
mb_internal_encoding("euc-jp");
$system_debug = true;
$register_globals = true;
if(function_exists('ini_get')) {
	$register_globals = ini_get('register_globals');
}

// setup error handling first of all.
$error_handler = new error_handler();
set_error_handler(array(&$error_handler, "handle_error"));

// Honest global beginning point for processing time
$eTimingStart = microtime();

define("SYSTEM_INIT", TRUE);

// setup some php options
ini_set('magic_quotes_runtime',     0);
ini_set('magic_quotes_sybase',      0);
ini_set('arg_separator.output',     '&amp;');
ini_set('session.use_only_cookies', 1);
ini_set('session.use_trans_sid',    0);


// private directorys
$TEMPLATE_DIRECTORY		= "_template/";
$INCLUDE_DIRECTORY		= "_include/";
$CLASS_DIRECTORY		= $INCLUDE_DIRECTORY."class/";
$MODULE_DIRECTORY		= "_module/";
$PAGE_DIRECTORY			= "_page/";
// public directorys
$IMAGES_DIRECTORY		= "images/";
$JS_DIRECTORY			= "js/";
$CSS_DIRECTORY			= "css/";

// Grab config, get directory paths

// clever stuff that figures out where the paths are on the fly.. no more need fo hard-coded e_HTTP :)
// echo realpath(dirname(__FILE__).'/'.$CLASS_DIRECTORY).'/system_class.php';
require_once(realpath(dirname(__FILE__).'/'.$CLASS_DIRECTORY).'/system_class.php');

$system_paths = compact('CSS_DIRECTORY', 'JS_DIRECTORY', 'IMAGES_DIRECTORY');

$system = new SYSTEM($system_paths, realpath(dirname(__FILE__)));

$inArray = array("'", ";", "/**/", "/UNION/", "/SELECT/", "AS ");
if (strpos($_SERVER['PHP_SELF'], "trackback") === false) {
	foreach($inArray as $res) {
		if(stristr($_SERVER['QUERY_STRING'], $res)) {
			die("Access denied.");
		}
	}
}

define("e_QUERY", $_SERVER['QUERY_STRING']);
$e_QUERY = e_QUERY;

define("e_TBQS", $_SERVER['QUERY_STRING']);
$_SERVER['QUERY_STRING'] = e_QUERY;


$system->set_base_path();
session_set_cookie_params(0);
session_start();

define("e_SELF", "http://".$_SERVER['HTTP_HOST'].($_SERVER['PHP_SELF'] ? $_SERVER['PHP_SELF'] : $_SERVER['SCRIPT_FILENAME']));

define("MAGIC_QUOTES_GPC", (ini_get('magic_quotes_gpc') ? TRUE : FALSE));

$layout = isset($layout) ? $layout : '_default';
define("HEADERF", e_TEMPLATE."header{$layout}.php");
define("FOOTERF", e_TEMPLATE."footer{$layout}.php");

if (!file_exists(HEADERF)) {
	message_handler("CRITICAL_ERROR", "Unable to find file: ".HEADERF, __LINE__ - 2, __FILE__);
}

if (!file_exists(FOOTERF)) {
	message_handler("CRITICAL_ERROR", "Unable to find file: ".FOOTERF, __LINE__ - 2, __FILE__);
}

define("OPEN_BASEDIR", (ini_get('open_basedir') ? TRUE : FALSE));
define("SAFE_MODE", (ini_get('safe_mode') ? TRUE : FALSE));
define("FILE_UPLOADS", (ini_get('file_uploads') ? TRUE : FALSE));

if(isset($_SERVER['HTTP_REFERER'])) {
	$tmp = explode("?", $_SERVER['HTTP_REFERER']);
	define("e_REFERER_SELF",($tmp[0] == e_SELF));
} else {
	define('e_REFERER_SELF', FALSE);
}

require_once(e_INCLUDE."constants.php");
require_once(e_CLASS."user_class.php");


$g_user = new login_user;

if( isset($_REQUEST["userlogin"]) )
{
	define("LOGINERROR", $g_user->login($_REQUEST["userid"], $_REQUEST["userpasswd"]));
}

$g_user->init_session();

if( preg_match("/logout/",$_SERVER['PHP_SELF']) )
{
	$g_user->exit_session();
	_goto(e_BASE."index.php");
	exit;
} else if( preg_match("/login/",$_SERVER['PHP_SELF'])){
		if($g_user->is_user()) {
			_goto(e_BASE."home.php");
			exit;
		} else {
			_goto(e_BASE."index.php");
			exit;
		}
} else {
	if(!preg_match("/index/",$_SERVER['PHP_SELF']))
		check_user();
}

// check_user();

function check_user($logout=true)
{
	global $g_user;
	
	if(!$g_user->is_user()) {
		if($logout) _goto(e_BASE."index.php");
		exit;
	}
}

function _goto($url)
{
	if(!headers_sent())
	{
		header("Location: {$url}");
	}
	else
	{
		echo "<script type=\"text/javascript\">document.location.href='{$url}';</script>\n";
	}
	exit;
}

function cookie($name, $value, $expire, $path = "/", $domain = "", $secure = 0) {
	setcookie($name, $value, $expire, $path, $domain, $secure);
}

//------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------//
function message_handler($mode, $message, $line = 0, $file = "") {
//	show_emessage($mode, $message, $line, $file);
}

// ---------------------------------------------------------------------------

if(!function_exists("print_a")) {
	function print_a($var, $return = false) {
		if(!$return){
			echo '<pre>'.print_r($var, true).'</pre>';
			return true;
		} else {
			return '<pre>'.print_r($var, true).'</pre>';
		}
	}
}


class error_handler {

	var $errors;
	var $debug = false;

	function __construct() {
		if ((isset($_SERVER['QUERY_STRING']) && strpos($_SERVER['QUERY_STRING'], 'debug=') !== FALSE) || isset($_COOKIE['system_debug_level'])) {
			$this->debug = true;
			error_reporting(E_ALL);
		} else {
			error_reporting(E_ERROR | E_PARSE);
		}
	}

	function handle_error($type, $message, $file, $line, $context) {
		switch($type) {
			case E_NOTICE:
			if ($this->debug == true) {
				$error['short'] = "Notice: {$message}, Line {$line} of {$file}<br />\n";
				$trace = debug_backtrace();
				$backtrace[0] = (isset($trace[1]) ? $trace[1] : "");
				$backtrace[1] = (isset($trace[2]) ? $trace[2] : "");
				$error['trace'] = $backtrace;
				$this->errors[] = $error;
			}
			break;
			case E_WARNING:
			if ($this->debug == true) {
				$error['short'] = "Warning: {$message}, Line {$line} of {$file}<br />\n";
				$trace = debug_backtrace();
				$backtrace[0] = (isset($trace[1]) ? $trace[1] : "");
				$backtrace[1] = (isset($trace[2]) ? $trace[2] : "");
				$error['trace'] = $backtrace;
				$this->errors[] = $error;
			}
			break;
			case E_USER_ERROR:
			if ($this->debug == true) {
				$error['short'] = "Internal Error Message: {$message}, Line {$line} of {$file}<br />\n";
				$trace = debug_backtrace();
				$backtrace[0] = (isset($trace[1]) ? $trace[1] : "");
				$backtrace[1] = (isset($trace[2]) ? $trace[2] : "");
				$error['trace'] = $backtrace;
				$this->errors[] = $error;
			}
			default:
			return true;
			break;
		}
	}

	function return_errors() {
		$index = 0; $colours[0] = "#C1C1C1"; $colours[1] = "#B6B6B6";
		$ret = "<table class='fborder'>\n";
		foreach ($this->errors as $key => $value) {
			$ret .= "\t<tr>\n\t\t<td class='forumheader3' >{$value['short']}</td><td><input class='button' type ='button' style='cursor: hand; cursor: pointer;' size='30' value='Back Trace' onclick=\"expandit('bt_{$key}')\" /></t>\n\t</tr>\n";
			$ret .= "\t<tr>\n<td style='display: none;' colspan='2' id='bt_{$key}'>".print_a($value['trace'], true)."</td></tr>\n";
			if($index == 0) { $index = 1; } else { $index = 0; }
		}
		$ret .= "</table>";
		return $ret;
	}

	function trigger_error($information, $level) {
		trigger_error($information);
	}
}

/**
 * Strips slashes from a string or an array
 *
 * @param mixed $value
 * @return mixed
 */
function array_stripslashes($data) {
	return is_array($data) ? array_map('array_stripslashes', $data) : stripslashes($data);
}

?>
