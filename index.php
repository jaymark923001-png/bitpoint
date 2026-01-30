<?php 
  require_once("_common.php");
	$title = "Bit";
	$path = 'setting.json';
	if (file_exists($path)) {
		$setting = json_decode(file_get_contents($path), true);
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
		<link rel="icon" href="images/favicon.ico">
		<title><?php echo $title; ?></title>
		<link rel="stylesheet" type="text/css" href="css/chunk-2ae5c7dd.fd484592.css">
		<link rel="stylesheet" type="text/css" href="css/chunk-787c5837.c79d3d61.css">
	</head>
	<body>
		<noscript><strong>We're sorry but bpx-login doesn't work properly without JavaScript enabled. Please enable it to continue.</strong></noscript>
		<div data-v-e77f84e0="" id="app">
			<div data-v-e77f84e0="" class="container pc">
			<div data-v-e77f84e0="" class="logo">
				<a data-v-e77f84e0="">
					<h1 style="color: dodgerblue;"><?php echo $title; ?></h1>
				</a>
		</div>
		<div data-v-27dfc5bb="" data-v-e77f84e0="" class="login"><div data-v-c5238aa6="" data-v-27dfc5bb="" class="container form login-form">
			<form data-v-c5238aa6="" method="POST" action="login.php" novalidate="novalidate" class="input-area">
				<div data-v-3584b1f4="" data-v-c5238aa6="">
					<input data-v-3584b1f4="" maxlength="200" pattern="" placeholder="ログインID" type="text" class="has-icon" name="userid">
						<i data-v-6adfbcd6="" data-v-3584b1f4="" class="pre-icon mdi-email"></i><!---->
				</div>
				<div data-v-3584b1f4="" data-v-c5238aa6="" class="mt27">
					<input data-v-3584b1f4="" maxlength="16" pattern="" placeholder="パスワード" type="password" class="has-icon has-delete-icon" name="userpasswd">
					<i data-v-6adfbcd6="" data-v-3584b1f4="" class="pre-icon mdi-lock"></i>
					<button data-v-3584b1f4="" type="button" tabindex="-1" class="close-icon">
						<i data-v-6adfbcd6="" data-v-3584b1f4="" class="mdi-close-circle"></i>
					</button>
				</div>
				<button data-v-f2340968="" data-v-c5238aa6="" class="mt30 square-button" type="submit">ログイン</button>
				<input type="hidden" id="userlogin" name="userlogin"/>
			</form>
	</div>
</div>
</div><!----><!----><!----><!----></div></div></div>
		
</body>
</html>
