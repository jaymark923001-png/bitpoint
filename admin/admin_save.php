<?php
error_reporting(E_ALL & ~E_WARNING &  ~E_NOTICE);
include("_common.php");
$user_image_path = "../images/";
if(isset($_REQUEST["virtual_currency_save"]) && isset($_REQUEST['arr'])) {
  $input_values = $_REQUEST['arr'];


  $user_setting_path = '../setting.json';

  $uploaddir = '../images/';
  if (isset($_FILES['icon_1'])) {
    $uploadfile_1 = $uploaddir . "ico_virtual_first.svg";
    if($_FILES['icon_1']["type"] == "image/svg+xml") {
      @move_uploaded_file($_FILES['icon_1']['tmp_name'], $uploadfile_1);
    }
  }
  if (isset($_FILES['icon_2'])) {
    $uploadfile_2 = $uploaddir . "ico_virtual_second.svg";
    if($_FILES['icon_2']["type"] == "image/svg+xml") {
      @move_uploaded_file($_FILES['icon_2']['tmp_name'], $uploadfile_2);
    }
  }


  if (file_exists($user_setting_path)) {
    $setting = json_decode(file_get_contents($user_setting_path), true);
    $first_virtual_currency = [];
    $second_virtual_currency = [];
    if (isset($setting['first_virtual_currency'])) {
      $first_virtual_currency = $setting['first_virtual_currency'];
    }
    if (isset($setting['second_virtual_currency'])) {
      $second_virtual_currency = $setting['second_virtual_currency'];
    }
    if (isset($input_values['name_1'])) {
      $first_virtual_currency['name'] = $input_values['name_1'];
    }
    if (isset($input_values['name_2'])) {
      $second_virtual_currency['name'] = $input_values['name_2'];
    }

    if (isset($input_values['rate_1'])) {
      $first_virtual_currency['rate'] = $input_values['rate_1'];
    }
    if (isset($input_values['rate_2'])) {
      $second_virtual_currency['rate'] = $input_values['rate_2'];
    }

    if (isset($input_values['init_time_1'])) {
      $first_virtual_currency['init_time'] = $input_values['init_time_1'];
    }
    if (isset($input_values['init_time_2'])) {
      $second_virtual_currency['init_time'] = $input_values['init_time_2'];
    }

    if (isset($input_values['target_time_1'])) {
      $first_virtual_currency['target_time'] = $input_values['target_time_1'];
    }
    if (isset($input_values['target_time_2'])) {
      $second_virtual_currency['target_time'] = $input_values['target_time_2'];
    }

    if (isset($input_values['change_flag_1'])) {
      $first_virtual_currency['change_flag'] = $input_values['change_flag_1'];
    }
    if (isset($input_values['change_flag_2'])) {
      $second_virtual_currency['change_flag'] = $input_values['change_flag_2'];
    }

    if (isset($input_values['change_percent_1'])) {
      $first_virtual_currency['change_percent'] = $input_values['change_percent_1'];
    }
    if (isset($input_values['change_percent_2'])) {
      $second_virtual_currency['change_percent'] = $input_values['change_percent_2'];
    }

    $setting['first_virtual_currency'] = $first_virtual_currency;
    $setting['second_virtual_currency'] = $second_virtual_currency;
    file_put_contents($user_setting_path, json_encode($setting, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));
    chmod($user_setting_path, 0777);
    require_once("../virual_data_create.php");
    header("Location: setting.php");
    exit;
  }

}
?>