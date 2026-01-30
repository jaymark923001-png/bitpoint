<?php
	$first_virtual_currency = null;
	$second_virtual_currency = null;
	$path = '../setting.json';
	if (file_exists($path)) {
		$setting = json_decode(file_get_contents($path), true);
		if (isset($setting['first_virtual_currency'])) {
			$first_virtual_currency = $setting['first_virtual_currency'];
		}
		if (isset($setting['second_virtual_currency'])) {
			$second_virtual_currency = $setting['second_virtual_currency'];
		}
	}


	if ($first_virtual_currency != null) {
		$json_name = strtoupper($first_virtual_currency['name']) . "JPY_TI60_0.json";
		$data = createVirtualJson(46000, 46300, $first_virtual_currency['change_flag'] );
		$save_path = "../pricedata/chart/" . $json_name;
		file_put_contents($save_path, json_encode($data,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));
		chmod($path, 0777);
		
		$json_name = strtoupper($first_virtual_currency['name']) . "JPY.json";
		$data = createVirtualRateJson($first_virtual_currency);
		$save_path = "../pricedata/twoway/" . $json_name;
		file_put_contents($save_path, json_encode($data,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));
		chmod($path, 0777);
	}

	
	if ($second_virtual_currency != null) {
		$json_name = strtoupper($second_virtual_currency['name']) . "JPY_TI60_0.json";
		$data = createVirtualJson(23000, 23300, $second_virtual_currency['change_flag']);
		$save_path = "../pricedata/chart/" . $json_name;
		file_put_contents($save_path, json_encode($data,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));
		chmod($path, 0777);
		
		$json_name = strtoupper($second_virtual_currency['name']) . "JPY.json";
		$data = createVirtualRateJson($second_virtual_currency);
		$save_path = "../pricedata/twoway/" . $json_name;
		file_put_contents($save_path, json_encode($data,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));
		chmod($path, 0777);
	}

	function createVirtualJson ($from, $end, $change_flag) {
		$ret_data = [];
		for ($i = 0; $i < 300; $i++) {
			$date = date('YmdHis', strtotime((0 - $i) . ' hour'));

			for ($k = 0; $k < 50; $k++) {
				if ($i> (6 * $k) && $i <= (6 * ($k + 1))) {
					if ($change_flag == "-") {
						$calcCloseSpread = (string) (rand($end - ($k *10), $end - (($k + 1) *10)) / 1000);
					} else {
						$calcCloseSpread = (string) (rand($from + ($k * 10), $from + (($k + 1) *10)) / 1000);
					}
				}
			}

			$insert_data = [
				"baseDt"=> $date,
				"infoType"=> "TI60",
				"volume"=> "0",
				"finalTickNo"=> null,
				"fourValueList"=> [
						[
								"askBidCls"=> "0",
								"openSpread"=> (string)(rand($from, $end)/1000),
								"highSpread"=> (string)(rand($from, $end)/1000),
								"closeSpread"=> (string)(rand($from, $end)/1000),
								"lowSpread"=> (string)(rand($from, $end)/1000),
								"calcCloseSpread"=> $calcCloseSpread
						]
				]
			];
			$ret_data[] = $insert_data;
		}
		return $ret_data;
	}

	function createVirtualRateJson ($data) {
		$price = (float)$data['rate'];
		$init_time = 0;
		$now_time = strtotime(date("Y-m-d H:00"));
		$target_time = 0;
		$change_percent = isset($data['change_percent']) ? (float)$data['change_percent'] : 0;

		$change_flag = isset($data['change_flag']) ? $data['change_flag'] : '';
		if (isset($data['init_time'])) {
			$init_time = strtotime(date('Y-m-d H:00', strtotime($data['init_time'])));
		}
		if (isset($data['target_time'])) {
			$target_time = strtotime(date('Y-m-d H:00', strtotime($data['target_time'])));
		}
		if ($target_time != 0 && $init_time != 0) {
			$change_percent *= ($now_time - $init_time) / ($target_time - $init_time);
		}

		$diff = $change_flag == "+" ?( $price + $price * ($change_percent / 100)) : ($price - $price * ($change_percent / 100));
		$diff = (float) $diff;
		if ($target_time != 0 && (($target_time - $now_time) > 0)) {
			$price = $diff;
		} else {
			$price = rand($price, $diff);
		}
		$rate = (float) $data['rate'];


		$ret_data = [
			[
					"currencyCd1"=> $data['name'],
					"currencyCd2"=> "JPY",
					"seq"=> "2000001376085083",
					"buySellCls"=> "3",
					"indicator"=> $data['change_flag'] == "+" ? "UP" : "DOWN",
					"price"=> $price,
					"openPrice"=> (string)rand($rate, $rate+100),
					"highPrice"=> (string)rand($rate, $rate+200),
					"lowPrice"=> (string)rand($rate, $rate+50),
					"preClosePrice"=> (string)rand($rate, $rate+100),
					"priceDate"=> "20221130231510",
					"openPriceDate"=> "20221130160800",
					"highPriceDate"=> "20221130191138",
					"lowPriceDate"=> "20221130164112",
					"preClosePriceDate"=> "20221130155828",
					"change"=> (string)rand(0, 100),
					"changeRate"=> (string)(rand(0, 100)/100)
			]
		];
		return $ret_data;
	}

?>