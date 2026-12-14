<?php

App::uses('Sms', 'Model');



class Send {

	
		// require_once(__DIR__ . '/autoload.php');

		// use Globe\Connect\Sms;

  public function getToken(){

    $app_id = "K9jdsbn97jF5bTbbj6i9yAFzM9A8sbz8";

    $app_secret = "015d6761acd2a2587dd4e4762e480c8dcf993b7bf729b4fd1a0db2b4966bee12";

    $code = "os858KRIj5RGkFxpeL6HjBzX9Fpz7RoS5nad5tABp8eIb6qX8Uax6XeUdxqg7sqo69rt5Xegesqz6e7Cg7gn9I9y9agt8BXjAHoRyEzfMy5gaUAMbKBtnea8RfA7cxj6Lybia6zfazba8tk85exUdzyMrfXbXBEHyL9bptXMgApI8e6M8Codej5sx76e5tBRqKos8G6EnUpMqLbU6XpRkIB9aGKt8g7gRSkRzBrFbEex5HgERLoF6E8eGIM8KkLs";


    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => "https://developer.globelabs.com.ph/oauth/access_token?app_id=".$app_id."&app_secret=".$app_secret."&code=".$code,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => "",
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 30,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => "POST",
      CURLOPT_POSTFIELDS => "",
      CURLOPT_HTTPHEADER => array( "cache-control: no-cache" ),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {
      echo "cURL Error #:" . $err;
    } else {
      echo $response;
    }

  }

	public function sendSms($data = array()) {
    
		$shortcode = "2242";
    $access_token = "4IjrCDcvnGesJvczXVk0XRQi0bRq6sOXnBCS4w4-opQ";
    $address = "9563467598";
    $clientCorrelator = "264801";
    $message = "PHP SMS Test";

    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => "https://devapi.globelabs.com.ph/smsmessaging/v1/outbound/".$shortcode."/requests?access_token=".$access_token ,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => "",
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 30,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => "POST",
      CURLOPT_POSTFIELDS => "{\"outboundSMSMessageRequest\": { \"clientCorrelator\": \"".$clientCorrelator."\", \"senderAddress\": \"".$shortcode."\", \"outboundSMSTextMessage\": {\"message\": \"".$message."\"}, \"address\": \"".$address."\" } }",
      CURLOPT_HTTPHEADER => array(
        "Content-Type: application/json"
      ),
    ));
    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);
    if ($err) {
      echo "cURL Error #:" . $err;
    } else {
      echo $response;
    }

	}
	

}