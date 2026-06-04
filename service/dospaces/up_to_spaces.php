<?php

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

require_once("../../vendor/autoload.php");


$file         = trim($_POST["f"]);
$fn         = trim($_POST["fn"]);
$increment_id = trim($_POST["inc"]);

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

$input_data = $_POST;
Mage::log($input_data,null,"post.txt");

$store_id = $readConnection->fetchOne("SELECT store_id FROM sales_flat_order WHERE increment_id = '".$increment_id."'");

if ($store_id == "15")
{
    $key = "DO009266L848K2LVEGQM";
    $secret = "2xJfJxpNLGHlUXdk7G/iY/0yHF/7KxblfVRCSb9K1BI";
    $space_name = "otherspaces";
    $region = "ams3";
    $space = new SpacesConnect($key, $secret, $space_name, $region);  
}
if ($store_id == "16")
{
    $key = "DO009266L848K2LVEGQM";
    $secret = "2xJfJxpNLGHlUXdk7G/iY/0yHF/7KxblfVRCSb9K1BI";
    $space_name = "otherspaces";
    $region = "ams3";
    $space = new SpacesConnect($key, $secret, $space_name, $region);  
}


exec("wget ".$file." --no-check-certificate");
$son_file = explode("/",$file);
$son_file = $son_file[count($son_file) - 1];

exec("mv ".$son_file." ../../media/pdfdownload/".$son_file);









$linux_upload_url = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess8/infograticproductionprocess80');

$file = str_replace("https://".$linux_upload_url."/","",$file);


$yuklenecek_dosya  = "../../".$file;

$up1 = $space->UploadFile($yuklenecek_dosya, "public");

Mage::log($up1,null,"up1.txt")
  
          $statusCode = $up1["@metadata"]["statusCode"];
        $effectiveUri = $up1["@metadata"]["effectiveUri"];



        if ($statusCode == 200){

            $update_srg = "update infogratic_uploadfilelist set local_link = '".$effectiveUri."' where id = '".$fn."'";
            $writeConnection->query($update_srg);

            echo $update_srg;
    
        }




?>