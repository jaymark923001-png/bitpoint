<?php
require_once("_include/constants.php");
$first_virtual_currency = null;
$second_virtual_currency = null;
$path = 'setting.json';
$title = "Bit";
if (file_exists($path)) {
  $setting = json_decode(file_get_contents($path), true);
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
?>

<!DOCTYPE html>
<html lang="ja" class="">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title><?php echo $title; ?></title>
    <meta data-n-head="1" name="format-detection" content="telephone=no">
    <link data-n-head="1" rel="icon" type="image/x-icon" href="images/favicon.ico">
  
    <style type="text/css">@import url(https://fonts.googleapis.com/css?family=Noto+Sans+JP);</style>
    <style type="text/css">@import url(https://fonts.googleapis.com/css?family=Open+Sans&display=swap);</style>

    <style type="text/css">@-webkit-keyframes spinAround-data-v-317654b8{0%{transform:rotate(0deg)}to{transform:rotate(359deg)}}@keyframes spinAround-data-v-317654b8{0%{transform:rotate(0deg)}to{transform:rotate(359deg)}}.side-menu--item[data-v-317654b8]{display:flex;align-items:center;padding:16px;font-size:14px;color:#0a0a0a;text-decoration:none;cursor:pointer;border-top:1px solid #e9e8e8}.side-menu--item .icon[data-v-317654b8]{width:48px;padding-right:16px;color:#c2c2c2}.side-menu--item .icon[data-v-317654b8] i:before{transition:all .1s ease-out}.side-menu--item .icon.has-children[data-v-317654b8]{width:auto;padding-right:0;margin-left:auto}.side-menu--item.active[data-v-317654b8]{font-weight:700;color:#46c2ff;background-color:#f4f4f4}.side-menu--item.active .icon[data-v-317654b8]{color:#46c2ff}.side-menu--item[data-v-317654b8]:hover{color:#46c2ff;background-color:#f4f4f4}@media screen and (min-width:1280px){.side-menu--item[data-v-317654b8]:hover{font-weight:700}}.side-menu--item:hover .icon[data-v-317654b8]{color:#46c2ff}.side-menu--badge[data-v-317654b8]{position:relative;display:block;width:24px;padding:5px;margin-left:auto;line-height:1;text-align:center}.side-menu--indent-depth1[data-v-317654b8]{padding-left:24px}.side-menu--indent-depth2[data-v-317654b8]{padding-left:48px}.side-menu--indent-depth3[data-v-317654b8]{padding-left:72px}.side-menu--indent-depth4[data-v-317654b8]{padding-left:96px}.side-menu--indent-depth5[data-v-317654b8]{padding-left:120px}</style>
    <style type="text/css">@-webkit-keyframes spinAround-data-v-65f596f6{0%{transform:rotate(0deg)}to{transform:rotate(359deg)}}@keyframes spinAround-data-v-65f596f6{0%{transform:rotate(0deg)}to{transform:rotate(359deg)}}.app-menu[data-v-65f596f6]{width:284px;border:1px solid #e9e8e8}@media screen and (max-width:768px){.app-menu[data-v-65f596f6]{display:none;}}.app-menu--logout[data-v-65f596f6]{display:none}@media screen and (max-width:767px){.app-menu--logout[data-v-65f596f6]{position:relative;display:inline-block;width:100%;padding:20px;text-align:center;cursor:default;border-top:1px solid #e9e8e8}.app-menu--logout[data-v-65f596f6]:hover{background-color:#fff}}</style>
    <style type="text/css">@-webkit-keyframes spinAround-data-v-c41dd0ee{0%{transform:rotate(0deg)}to{transform:rotate(359deg)}}@keyframes spinAround-data-v-c41dd0ee{0%{transform:rotate(0deg)}to{transform:rotate(359deg)}}.app-header[data-v-c41dd0ee]{position:relative;display:flex;align-items:center;justify-content:space-between;height:70px;padding:0 30px;background-color:#fff;border:1px solid #e9e8e8}@media screen and (max-width:767px){.app-header[data-v-c41dd0ee]{justify-content:center}}.app-header .header-left[data-v-c41dd0ee]{display:flex;flex-direction:row}.app-header .header-left>.agent-id[data-v-c41dd0ee]{margin-left:10px;color:red}.app-header .header-right[data-v-c41dd0ee]{display:flex;align-items:center;margin:10px 0}.header__contact[data-v-c41dd0ee]{display:flex;align-items:center;height:55px;padding:5px 18px;text-align:center;border-left:1px solid #e9e8e8}.header__contact span[data-v-c41dd0ee]{font-size:14px;color:#666;vertical-align:middle}.header__buttons[data-v-c41dd0ee]{display:flex;padding:5px;border-left:1px solid #e9e8e8}.header__buttons .button--signup[data-v-c41dd0ee]{margin:0 10px}.header__buttons[data-v-c41dd0ee] span{font-size:14px}.header__account[data-v-c41dd0ee]{display:flex;align-items:center;height:55px;padding:5px 10px 5px 18px;cursor:pointer;border-left:1px solid #e9e8e8}.header__account .image--account[data-v-c41dd0ee]{height:36px}.header__account .icon--chevron-down[data-v-c41dd0ee]{margin-top:0;margin-left:0}.header__account .header__dropdown[data-v-c41dd0ee]{position:absolute;top:calc(100% - 6px);right:15px;z-index:10;display:none;flex-direction:column;align-items:center;justify-content:space-between;width:194px;font-size:14px;cursor:auto;background-color:#fff;box-shadow:0 2px 5px rgba(0,0,0,.26)}.header__account .header__dropdown[data-v-c41dd0ee]:hover{display:flex}.header__account .header__dropdown>*[data-v-c41dd0ee]{margin-top:14px}.header__account .header__dropdown .user-id[data-v-c41dd0ee]{width:140px;padding:2px 0;font-size:14px;color:#fff;text-align:center;background-color:#46c2ff;border-radius:10px}.header__account .header__dropdown .user-name[data-v-c41dd0ee]{width:85%;text-align:center}.header__account .header__dropdown .logout[data-v-c41dd0ee]{display:flex;align-items:center;justify-content:center;width:100%;height:44px;font-size:14px;cursor:pointer;background-color:#f7f7f7;border:none;border-top:1px solid #e9e8e8}.header__account .header__dropdown .exchange[data-v-c41dd0ee]{display:flex;align-items:center;width:85%;padding:0}.header__account .header__dropdown .exchange .proLogo[data-v-c41dd0ee]{width:100px}.header__account .header__dropdown .exchange>button[data-v-c41dd0ee]{width:100%;height:40px;cursor:pointer;background-color:#f7f7f7;border:1px solid #d8d8d8;border-radius:5px}.header__account .header__dropdown .exchange>button[data-v-c41dd0ee]:before{position:absolute;right:26px;font:20px "webfont";color:#b1b1b1;content:""}.header__account:hover .header__dropdown[data-v-c41dd0ee]{display:flex}.header__login[data-v-c41dd0ee]{display:flex;flex-direction:column;margin-left:10px;font-size:12px;color:#666}.icon--power[data-v-c41dd0ee] i:before{letter-spacing:10px;vertical-align:middle}</style>
    <style type="text/css">@-webkit-keyframes spinAround-data-v-e547302a{0%{transform:rotate(0deg)}to{transform:rotate(359deg)}}@keyframes spinAround-data-v-e547302a{0%{transform:rotate(0deg)}to{transform:rotate(359deg)}}.wrapper[data-v-e547302a]{max-width:100vw;min-height:100vh;background-color:#f8f9fb}.wrapper .main[data-v-e547302a]{display:flex}@media screen and (max-width:767px){.wrapper .main[data-v-e547302a]{flex-direction:column}}.wrapper .main .right[data-v-e547302a]{display:flex;flex-grow:1}@media screen and (max-width:767px){.wrapper .main .right[data-v-e547302a]{margin-top:-35px}}@media screen and (max-width:767px){.wrapper .main .right__no-total-assets[data-v-e547302a]{margin-top:0}}.wrapper .main .contents[data-v-e547302a]{flex-grow:1;width:1px;padding:0px;margin:0 auto;background-color:#f8f9fb}@media screen and (max-width:767px){.wrapper .main .contents[data-v-e547302a]{position:relative;z-index:1;padding:0 10px 40px;background-color:inherit;border-radius:6px}}@media screen and (max-width:767px){.wrapper .main .contents[data-v-e547302a]{padding:0 10px 40px;margin:0}}.wrapper .main .contents__no-total-assets[data-v-e547302a]{top:0}.wrapper .main .contents__as-common-page[data-v-e547302a]{background-color:#fff;border-radius:0}@media screen and (max-width:767px){.wrapper .main .contents__as-common-page[data-v-e547302a]{padding-top:10px}}.wrapper__as-common-page[data-v-e547302a]{background-color:#fff}</style>
    <style type="text/css">@-webkit-keyframes spinAround-data-v-516aa2fd{0%{transform:rotate(0deg)}to{transform:rotate(359deg)}}@keyframes spinAround-data-v-516aa2fd{0%{transform:rotate(0deg)}to{transform:rotate(359deg)}}.hamburger[data-v-516aa2fd]{position:absolute;top:0;left:0;width:0}.hamburger__inner[data-v-516aa2fd]{position:relative;position:fixed;left:-105%;z-index:10000;width:100vw;height:100vh;padding-bottom:80px;overflow-y:auto;background-color:#fff;transition:all .5s cubic-bezier(.075,.82,.165,1);overscroll-behavior-y:none}.hamburger__inner.isActive[data-v-516aa2fd]{left:0}.hamburger .close-trigger[data-v-516aa2fd],.hamburger .open-trigger[data-v-516aa2fd]{position:absolute;top:20px;left:15px;cursor:pointer}.hamburger .header[data-v-516aa2fd]{position:fixed;top:0;z-index:100000;display:flex;align-items:center;justify-content:center;width:100vw;height:70px;background-color:#46c2ff}.hamburger .header .logo[data-v-516aa2fd]{width:155px}.hamburger .user-data[data-v-516aa2fd]{padding:25px;margin-top:70px;color:#fff;background-color:#46c2ff}.hamburger .user-data .user-id[data-v-516aa2fd]{font-size:10px}.hamburger .user-data .user-name[data-v-516aa2fd]{font-size:16px}.hamburger .user-data .user-name .honorific[data-v-516aa2fd]{font-size:13px}.hamburger .user-data .user-recentLogin[data-v-516aa2fd]{margin-top:4px;font-size:12px}.hamburger .buttons-login[data-v-516aa2fd]{margin-top:70px;background-color:#46c2ff}.hamburger .menu[data-v-516aa2fd]{background-color:#fff}</style>

    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/home.css">

    <meta data-n-head="1" name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, user-scalable=no">
  </head>

  <body>
    <div id="__nuxt">
      <div id="__layout">
        <div data-v-e547302a="" class="wrapper">
          <header data-v-c41dd0ee="" data-v-e547302a="" class="app-header"> 
            <div data-v-c41dd0ee="" class="header-left">
              <h1 style="color: dodgerblue; font-size: 30px;"><?php echo $title; ?></h1>
            </div>
            <div data-v-c41dd0ee="">
              <div data-v-c41dd0ee="" class="header-right">
                <div data-v-c41dd0ee="" class="header__contact">
                  <a data-v-c41dd0ee="" onClick="showModal()" rel="noopener noreferrer"><span data-v-c41dd0ee="" class="icon has-text-icon"><i class="mdi mdi-email-outline mdi-24px"></i></span> <span data-v-c41dd0ee="">FAQ／お問い合わせ</span></a>
                </div> 
                <div data-v-c41dd0ee="" class="header__account">
                  <img data-v-c41dd0ee="" src="data:image/svg+xml;base64,PHN2ZyBoZWlnaHQ9IjUxMiIgdmlld0JveD0iMCAwIDUxMiA1MTIiIHdpZHRoPSI1MTIiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGcgdHJhbnNmb3JtPSJ0cmFuc2xhdGUoLTQ0NSAtMzY4LjQpIj48cGF0aCBkPSJtMjU0IDJjMTQxLjM4NSAwIDI1NiAxMTIuNjE1IDI1NiAyNTRzLTExMi42MTUgMjU0LTI1NCAyNTQtMjU0LTExMi42MTUtMjU0LTI1NCAxMTAuNjE1LTI1NCAyNTItMjU0eiIgZmlsbD0iI2YyZjJmMiIgdHJhbnNmb3JtPSJ0cmFuc2xhdGUoNDQ1IDM2OC40KSIvPjxnIGZpbGw9IiNjMmMyYzIiPjxwYXRoIGQ9Im0xMTY5LjktMjM1NC4wODZjMjEuMDktNDkuMDgzIDg3Ljc0MS05NC43MjkgMTYyLjEtOTUuNjQ3IDczLjk2Ni45MTkgMTQwLjgwOSA0Ni42NTQgMTYxLjk4NSA5NS43OTFhMjA0LjY0OCAyMDQuNjQ4IDAgMCAxIC0xNjEuOTg1IDc5LjM0MiAyMDQuNjY0IDIwNC42NjQgMCAwIDEgLTE2Mi4xLTc5LjQ4NnoiIHRyYW5zZm9ybT0idHJhbnNsYXRlKC02MzEgMzEwNCkiLz48cGF0aCBkPSJtNzgwIDUzOS40MDAwMmE3OSA3OSAwIDAgMSAtNzkgNzkgNzkgNzkgMCAwIDEgLTc5LTc5IDc5IDc5IDAgMCAxIDc5LTc5IDc5IDc5IDAgMCAxIDc5IDc5eiIvPjwvZz48L2c+PC9zdmc+" alt="お客様情報" class="image--account"> 
                  <span data-v-c41dd0ee="" class="icon icon--chevron-down has-text-icon"><i class="mdi mdi-chevron-down mdi-24px"></i></span> 
                  <div data-v-c41dd0ee="" class="header__login">
                    <span data-v-c41dd0ee="">現在日時</span> 
                    <span data-v-c41dd0ee=""><?php echo date("Y/m/d H:i"); ?></span>
                  </div> 
                  <div data-v-c41dd0ee="" class="header__dropdown">
                    <div data-v-c41dd0ee="" class="user-id">---</div> 
                    <div data-v-c41dd0ee="" class="user-name">お客様</div> 
                    <button data-v-c41dd0ee="" class="logout"  onClick="location.href='logout.php'"><span data-v-c41dd0ee="" class="icon icon--power has-text-icon"><i class="mdi mdi-power-standby mdi-24px"></i></span>
                      ログアウト
                    </button>
                  </div>
                </div>            
              </div>
            </div>
          </header> 
      
          <div data-v-e547302a="" class="main">
            <div data-v-516aa2fd="" data-v-c41dd0ee="" class="hamburger">
              <div data-v-516aa2fd="" class="open-trigger" onclick="openHamburger()">
                <span data-v-516aa2fd="" class="icon has-text-main"><i class="mdi mdi-menu mdi-36px"></i></span>
              </div> 
              <div data-v-516aa2fd="" class="hamburger__inner">
                <div data-v-516aa2fd="" class="header">
                  <div data-v-516aa2fd="" class="close-trigger" onclick="closeHamburger()">
                    <span data-v-516aa2fd="" class="icon has-text-white"><i class="mdi mdi-close mdi-36px"></i></span>
                  </div> 
                  
                </div>
                <ul data-v-65f596f6="" data-v-822769ac="" class="app-menu-hamburger">
                  <li data-v-65f596f6="">
                    <ul data-v-317654b8="" data-v-65f596f6="" class="side-menu">
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" aria-current="page" class="side-menu--item active">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-home mdi-36px"></i></span>
                          <span data-v-317654b8="">ホーム</span> 
                        </a>
                      </li>
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" class="side-menu--item" onClick="showModal()">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-wallet mdi-36px"></i></span> <span data-v-317654b8="">保有資産</span> 
                        </a>
                      </li>
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" class="side-menu--item" onClick="showModal()">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-coin-buy mdi-36px"></i></span> <span data-v-317654b8="">コインを買う</span> 
                        </a>  
                      </li>
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" class="side-menu--item" onClick="showModal()">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-coin-sell mdi-36px"></i></span> <span data-v-317654b8="">コインを売る</span> 
                        </a>  
                      </li>
                      <li data-v-317654b8="">
                        <div data-v-317654b8="">
                          <div data-v-317654b8="" class="side-menu--item">
                            <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-lending mdi-36px"></i></span> <span data-v-317654b8="">貸して増やす</span> 
                            <span data-v-317654b8="" class="icon has-children"><i class="mdi mdi-chevron-right mdi-24px"></i></span>
                          </div> 
                        </div>
                      </li>
                      <li data-v-317654b8="">
                        <div data-v-317654b8="">
                          <div data-v-317654b8="" class="side-menu--item">
                            <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-deposit-and-withdrawals mdi-36px"></i></span> <span data-v-317654b8="">入出金</span> 
                            <span data-v-317654b8="" class="icon has-children"><i class="mdi mdi-chevron-right mdi-24px"></i></span>
                          </div> 
                        </div>
                      </li>
                      <li data-v-317654b8="">
                        <div data-v-317654b8="">
                          <div data-v-317654b8="" class="side-menu--item">
                            <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-description mdi-36px"></i></span> <span data-v-317654b8="">取引照会</span> 
                            <span data-v-317654b8="" class="icon has-children"><i class="mdi mdi-chevron-right mdi-24px"></i></span>
                          </div> 
                        </div>
                      </li>
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" class="side-menu--item" onClick="showModal()">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-chart-timeline-variant mdi-36px"></i></span> <span data-v-317654b8="">チャート</span> 
                        </a>  
                      </li>
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" class="side-menu--item" onClick="showModal()">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-market-info mdi-36px"></i></span> <span data-v-317654b8="">市況情報</span> 
                        </a>  
                      </li>
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" class="side-menu--item" onClick="showModal()">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-bell mdi-36px"></i></span> <span data-v-317654b8="">お知らせ</span> 
                        </a>  
                      </li>
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" class="side-menu--item" onClick="showModal()">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-invitation mdi-36px"></i></span> <span data-v-317654b8="">ご紹介プログラム</span>
                        </a>  
                      </li>
                      <li data-v-317654b8="">
                        <div data-v-317654b8="">
                          <div data-v-317654b8="" class="side-menu--item">
                            <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-folder_shared mdi-36px"></i></span> <span data-v-317654b8="">口座管理</span> 
                            <span data-v-317654b8="" class="icon has-children"><i class="mdi mdi-chevron-right mdi-24px"></i></span>
                          </div> 
                        </div>
                      </li>
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" target="_self" class="side-menu--item" onClick="showModal()">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-account_balance mdi-36px"></i></span> <span data-v-317654b8="">BIT PRO</span>
                        </a> 
                      </li>
                    </ul>
                  </li> 
                </ul>
              </div>
            </div>

            <div data-v-822769ac="" data-v-e547302a="">
              <div data-v-822769ac="" class="side-bar"> 
                <ul data-v-65f596f6="" data-v-822769ac="" class="app-menu">
                  <li data-v-65f596f6="">
                    <ul data-v-317654b8="" data-v-65f596f6="" class="side-menu">
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" aria-current="page" class="side-menu--item active">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-home mdi-36px"></i></span>
                          <span data-v-317654b8="">ホーム</span> 
                        </a>
                      </li>
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" class="side-menu--item" onClick="showModal()">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-wallet mdi-36px"></i></span> <span data-v-317654b8="">保有資産</span> 
                        </a>
                      </li>
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" class="side-menu--item" onClick="showModal()">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-coin-buy mdi-36px"></i></span> <span data-v-317654b8="">コインを買う</span> 
                        </a>  
                      </li>
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" class="side-menu--item" onClick="showModal()">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-coin-sell mdi-36px"></i></span> <span data-v-317654b8="">コインを売る</span> 
                        </a>  
                      </li>
                      <li data-v-317654b8="">
                        <div data-v-317654b8="">
                          <div data-v-317654b8="" class="side-menu--item">
                            <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-lending mdi-36px"></i></span> <span data-v-317654b8="">貸して増やす</span> 
                            <span data-v-317654b8="" class="icon has-children"><i class="mdi mdi-chevron-right mdi-24px"></i></span>
                          </div> 
                        </div>
                      </li>
                      <li data-v-317654b8="">
                        <div data-v-317654b8="">
                          <div data-v-317654b8="" class="side-menu--item">
                            <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-deposit-and-withdrawals mdi-36px"></i></span> <span data-v-317654b8="">入出金</span> 
                            <span data-v-317654b8="" class="icon has-children"><i class="mdi mdi-chevron-right mdi-24px"></i></span>
                          </div> 
                        </div>
                      </li>
                      <li data-v-317654b8="">
                        <div data-v-317654b8="">
                          <div data-v-317654b8="" class="side-menu--item">
                            <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-description mdi-36px"></i></span> <span data-v-317654b8="">取引照会</span> 
                            <span data-v-317654b8="" class="icon has-children"><i class="mdi mdi-chevron-right mdi-24px"></i></span>
                          </div> 
                        </div>
                      </li>
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" class="side-menu--item" onClick="showModal()">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-chart-timeline-variant mdi-36px"></i></span> <span data-v-317654b8="">チャート</span> 
                        </a>  
                      </li>
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" class="side-menu--item" onClick="showModal()">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-market-info mdi-36px"></i></span> <span data-v-317654b8="">市況情報</span> 
                        </a>  
                      </li>
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" class="side-menu--item" onClick="showModal()">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-bell mdi-36px"></i></span> <span data-v-317654b8="">お知らせ</span> 
                        </a>  
                      </li>
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" class="side-menu--item" onClick="showModal()">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-invitation mdi-36px"></i></span> <span data-v-317654b8="">ご紹介プログラム</span>
                        </a>  
                      </li>
                      <li data-v-317654b8="">
                        <div data-v-317654b8="">
                          <div data-v-317654b8="" class="side-menu--item">
                            <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-folder_shared mdi-36px"></i></span> <span data-v-317654b8="">口座管理</span> 
                            <span data-v-317654b8="" class="icon has-children"><i class="mdi mdi-chevron-right mdi-24px"></i></span>
                          </div> 
                        </div>
                      </li>
                      <li data-v-317654b8="">
                        <a data-v-317654b8="" target="_self" class="side-menu--item" onClick="showModal()">
                          <span data-v-317654b8="" class="icon is-medium"><i class="mdi mdi-account_balance mdi-36px"></i></span> <span data-v-317654b8="">BIT PRO</span>
                        </a> 
                      </li>
                    </ul>
                  </li> 
                </ul>
              </div>
            </div>

            <div data-v-e547302a="" class="right right__no-total-assets">
              <div data-v-2921ee20="" data-v-e547302a="" class="contents contents__no-total-assets">
                <div data-v-2921ee20="" class="home">
                  <div data-v-2921ee20=""></div>   
                  <div data-v-2921ee20="">
                    <div data-v-6aab2615="" data-v-2921ee20="" class="update-time update-time">
                      <br data-v-6aab2615=""> 
                    </div>
                  </div> 

                  <div class="top_chart_wrapper">
                    <div class="slideshow">

                      <?php foreach($price_array as $key=>$value) : ?>

                        <div class="wrapper_single <?php echo $key; ?>">
                          <div class="wrapper_single_left">
                            <div class="coin">
                              <div class="logo"><img src="images/<?php echo $value['icon']; ?>" alt="<?php echo $value['title']; ?>"></div>
                              <div class="txt"><?php echo $value['title']; ?></div>
                            </div>
                            <div class="number">
                              <div id="<?php echo $key; ?>-stock-mini" class="price -ask"><?php echo $value['price']; ?></div>
                              <div id="<?php echo $key; ?>-up_down" class="<?php echo $key; ?>-up_down -up"><?php echo $value['change']; ?></div>
                            </div>
                          </div>
                          <a>
                            <canvas id="<?php echo $key; ?>-graph-mini" width="280" height="140" class="chartjs-render-monitor"></canvas>
                          </a>
                        </div>
                      <?php endforeach ?>

                      <!-- fake data start -->
                      <?php
                        if ($first_virtual_currency != null) {
                      ?>
                      <div class="wrapper_single <?php echo $first_virtual_currency['name']; ?>">
                        <div class="wrapper_single_left">
                          <div class="coin">
                            <div class="logo"><img src="<?php echo $first_virtual_currency['logo']."?".strtotime(date('YmdHis')); ?>" alt=<?php echo $first_virtual_currency['name']; ?>></div>
                            <div class="txt"><?php echo $first_virtual_currency['name']; ?></div>
                          </div>
                          <div class="number">
                            <div id="<?php echo $first_virtual_currency['name']; ?>-stock-mini" class="price -ask">
                              <?php echo $first_virtual_currency['rate'] + rand(100, 200); ?>
                            </div>
                            <div id="<?php echo $first_virtual_currency['name']; ?>-up_down" class="<?php echo $first_virtual_currency['name']; ?>-up_down -up">
                              <?php echo rand(0, 100)/100; ?>%
                            </div>
                          </div>
                        </div>
                        <a>
                          <canvas id="<?php echo $first_virtual_currency['name']; ?>-graph-mini" style="display: block; height: 140px;" width="100" height="50" class="chartjs-render-monitor"></canvas>
                        </a>
                      </div>
                      <?php
                        }
                      ?>

                      <?php
                        if ($second_virtual_currency != null) {
                      ?>
                        <div class="wrapper_single <?php echo $second_virtual_currency['name']; ?>">
                          <div class="wrapper_single_left">
                          <div class="coin">
                            <div class="logo"><img src="<?php echo $second_virtual_currency['logo']."?".strtotime(date('YmdHis')); ?>" alt=<?php echo $second_virtual_currency['name']; ?>></div>
                            <div class="txt">
                              <?php echo $second_virtual_currency['name']; ?>
                            </div>
                          </div>
                          <div class="number">
                            <div id="<?php echo $second_virtual_currency['name']; ?>-stock-mini" class="price -ask">
                              <?php echo $second_virtual_currency['rate'] + rand(100, 200); ?>
                            </div>
                            <div id="<?php echo $second_virtual_currency['name']; ?>-up_down" class="<?php echo $second_virtual_currency['name']; ?>-up_down -up">
                              <?php echo rand(0, 50)/100; ?>%
                            </div>
                          </div>
                          </div>
                          <a>
                          <canvas id="<?php echo $second_virtual_currency['name']; ?>-graph-mini" style="display: block; height: 140px;" width="100" height="50" class="chartjs-render-monitor"></canvas>
                          </a>
                        </div>
                      <?php
                        }
                      ?>
                      <!-- fake data end -->
                  </div>
                </div>
                <!--op_chart_wrapper-->
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>window.__NUXT__={config:{}}</script>


    <script src="js/home/jquery.min.js" type="text/javascript"></script>
    <script src="js/home/vendor.bundle.js" type="text/javascript"></script>
    <script src="js/home/common.bundle.js" type="text/javascript"></script>

    <script src="js/home/Chart.min.js" type="text/javascript"></script>
    <script src="js/home/top.js" type="text/javascript"></script>
    <script src="js/home/constants.js" type="text/javascript"></script>


    <script type="text/javascript">
    function showModal() {
      $('.modal-container').show();
    }
    function hideModal() {
      $('.modal-container').hide();
    }
    function openHamburger() {
      $('.hamburger__inner').css('left', 0);
    }
    function closeHamburger() {
      $('.hamburger__inner').css('left', '-105%');
    }
    </script>

    <div class="modal-container" style="display: none;">
      <div class="modal-container__overlay"></div>
      <div class="modal-container__outer" style="position: absolute; width: 100vw;">
        <div data-v-3a6c7fe0="" class="modal-card main modal-container__content">
          <header data-v-3a6c7fe0="" class="modal-card-head"></header> 
          <section data-v-3a6c7fe0="" class="modal-card-body">
            <span data-v-3a6c7fe0="" class="icon icon"><i class="mdi mdi-check mdi-24px"></i></span>
            口座情報の登録が必要です。
          </section>
          <footer data-v-3a6c7fe0="" class="modal-card-foot">
            <button data-v-56342ac0="" data-v-3a6c7fe0="" type="button" class="button ok is-medium is-main is-rounded medium" onClick="hideModal()"><span>OK</span></button>
          </footer>
        </div>
      </div>
    </div>
  </body>
</html>