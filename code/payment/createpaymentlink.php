<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include ("../productionprocess/connection.php");
include ("../productionprocess/fetch.php");
require_once "../../vendor/autoload.php";
require_once "../../vendor/mollie/mollie-api-php/examples/functions.php";

$live_key = "live_ebW4KbjxLhLmfm2BgkK7btiVrAPn9B";
$test_key = "test_d75EAMFXRQqUmE5ubGPXvYeF9vACAA";


$base_url = $_SERVER["SERVER_NAME"];

$base_url = "snellermedia.nl";

$mollie = new \Mollie\Api\MollieApiClient();
$mollie->setApiKey($live_key);
$paymentLink = $mollie->paymentLinks->create([
  "amount" => [
    "currency" => "EUR",
    "value" => "278.30",
  ],
  //"method" => "banktransfer",
  "description" => "2022005341",
  
  "expiresAt" => "2023-06-06T11:00:00+00:00",
  "redirectUrl" => "https://".$base_url."/mollie/checkout/process/?order_id=13983&payment_token=wU4yJ4QS6XBab9xBXjRrHj36KIFjjIVo&utm_nooverride=1",
  "webhookUrl" => "https://".$base_url."/mollie/checkout/webhook/?isAjax=1",
  
]);
$payment_link = $paymentLink->getCheckoutUrl();

var_dump($payment_link);

?>