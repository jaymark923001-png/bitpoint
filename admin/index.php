<?php 
  require_once("_common.php");
	$user_setting_path = '../setting.json';
	$title = "Bit";
	
	if (file_exists($user_setting_path)) {
		$setting = json_decode(file_get_contents($user_setting_path), true);
		if (isset($setting['title'])) {
			$title = $setting['title'];
		}
	}
?>

<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width,initial-scale=1">
		<link rel="icon" href="../images/favicon.ico">
		<title><?php echo $title; ?></title>
    <link href="css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

	</head>
	<body>
	<div id="app" style="margin-top: 10%;">
      <div class="container col-4">
			<form data-v-c5238aa6="" method="POST" action="login.php" novalidate="novalidate" class="input-area border p-5">
				<div class="logo text-center mb-4" style="font-size: 40px; line-height: 30px; color:#00b9ff;">管理画面</div>
				<div class="form-outline mb-4">
					<input type="text" id="admin-login-id" class="form-control"  name="userid" placeholder="ログインID"/>
				</div>

				<div class="form-outline mb-5">
					<input type="password" id="admin-login-password" class="form-control" placeholder="パスワード"  name="userpasswd"/>
				</div>
				<button type="submit" style="width: 200px; margin: auto;" class="btn btn-primary btn-block mb-4 mt-3">ログイン</button>
				<input type="hidden" id="admin_userlogin" name="admin_userlogin"/>
			</form>
		</div>
	</div>
	</body>
</html>