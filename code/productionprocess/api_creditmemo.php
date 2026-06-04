<?php

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://'.$_SERVER['SERVER_NAME'].'/rest/V1/integration/admin/token',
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


$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://'.$_SERVER['SERVER_NAME'].'/rest/V1/creditmemo',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{
    "entity":
    {
        "invoice_id":"9",
        "order_id":"51",
        "shipping_amount":"10",
        "base_shipping_amount":"10",
        "shipping_incl_tax":"10.21",
        "base_shipping_incl_tax":"10.21",
        "shipping_tax_amount":"0.21",
        "base_shipping_tax_amount":"0.21",
        "state":"1",
        "subtotal":"450",
        "base_subtotal":"450",
        "subtotal_incl_tax":"544.5",
        "base_subtotal_incl_tax":"544.5",
        "tax_amount":"94.5",
        "base_tax_amount":"94.5",
        "grand_total":"556.6",
        "base_grand_total":"556.6",









        "items":
                [
                    {
                          "order_item_id":"162",
                          "product_id":"2345",
                          "sku":"spandoek",
                          "qty":"1",
                          "name":"Spandoek",
                          "price":"1000",
                          "base_price":"1000",
                          "price_incl_tax":"1210",
                          "base_price_incl_tax":"1210",
                          "row_total":"1000",
                          "base_row_total":"1000",
                          "row_total_incl_tax":"1210",
                          "base_row_total_incl_tax":"1210",
                          "tax_amount":"210",
                          "base_tax_amount":"210"







                    }  
                ]
    }
}',
  CURLOPT_HTTPHEADER => array(
    'Authorization: Bearer '.$token,
    'Content-Type: application/json',
    'Cookie: private_content_version=bdacf5e9f0b9aef36d2365f7dafd389f; mage-messages=%5B%7B%22type%22%3A%22error%22%2C%22text%22%3A%22Invalid%20Form%20Key.%20Please%20refresh%20the%20page.%22%7D%2C%7B%22type%22%3A%22error%22%2C%22text%22%3A%22Invalid%20Form%20Key.%20Please%20refresh%20the%20page.%22%7D%2C%7B%22type%22%3A%22error%22%2C%22text%22%3A%22Invalid%20Form%20Key.%20Please%20refresh%20the%20page.%22%7D%2C%7B%22type%22%3A%22error%22%2C%22text%22%3A%22Invalid%20Form%20Key.%20Please%20refresh%20the%20page.%22%7D%2C%7B%22type%22%3A%22error%22%2C%22text%22%3A%22Invalid%20Form%20Key.%20Please%20refresh%20the%20page.%22%7D%5D; PHPSESSID=jjcn54on1jnv57lo078pbqjdem'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;

?>
