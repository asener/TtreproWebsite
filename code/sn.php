<?php

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://ttrepro.nl/rest/V1/integration/customer/token',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => array("username" => "info@snellermedia.nl","password" => "test@123"),
  CURLOPT_SSL_VERIFYPEER => false,
  CURLOPT_HTTPHEADER => array('Cookie: PHPSESSID=vtkd5uf7605r8pn04r8mnavqc3'),
));

$code = curl_exec($curl);
curl_close($curl);

echo $code;



$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://ttrepro.nl/rest/V1/carts/mine',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
 
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_HTTPHEADER => array(
    'Authorization: Bearer px29sosibfsifwef136f654y3mlyctqj',
    'Content-Type: application/json'
  ),
   CURLOPT_SSL_VERIFYPEER => false
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;




$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://ttrepro.nl/rest/V1/carts/mine/items',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{"cartItem":
    {
	    "sku":"Spandoek",
	    "qty":1,
	    "quote_id":"49510"
    }
}',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'Authorization: Bearer hhi2kawcsnnmtd9k00l7l4yn4olbaqd2',
    'Cookie: PHPSESSID=hapb3iuue2nj4m3uu5163brmdi; X-Magento-Vary=9b552fb75bf1d7c473fd0a3eefb22d9cb6894ab5; mage-messages=%5B%7B%22type%22%3A%22error%22%2C%22text%22%3A%22Invalid%20Form%20Key.%20Please%20refresh%20the%20page.%22%7D%5D; private_content_version=3392dd239b2d840c4f40a4f2cf2a7a7c'
  ),
  CURLOPT_SSL_VERIFYPEER => false
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;




$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://ttrepro.nl/rest/V1/carts/mine/shipping-information',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{ "addressInformation": 
                            { "shippingAddress": { "country_id": "NL", "street": [ "Street Address" ], "company": "Company", "telephone": "2313131312", "postcode": "3454PT", "city": "California", "firstname": "john", "lastname": "harrison", "email": "info@snellermedia.nl", "sameAsBilling": 1 }, 
                            
                            "billingAddress": { "country_id": "NL", "street": [ "Street Address" ], "company":"Company", "telephone": "2313131312", "postcode": "3454PT", "city": "California", "firstname": "john", "lastname": "harrison", "email": "info@snellermedia.nl" }, "shipping_method_code": "pickup", "shipping_carrier_code": "pickup" } }',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'Authorization: Bearer hhi2kawcsnnmtd9k00l7l4yn4olbaqd2',
    'Cookie: PHPSESSID=hapb3iuue2nj4m3uu5163brmdi; X-Magento-Vary=9b552fb75bf1d7c473fd0a3eefb22d9cb6894ab5; mage-messages=%5B%7B%22type%22%3A%22error%22%2C%22text%22%3A%22Invalid%20Form%20Key.%20Please%20refresh%20the%20page.%22%7D%2C%7B%22type%22%3A%22error%22%2C%22text%22%3A%22Invalid%20Form%20Key.%20Please%20refresh%20the%20page.%22%7D%2C%7B%22type%22%3A%22error%22%2C%22text%22%3A%22Invalid%20Form%20Key.%20Please%20refresh%20the%20page.%22%7D%5D; private_content_version=b215211f10b3202750aa285b15177bb0'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;





?>