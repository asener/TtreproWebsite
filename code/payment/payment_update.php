<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include ("../productionprocess/connection.php");
include ("../productionprocess/fetch.php");
require_once "../../vendor/autoload.php";
require_once "../../vendor/mollie/mollie-api-php/examples/functions.php";

$inc = "1000005102";
$shipping_price = "60";
$shipping_method = "onbezorg_onbezorg";//customshipping_customshipping,pickup_pickup,onbezorg_onbezorg
$shipping_description = "";

if ($shipping_method == "customshipping_customshipping")
{
  $shipping_description = "Transmission - Standaard";
}
if ($shipping_method == "pickup_pickup")
{
  $shipping_description = "Snellermedia Afhaalpunt -De Meern";
}
if ($shipping_method == "onbezorg_onbezorg")
{
  $shipping_description = "Snellebo - Standaard";
}


$subtotal_srg = "select subtotal from sales_order where increment_id = '".$inc."'";
$subtotal = fetchOne($mysqli,$subtotal_srg);

$country_id_srg = "select country_id from sales_order_address where entity_id = (select billing_address_id from sales_order where increment_id = '1000004986')";
$country_id = fetchOne($mysqli,$country_id_srg);


$grand_price = 0;
$new_tax = 0;
if ($country_id == "NL")
{
  $new_tax =  ((float)$subtotal + (float)$shipping_price) * 0.21;
  $new_tax = round($new_tax,2);
  
  $grand_price = (float)$subtotal + (float)$shipping_price +  $new_tax;
  $grand_price = round($grand_price,2);
}
else
{
  $grand_price = (float)$subtotal + (float)$shipping_price + $new_tax;
  $grand_price = round($grand_price,2);
}


echo $grand_price;


$update_srg = "update sales_order set shipping_method = '".$shipping_method."' where increment_id = '".$inc."'";
$mysqli->query($update_srg);



$update_srg = "update sales_order set shipping_description = '".$shipping_description."' where increment_id = '".$inc."'";
$mysqli->query($update_srg);

$update_srg = "update sales_order set tax_amount = '".$new_tax."' where increment_id = '".$inc."'";
$mysqli->query($update_srg);

$update_srg = "update sales_order set base_tax_amount = '".$new_tax."' where increment_id = '".$inc."'";
$mysqli->query($update_srg);

$update_srg = "update sales_order set shipping_amount = '".$shipping_price."' where increment_id = '".$inc."'";
$mysqli->query($update_srg);

$update_srg = "update sales_order set base_shipping_amount = '".$shipping_price."' where increment_id = '".$inc."'";
$mysqli->query($update_srg);

$update_srg = "update sales_order set grand_total = '".$grand_price."' where increment_id = '".$inc."'";
$mysqli->query($update_srg);

$update_srg = "update sales_order set base_grand_total = '".$grand_price."' where increment_id = '".$inc."'";
$mysqli->query($update_srg);

$update_srg = "update sales_order_grid set grand_total = '".$grand_price."' where increment_id = '".$inc."'";
$mysqli->query($update_srg);

$update_srg = "update sales_order_grid set base_grand_total = '".$grand_price."' where increment_id = '".$inc."'";
$mysqli->query($update_srg);


//exit;


$live_key = "live_ebW4KbjxLhLmfm2BgkK7btiVrAPn9B";
$test_key = "test_d75EAMFXRQqUmE5ubGPXvYeF9vACAA";
$mollie_type_srg = "SELECT value FROM core_config_data WHERE path = 'payment/mollie_general/type' AND scope_id = 0";
$mollie_type = fetchOne($mysqli,$mollie_type_srg);

$mollie_transaction_id_srg = "select mollie_transaction_id from sales_order where increment_id = ?";
$stmt = $mysqli->prepare($mollie_transaction_id_srg); 
$stmt->bind_param("s", $inc);
$stmt->execute();
$result = $stmt->get_result(); // get the mysqli result
$result = $result->fetch_assoc();
$mollie_transaction_id = $result["mollie_transaction_id"];




$mollie = new \Mollie\Api\MollieApiClient();
if ($mollie_type == "test")
{
   $mollie->setApiKey($test_key);
}
if ($mollie_type == "live")
{
   $mollie->setApiKey($live_key);
}

$payment = $mollie->payments->get($mollie_transaction_id);

$method = $payment->method;
$order_id = $payment->metadata->order_id;
$payment_token = $payment->metadata->payment_token;

$base_url = $_SERVER["SERVER_NAME"];
$redirectUrl = "https://".$base_url."/mollie/checkout/process/?order_id=".$order_id."&payment_token=".$payment_token."&utm_nooverride=1";

echo $redirectUrl;

$webhookUrl =  "https://".$base_url."/mollie/checkout/webhook/?isAjax=1";
 
//ilk basta cancel payment  
//$canceled_payment = $mollie->payments->delete($mollie_transaction_id);

$year = date("Y");

$year = (int)$year + 1;
//daha sonra create a new payment
$paymentLink = $mollie->paymentLinks->create([
  "amount" => [
    "currency" => "EUR",
    //"value" => (string)$grand_price,
    "value" => "145.2",
  ],
  //"method" => "banktransfer",
  "description" => $inc,
  
  "expiresAt" => $year."-06-06T11:00:00+00:00",
  "redirectUrl" => $redirectUrl,
  "webhookUrl" => "https://".$base_url."/mollie/checkout/webhook/?isAjax=1",
  
]);
  
  
  
  
var_dump($paymentLink);  
  






?>