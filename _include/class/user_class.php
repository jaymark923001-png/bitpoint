<?php
class login_user {
	var $id;
	var $userid;
	var $password;
	var $error_msg;
	var $name;
	var $permission;
	var $provide;
	var $provname;
	
	function __construct()
	{
		$this->userid = "";
		$this->password = "";
		$this->id = -1;
	}
	
	function error($error_msg = "")
	{
		$temp = $this->error_msg;
		$this->error_msg = $error_msg;
		return $temp;
	}
	
	
	function login($username, $password)
	{
		if( trim($username) == "" ) return -2;
		if( $password == "" ) return -3;

		$error = 0;
		$login_user = '';
		$login_password = '';
		$path = 'setting.json';
		if (file_exists($path)) {
			$setting = json_decode(file_get_contents($path), true);
			if (isset($setting['login_user'])) {
				$login_user = $setting['login_user'];
			}
			if (isset($setting['login_password'])) {
				$login_password = $setting['login_password'];
			}
		}

		if(!($username == $login_user && $password == $login_password) )
			return 1;
		
		$_SESSION['ud']['userid'] = $username;
		$_SESSION['ud']['password'] = $password;
		
		return 0;
	}
	
	function logout()
	{
		$this->exit_session();
	}
	

	function is_user()
	{
		
		if( $this->userid != "" ) return true;
		else return false;
	}
	
/*	function getpermission()
	{
		return $this->permission;
		
	}
*/	
function init_session()
{
	$login_user = '';
	$login_password = '';
	$path = 'setting.json';

	if (file_exists($path)) {
		$setting = json_decode(file_get_contents($path), true);
		if (isset($setting['login_user'])) {
			$login_user = $setting['login_user'];
		}
		if (isset($setting['login_password'])) {
			$login_password = $setting['login_password'];
		}
	}

	if(!isset($_SESSION['ud']))
	{
		$_SESSION['ud']['userid'] 	= "guest";
		$_SESSION['ud']['password'] = "";
	}

	$userid = $_SESSION['ud']['userid'];
	$passwd = $_SESSION['ud']['password'];

	
	
	if( $userid == $login_user && $passwd == $login_password )
	{
		$this->userid = $userid;
		$this->password = $passwd;
	}
	else return;
}
	
	function exit_session()
	{
		
		unset($_SESSION['ud']);
		$this->userid = "";
		$this->password = "";
	}
}
?>