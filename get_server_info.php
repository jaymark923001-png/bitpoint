<?php 
  require_once("_common.php");

$mode = isset($_GET['mode']) ? $_GET['mode'] : "";
if($mode == "") {
  return "";
}

if($mode == "setting") {
  $path = 'setting.json';
  if (file_exists($path)) {
    $setting = json_decode(file_get_contents($path), true);
    $first_virtual_currency = null;
    $second_virtual_currency = null;
    if (isset($setting['first_virtual_currency'])) {
      $first_virtual_currency = $setting['first_virtual_currency'];
    }
    if (isset($setting['second_virtual_currency'])) {
      $second_virtual_currency = $setting['second_virtual_currency'];
    }
    $ret_data = [
      'first_virtual_currency'=>$first_virtual_currency,
      'second_virtual_currency'=>$second_virtual_currency,
    ];
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($ret_data);
  }

}
?>