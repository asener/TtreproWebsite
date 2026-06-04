<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include ("../productionprocess/connection.php");
include ("../productionprocess/fetch.php");
require_once "../../vendor/autoload.php";
require_once "../../vendor/mollie/mollie-api-php/examples/functions.php";


//$increment_id = "1000004965";
$increment_id = $_POST["inc"];
$mollie_transaction_id_srg = "select mollie_transaction_id from sales_order  where increment_id = ?";
$mollie_transaction_id = fetchOne_s($mysqli,$mollie_transaction_id_srg,$increment_id ,"mollie_transaction_id");


$live_key = "live_ebW4KbjxLhLmfm2BgkK7btiVrAPn9B";
$test_key = "test_d75EAMFXRQqUmE5ubGPXvYeF9vACAA";


if (strlen($mollie_transaction_id) > 0)
{
  echo $mollie_transaction_id."<br>";
  $mollie = new \Mollie\Api\MollieApiClient();
  $mollie->setApiKey($live_key);
  $canceled_payment = $mollie->payments->delete($mollie_transaction_id);
  
  var_dump($canceled_payment);

}
?>