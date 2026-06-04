
<?php
	$admindata = array("username" => "admin2", "password" => "admin123");
	
	$baseUrl = $_SERVER["SERVER_NAME"];
	//$baseUrl = "https://snellermedia.nl"; // your magento base url
	$ch = curl_init($baseUrl."/rest/V1/integration/admin/token");
	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
	curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($admindata));
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json", "Content-Lenght: " . strlen(json_encode($admindata))));

	$token = curl_exec($ch);

	$ch = curl_init($baseUrl."/rest/V1/carts/1424"); // change cart id 
	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json", "Authorization: Bearer " . json_decode($token)));
	$result = curl_exec($ch);
	$result = json_decode($result, 1);
	echo '<pre>';
	print_r($result);
?>

