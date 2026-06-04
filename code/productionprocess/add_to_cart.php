<?php
include("connection.php");
include("fetch.php");

$cid = (int)$_POST["cid"];
$customer_id = fetchOne($mysqli,"select customer_id from productionprocess_myproducts where id = ".$cid);
echo $customer_id."<br>";
$qty = fetchOne($mysqli,"select qty from productionprocess_myproducts where id = ".$cid);
echo $qty."<br>";
$product_id = fetchOne($mysqli,"select product_id from productionprocess_myproducts where id = ".$cid);
echo $product_id."<br>";

$product_name = fetchOne($mysqli,"select product_name from productionprocess_myproducts where id = ".$cid);
echo $product_name."<br>";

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



$quote_id_srg = "SELECT entity_id FROM quote WHERE customer_id = ".$customer_id." AND is_active = 1 ORDER BY updated_at DESC LIMIT 1";
$quote_id = fetchOne($mysqli,$quote_id_srg);


$quote_json = '{
                    "cartItem":{"sku":"hardware_pms","qty":'.$qty.',"quote_id":'.$quote_id.'}
                    
                }';


$link =  'https://'.$_SERVER['SERVER_NAME'].'/rest/V1/carts/mine/items';


$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => $link ,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => $quote_json,
  CURLOPT_HTTPHEADER => array(
    'Authorization: Bearer '.$token,
    'Content-Type: application/json'
  ),
));

$response = curl_exec($curl);
curl_close($curl);
echo $response;
$response_array = json_decode($response,true);
var_dump($response_array);

$item_id = $response_array["item_id"];

$update_srg = "update quote_item set product_id = ".$product_id.",sku = '".$product_name."',name = '".$product_name."'  where item_id = ".$item_id;

$mysqli->query($update_srg);



$srg = "INSERT INTO alisener_quote (atr,atr_val,atr_def,quote_id,quote_item_id)
SELECT  atr,atr_val,atr_def,'".$quote_id."' AS quote_id,'".$item_id."' AS quote_item_id FROM alisener_myproductsspec WHERE parent_id = ".$cid;
$mysqli->query($srg);


$link = "https://".$_SERVER['SERVER_NAME']."/code/productionprocess/getdat.php";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL,$link);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS,"m=calculatecart2&cart_id=".$quote_id."&site=snellermedia");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$server_output = curl_exec($ch);
curl_close ($ch);





?>