<?php
  
   require_once('../../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();


$root = Mage::getBaseDir();

require_once("../../vendor/autoload.php");

$key = "DO009266L848K2LVEGQM";
$secret = "2xJfJxpNLGHlUXdk7G/iY/0yHF/7KxblfVRCSb9K1BI";
$space_name = "otherspaces";
$region = "ams3";
$space = new SpacesConnect($key, $secret, $space_name, $region);


$file_location = Mage::getBaseDir()."/media/pdfdownload";


$files = scandir($file_location);

foreach ($files as $file){
  if (strlen($file) > 3){
    $up_file = "../../media/pdfdownload/".$file;
    
    $delete_file = $file_location."/".$file;
    
    $up1 = $space->UploadFile($up_file, "public");
    var_dump($up1);
    unlink($delete_file);

      }
}





?>