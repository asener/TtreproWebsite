<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

require_once("../vendor/autoload.php");

$key = "DO009266L848K2LVEGQM";
$secret = "2xJfJxpNLGHlUXdk7G/iY/0yHF/7KxblfVRCSb9K1BI";
$space_name = "otherspaces";
$region = "ams3";
$space = new SpacesConnect($key, $secret, $space_name, $region);


$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

$srg = "SELECT download_local_link  FROM infogratic_uploadfilelist WHERE LENGTH(download_local_link) > 4 AND download_local_link NOT LIKE '%https%'";
$result = $readConnection->fetchCol($srg);

foreach ($result as $res){
  $image_name = $res;




$file_location = Mage::getBaseDir()."/media/pdfdownload/".$image_name;
  
  if (file_exists($file_location)){
        $file_location = "../media/pdfdownload/".$image_name;


        $up = $space->UploadFile($file_location, "public");


        $statusCode = $up["@metadata"]["statusCode"];
        $effectiveUri = $up["@metadata"]["effectiveUri"];



        if ($statusCode == 200){

            $update_srg = "update infogratic_uploadfilelist set download_local_link = '".$effectiveUri."' where download_local_link = '".$res."'";
            $writeConnection->query($update_srg);

            echo $update_srg;
    
        }
    
    
    
  }



  
  
  
  
  
}






?>