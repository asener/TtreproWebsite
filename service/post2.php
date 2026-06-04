<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$productid = $_POST["productid"];
$customerid = $_POST["customerid"];
$json = $_POST["json"];

Mage::log($productid,null,"pr1.txt");
Mage::log($json,null,"pr2.txt");
Mage::log($customerid,null,"pr1a.txt");

$send_data = "productid=".$productid."&customerid=".$customerid."&json=".$json;
Mage::log($send_data,null,"pr1b.txt");

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL,"http://snelvlag.nextmp.net/matrixprice/index/generalcalculate");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $send_data);

// In real life you should use something like:
// curl_setopt($ch, CURLOPT_POSTFIELDS, 
//          http_build_query(array('postvar1' => 'value1')));

// Receive server response ...
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

$server_output = curl_exec($ch);

if (curl_error($ch)) {
    Mage::log(curl_error($ch),null,"pr4.txt"); ;
}

if (strpos($server_output,"<")){
	$str_ara = strpos($server_output,"<");
	$server_output = substr($server_output,0,$str_ara);
}



curl_close ($ch);
Mage::log($server_output,null,"pr3.txt");
echo $server_output;


?>