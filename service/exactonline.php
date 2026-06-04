<?php
echo "123";

/*$client_id = "bf20a6ae-3ba4-44f5-9dc7-e7e809c82527";

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$base_url = Mage::getBaseUrl();
$base_url = str_replace("index.php/","",$base_url);

$redirect_uri = $base_url."service/exactonline.php";

$response_type = "code";
$force_login = 1;




$auth_link = "https://start.exactonline.nl/api/oauth2/auth?client_id=".$client_id."&redirect_uri=".$redirect_uri."&response_type=".$response_type."&force_login=".$force_login;

echo $auth_link;

function get_data($url) {
	$ch = curl_init();
	$timeout = 5;
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
	$data = curl_exec($ch);
	curl_close($ch);
	return $data;
}

echo get_data($auth_link);-
*/


?>