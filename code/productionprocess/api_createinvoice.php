
<?php
$order_id = 52;

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => "https://". $_SERVER['SERVER_NAME']. "/rest/V1/integration/admin/token",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => array('username' => 'alisener2','password' => 'qgHXiOH43xky0Yh6rGMhnYQy1'),
  CURLOPT_HTTPHEADER => array(''),
));

$token = curl_exec($curl);
$token = str_ireplace('"', '', $token);

curl_close($curl);

echo $token;
exit;
$bearer_array = ['Authorization: Bearer '.$token,'Cache-Control: no-cache'];
var_dump($bearer_array);

$curl2 = curl_init();

curl_setopt_array($curl2, array(
  CURLOPT_URL => 'https://'.$_SERVER['SERVER_NAME'].'/rest/V1/order/'.$order_id.'/invoice',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => array('capture' => 'true','notify' => 'false'),
  CURLOPT_HTTPHEADER => $bearer_array
));

$response = curl_exec($curl2);

curl_close($curl2);
echo $response;



?>
