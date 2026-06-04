
<?php

$base_url = $_SERVER["SERVER_NAME"];

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => "https://".$base_url."/rest/V1/integration/customer/token",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => "{\"username\": \"asener198000@gmail.com\",\"password\":\"lpi#6ChZZte8XKO4\"}",
  CURLOPT_HTTPHEADER => array(
    "cache-control: no-cache",
    "content-type: application/json",
    "postman-token: 104f178f-53b9-ad65-3aaa-2f2e5ffd223e"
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


?>