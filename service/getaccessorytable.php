<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$productid = $_POST["productid"];
$customerid = $_POST["customerid"];


Mage::log($productid,null,"pr100.txt");


$send_data = "productid=".$productid."&customerid=".$customerid;

$url = Mage::getBaseUrl()."matrixprice/index/getaccessorytable";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL,$url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS,$send_data);

// In real life you should use something like:
// curl_setopt($ch, CURLOPT_POSTFIELDS, 
//          http_build_query(array('postvar1' => 'value1')));

// Receive server response ...
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

$server_output = curl_exec($ch);

if (strpos($server_output,"<")){
	$str_ara = strpos($server_output,"<");
	$server_output = substr($server_output,0,$str_ara);
}
Mage::log($server_output ,null,"pr300.txt");



curl_close ($ch);
Mage::log($server_output,null,"pr30.txt");
echo $server_output;


?>