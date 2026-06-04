<?php

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$read = Mage::getSingleton('core/resource')->getConnection('core_read');
$write = Mage::getSingleton('core/resource')->getConnection('core_write');

$srg = "SELECT quote_id,download_thumbnail_link FROM infogratic_uploadfilelist WHERE download_thumbnail_link LIKE 'https://dev.ttrepro.nl/media/thumbnail%'";
$result = $read->fetchAll($srg);

$root = Mage::getBaseDir();

require_once("../../vendor/autoload.php");

$key = "DO009266L848K2LVEGQM";
$secret = "2xJfJxpNLGHlUXdk7G/iY/0yHF/7KxblfVRCSb9K1BI";
$space_name = "otherspaces";
$region = "ams3";
$space = new SpacesConnect($key, $secret, $space_name, $region);


foreach ($result as $res){
  $quote_id = $res["quote_id"];
  $thumbnail_file_link = $res["download_thumbnail_link"];
  
  if (strlen($thumbnail_file_link) > 4){
        
  $root_thumbnail_link = $root.str_replace("https://dev.ttrepro.nl","",$thumbnail_file_link);
  
  $thumbnail_file_link = str_replace("https://dev.ttrepro.nl/","../../",$thumbnail_file_link);
  

  
  
  
  $up1 = $space->UploadFile($thumbnail_file_link, "public");
  
    $meta_data = $up1["@metadata"];
    $statusCode = $meta_data["statusCode"];
    $effectiveUri = $meta_data["effectiveUri"];
    
    if ($statusCode == 200){
        $update_srg = "update infogratic_uploadfilelist set download_thumbnail_link = '".$effectiveUri."' where quote_id = ".$quote_id;
      
      $write->query($update_srg);
      unlink($root_thumbnail_link);
        
    }

  }
}












?>