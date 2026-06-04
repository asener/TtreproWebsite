<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include ("../productionprocess/connection.php");
include ("../productionprocess/fetch.php");
require_once "../../vendor/autoload.php";
require_once "../../vendor/mollie/mollie-api-php/examples/functions.php";

/*
 * Initialize the Mollie API library with your API key.
 *
 * See: https://www.mollie.com/dashboard/developers/api-keys
 */

$inc = $_POST["inc"];
//$inc = "28000000339";

$increment_id_srg = "select increment_id from sales_order where entity_id = ?";
$inc = fetchOne_s($mysqli,$increment_id_srg,$inc,"increment_id");


$mollie_transaction_id_srg = "select mollie_transaction_id from sales_order where increment_id = ?";
$stmt = $mysqli->prepare($mollie_transaction_id_srg); 
$stmt->bind_param("s", $inc);
$stmt->execute();
$result = $stmt->get_result(); // get the mysqli result
$result = $result->fetch_assoc();
$mollie_transaction_id = $result["mollie_transaction_id"];




//$mollie_transaction_id = "tr_5qdWxrme9z";


$live_key = "live_ebW4KbjxLhLmfm2BgkK7btiVrAPn9B";
$test_key = "test_d75EAMFXRQqUmE5ubGPXvYeF9vACAA";
$mollie_type_srg = "SELECT value FROM core_config_data WHERE path = 'payment/mollie_general/type' AND scope_id = 0";
$mollie_type = fetchOne($mysqli,$mollie_type_srg);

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


$status = $payment->status;





$out = [];
$out["status"] = $status;




echo json_encode($out);
//exit;


$delete_srg = "delete from mollie_payment_status where increment_id = '".$inc."'";
$mysqli->query($delete_srg);

if ($status == "open")
{
    $checkout_link = $payment->_links->checkout->href;
 
    
    $stmt = $mysqli->prepare("INSERT INTO mollie_payment_status (increment_id, status,payment_link) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $param1, $param2,$param3);
    // set parameters and execute
    $param1 = $inc;
    $param2 = $status;
    $param3 = $checkout_link;
    $stmt->execute();
    $stmt->close();
}
else
{
  $stmt = $mysqli->prepare("INSERT INTO mollie_payment_status (increment_id, status) VALUES (?, ?)");
  $stmt->bind_param("ss", $param1, $param2);
  // set parameters and execute
  $param1 = $inc;
  $param2 = $status;
  $stmt->execute();
  $stmt->close();
}




?>