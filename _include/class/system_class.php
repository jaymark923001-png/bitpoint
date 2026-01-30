<?php

if (!defined('SYSTEM_INIT')) { exit; }

/**
 * Core system class
 *
 */
class SYSTEM{

	var $server_path;
	var $system_dirs;
	var $http_path;
	var $https_path;
	var $base_path;
	var $file_path;
	var $relative_base_path;
	var $_ip_cache;
	var $_host_name_cache;

	/**
	 * system class constructor
	 *
	 * @param array $system_paths
	 * @param string $system_root_path
	 * @return system
	 */
	function __construct($system_paths, $system_root_path){
		$this->system_dirs = $system_paths;
		$this->set_paths();
		$this->file_path = $this->fix_windows_paths($system_root_path)."/";
	}

	function set_base_path()
	{
		$ssl = isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] == "on";
		$this->base_path = ($ssl ?  $this->https_path : $this->http_path);
	}

	function set_paths(){
		global $JS_DIRECTORY, $CSS_DIRECTORY, $TEMPLATE_DIRECTORY, $IMAGES_DIRECTORY, $INCLUDE_DIRECTORY, $CLASS_DIRECTORY, $MODULE_DIRECTORY, $PAGE_DIRECTORY;
		$path = ""; $i = 0;
		while (!file_exists("{$path}_common.php")) {
			$path .= "../";
			$i++;
			if($i>100) exit;
		}
		$fpath = $_SERVER['SCRIPT_FILENAME'];
		
		$fpath = substr($fpath,strlen($_SERVER['DOCUMENT_ROOT']));
//		if($_SERVER['PHP_SELF'] == "") { $_SERVER['PHP_SELF'] = $_SERVER['SCRIPT_NAME']; }
		

//		$http_path = dirname($_SERVER['PHP_SELF']);
		$http_path = dirname($fpath);
		$http_path = explode("/", $http_path);
		$http_path = array_reverse($http_path);
		$j = 0;
		while ($j < $i) {
			unset($http_path[$j]);
			$j++;
		}
		$http_path = array_reverse($http_path);
		$this->server_path = implode("/", $http_path)."/";
		$this->server_path = $this->fix_windows_paths($this->server_path);

		if ($this->server_path == "//") {
			$this->server_path = "/";
		}
		$this->relative_base_path = $path;
		$this->http_path = "http://{$_SERVER['HTTP_HOST']}{$this->server_path}";
		$this->https_path = "https://{$_SERVER['HTTP_HOST']}{$this->server_path}";
		$this->file_path = $path;

		define("e_HTTP", $this->server_path);
		define("e_BASE", $this->relative_base_path);
		define("e_JS", e_BASE.$JS_DIRECTORY);
		define("e_JSX", e_JS."x/");
		define("e_CSS", e_BASE.$CSS_DIRECTORY);
		define("e_IMAGE", e_BASE.$IMAGES_DIRECTORY);
		define("e_TEMPLATE", e_BASE.$TEMPLATE_DIRECTORY);
		define("e_INCLUDE", e_BASE.$INCLUDE_DIRECTORY);
		define("e_CLASS", e_BASE.$CLASS_DIRECTORY);
		define("e_MODULE", e_BASE.$MODULE_DIRECTORY);
		define("e_MODULEX", e_MODULE."x/");
		define("e_PAGE", e_BASE.$PAGE_DIRECTORY);

		define("e_DOCROOT", $_SERVER['DOCUMENT_ROOT']."/");

	}

	function fix_windows_paths($path) {
		$fixed_path = str_replace(array('\\\\', '\\'), array('/', '/'), $path);
		$fixed_path = (substr($fixed_path, 1, 2) == ":/" ? substr($fixed_path, 2) : $fixed_path);
		return $fixed_path;
	}

}
?>