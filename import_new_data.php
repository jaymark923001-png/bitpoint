<?php    
    function CallAPI($method, $url, $data = false) {
			$curl = curl_init();
			
			switch ($method)
			{
				case "POST":
					curl_setopt($curl, CURLOPT_POST, 1);
					
					if ($data)
						curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
					break;
				case "PUT":
					curl_setopt($curl, CURLOPT_PUT, 1);
					break;
				default:
					if ($data)
						$url = sprintf("%s?%s", $url, http_build_query($data));
			}
			
			// Optional Authentication:
			curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
			curl_setopt($curl, CURLOPT_USERPWD, "username:password");
			
			curl_setopt($curl, CURLOPT_URL, $url);
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
			
			$result = curl_exec($curl);
			
			curl_close($curl);
			
			return $result;
		}

$currency_arrays = ['BTC', "BCH", "ETH", "LTC", "XRP", "ADA", "TRX", "BAT", "JMY", "DOT", "LNK", "DEP", "IOST", "KLAY", "SHIB"];

foreach($currency_arrays as $currency) {
  $json_name = $currency . "JPY_TI60_0.json";
  $url = "https://www.bitpoint.co.jp/pricedata/chart/" . $json_name;
  $data = CallAPI("GET", $url);
  $save_path = "pricedata/chart/" . $json_name;
  file_put_contents($save_path, $data);
  chmod($save_path, 0777);

  $json_name = $currency . "JPY.json";
  $url = "https://www.bitpoint.co.jp/pricedata/twoway/" . $json_name;
  $data = CallAPI("GET", $url);
  $save_path = "pricedata/twoway/" . $json_name;
  file_put_contents($save_path, $data);
  chmod($save_path, 0777);
}
echo "success";

?>