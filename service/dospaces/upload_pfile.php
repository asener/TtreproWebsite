<?php

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

require_once("../../vendor/autoload.php");

$key = "DO009266L848K2LVEGQM";
$secret = "2xJfJxpNLGHlUXdk7G/iY/0yHF/7KxblfVRCSb9K1BI";
$space_name = "otherspaces";
$region = "ams3";
$space = new SpacesConnect($key, $secret, $space_name, $region);

$file = $_POST["f"];

$yuklenecek_dosya  = "../../".$file;
Mage::log($yuklenecek_dosya,null,"yuk.txt");



$up1 = $space->UploadFile($yuklenecek_dosya, "public");




?>