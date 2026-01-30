<?php require_once "_common.php";
$user_setting_path = '../setting.json';
$first_virtual_currency = [
  'name'=>'',
  'logo'=>'',
  'rate'=>''
];
$second_virtual_currency = [
  'name'=>'',
  'logo'=>'',
  'rate'=>''
];
$image_path_1 = '';
$image_path_2 = '';
$title = "Bit";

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
  if (isset($setting['title'])) {
    $title = $setting['title'];
  }
}
if (isset($first_virtual_currency['logo'])) {
  $image_path_1 = '../'.$first_virtual_currency['logo'];
}
if (isset($second_virtual_currency['logo'])) {
  $image_path_2 = '../'.$second_virtual_currency['logo'];
}
$logo_1 = '';
$logo_2 = '';
if (file_exists($image_path_1)) {
  $logo_1 = file_get_contents($image_path_1);
}
if (file_exists($image_path_2)) {
  $logo_2 = file_get_contents($image_path_2);
}

?>


<!doctype html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Jekyll v3.8.5">
		<link rel="icon" href="../images/favicon.ico">
    <title><?php echo $title; ?></title>

    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <!-- Custom styles for this template -->
    
  </head>
  <body>
    <nav class="navbar navbar-expand-md navbar-dark bg-dark fixed-top">
      <a class="navbar-brand" href="#">管理画面</a>
      <div class="collapse navbar-collapse pull-right align-right" id="navbarsExampleDefault">
        <a class="p-2 ml-2" href="setting.php" style="background: #00b9ff; color: white;">仮想通貨設定</a>
      </div>                                
      <div class="pull-right"><a href="logout.php" class="navbar-brand">ログアウト</a></div>
    </nav>
    <div id="app" style="margin-top: 60px;">
      <div class="container py-5">
        <div class="row">
          <div class="col-md-10 mx-auto">
            <form action="admin_save.php" method="post" enctype="multipart/form-data">
              <div class="form-group row">
                <div class="col-sm-6">
                    <div class="logo text-center" style="font-size: 20px; line-height: 30px; color:#00b9ff; margin-bottom: 2rem;">仮想通貨１</div>
                    <label for="inputFirstname">名前</label>
                    <input type="text" class="form-control" name="arr[name_1]" placeholder="名前" value=<?php echo $first_virtual_currency['name']; ?>>
                </div>
                <div class="col-sm-6">
                  <div class="logo text-center" style="font-size: 20px; line-height: 30px; color:#00b9ff; margin-bottom: 2rem;">仮想通貨2</div>
                    <label for="inputLastname">名前</label>
                    <input type="text" class="form-control" name="arr[name_2]" placeholder="名前" value=<?php echo $second_virtual_currency['name']; ?>>
                </div>
              </div>

              <div class="form-group row">
                <div class="col-sm-6">
                  <label for="inputContactNumber">グラフ初回値</label>
                  <input type="number" class="form-control" name="arr[rate_1]" placeholder="グラフ初回値" step="any" value=<?php echo $first_virtual_currency['rate']; ?>>
                </div>
                <div class="col-sm-6">
                  <label for="inputWebsite">グラフ初回値</label>
                  <input type="number" class="form-control" name="arr[rate_2]" placeholder="グラフ初回値" step="any" value=<?php echo $second_virtual_currency['rate']; ?>>
                </div>
              </div>

              <div class="form-group row">
                <div class="col-sm-6">
                  <label for="inputContactNumber">グラフ初回値設定日時</label>
                  <input type="datetime-local" class="form-control" name="arr[init_time_1]" placeholder="グラフ初回値設定日時" value=<?php echo $first_virtual_currency['init_time']; ?>>
                </div>
                <div class="col-sm-6">
                  <label for="inputWebsite">グラフ初回値設定日時</label>
                  <input type="datetime-local" class="form-control" name="arr[init_time_2]" placeholder="グラフ初回値設定日時" value=<?php echo $second_virtual_currency['init_time']; ?>>
                </div>
              </div>

              <div class="form-group row">
                <div class="col-sm-6">
                  <label for="inputContactNumber">変化目標日時</label>
                  <input type="datetime-local" class="form-control" name="arr[target_time_1]" placeholder="変化目標日時" value=<?php echo $first_virtual_currency['target_time']; ?>>
                </div>
                <div class="col-sm-6">
                  <label for="inputWebsite">変化目標日時</label>
                  <input type="datetime-local" class="form-control" name="arr[target_time_2]" placeholder="変化目標日時" value=<?php echo $second_virtual_currency['target_time']; ?>>
                </div>
              </div>

              <div class="form-group row">
                <div class="col-sm-6">
                  <label for="inputContactNumber">変動＋－</label>
                  <div class="d-flex">
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="arr[change_flag_1]" id="change_flag_1_1" value="+" <?php if ($first_virtual_currency['change_flag'] == "+") echo "checked"; ?>>
                      <label class="form-check-label" for="change_flag_1_1">
                      ＋
                      </label>
                    </div>
                    <div class="form-check ml-5">
                      <input class="form-check-input" type="radio" name="arr[change_flag_1]" id="change_flag_1_2" value="-" <?php if ($first_virtual_currency['change_flag'] == "-") echo "checked"; ?>>
                      <label class="form-check-label" for="change_flag_1_2">
                      －
                      </label>
                    </div>
                  </div>
                </div>
                <div class="col-sm-6">
                  <label for="inputWebsite">変動＋－</label>
                  <div class="d-flex">
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="arr[change_flag_2]" id="change_flag_2_1" value="+" <?php if ($second_virtual_currency['change_flag'] == "+") echo "checked"; ?>>
                      <label class="form-check-label" for="change_flag_2_1">
                      ＋
                      </label>
                    </div>
                    <div class="form-check ml-5">
                      <input class="form-check-input" type="radio" name="arr[change_flag_2]" id="change_flag_2_2" value="-" <?php if ($second_virtual_currency['change_flag'] == "-") echo "checked"; ?>>
                      <label class="form-check-label" for="change_flag_2_2">
                      －
                      </label>
                    </div>
                  </div>
                </div>
              </div>

              <div class="form-group row">
                <div class="col-sm-6">
                  <label for="inputContactNumber">変動％</label>
                  <input type="number" class="form-control" name="arr[change_percent_1]" placeholder="変動％" step="any" value=<?php echo $first_virtual_currency['change_percent']; ?>>
                </div>
                <div class="col-sm-6">
                  <label for="inputWebsite">変動％</label>
                  <input type="number" class="form-control" name="arr[change_percent_2]" placeholder="変動％" step="any" value=<?php echo $second_virtual_currency['change_percent']; ?>>
                </div>
              </div>

              <div class="form-group row">
                <div class="col-sm-6">
                  <label for="inputAddressLine1">アイコン画像(svgファイル)</label>
                  <input type="file" class="form-control" name="icon_1" accept="image/svg+xml" placeholder="アイコン画像">
                  <div class="mt-5 text-center">
                    <img src="<?php echo "../images/ico_virtual_first.svg?".strtotime(date('YmdHis'))?>" alt="" style="width: 200px;">
                  </div>
                </div>
                <div class="col-sm-6">
                  <label for="inputAddressLine2">アイコン画像(svgファイル)</label>
                  <input type="file" class="form-control" name="icon_2" accept="image/svg+xml" placeholder="アイコン画像">
                  <div class="mt-5 text-center">
                  <img src="<?php echo "../images/ico_virtual_second.svg?".strtotime(date('YmdHis'))?>" alt="" style="width: 200px;">
                  </div>
                </div>
              </div>

              <div class="form-group row">
                <div class="col-sm-7">
                  <input type="hidden" name="virtual_currency_save">
                  <button type="submit" class="btn btn-primary px-4 float-right">Save</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script>window.jQuery || document.write('<script src="https://getbootstrap.com/docs/4.3/assets/js/vendor/jquery-slim.min.js"><\/script>')</script>
  </body>
</html>


