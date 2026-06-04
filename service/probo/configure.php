<?php

$curl = curl_init();

$json = '{
"products": [	{"code": "bannerframe",

"options": [
	    
      {"code":"width","value":"51"},
      {"code":"height","value":"51"},
      {"code":"amount","value":"1"},
      {"code":"frame"},
      {"code":"sheet-piling"}
      
	]
}
]
}
';

curl_setopt_array($curl, array(
  CURLOPT_URL => "https://api.proboprints.com/products/configure",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => $json,
  CURLOPT_HTTPHEADER => array(
    "Authorization: Basic ZDkzZGZiZTFmNmYwNGRlZTg1OGRjOGNhMWQ4MDNjZDg6MzU4YzFBOGIwMzE1NGIyNEFkRGMxZDBkMGUwNTI2OTM=",
    "Content-Type: application/json"
  ),
));

$response = curl_exec($curl);
echo $response;
curl_close($curl);


$array = json_decode($response,true);

$array = $array["products"][0];

var_dump($array);
if (array_key_exists("prices_total",$array))
  {
  echo "Key exists!";
  }
else
  {
  echo "Key does not exist!";
  }





?>