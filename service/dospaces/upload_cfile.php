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

 $input_data = $_POST;

Mage::log($input_data,null,"post.txt");

$file = $_POST["f"];

 $linux_upload_url = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess8/infograticproductionprocess80');

$file = str_replace("https://".$linux_upload_url."/","",$file);


$yuklenecek_dosya  = "../../".$file;

$up1 = $space->UploadFile($yuklenecek_dosya, "public");




?>