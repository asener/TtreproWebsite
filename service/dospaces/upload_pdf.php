<?php


define('ROOTPATH', dirname(__FILE__));

require_once($_SERVER['DOCUMENT_ROOT']."app/Mage.php");
//require_once('../../app/Mage.php'); //Path to Magento

//require_once(ROOTPATH.'/app/Mage.php'); //Path to Magento

umask(0);
Mage::app();


require_once("../../vendor/autoload.php");
//require_once(ROOTPATH."/vendor/autoload.php");




$pdffolder = Mage::getBaseDir()."/media/pdf";
$key = "DO009266L848K2LVEGQM";
$secret = "2xJfJxpNLGHlUXdk7G/iY/0yHF/7KxblfVRCSb9K1BI";
$space_name = "otherspaces";
$region = "ams3";
$space = new SpacesConnect($key, $secret, $space_name, $region);

$files = scandir($pdffolder);

foreach($files as $file){
  if (strlen($file) > 3){
    $file_loc = $pdffolder."/".$file;
    $space_loc = "../../media/pdf/".$file;
    
    $up1 = $space->UploadFile($space_loc, "public");
    var_dump($up1);
    
    
      
    
    $metadata = $up1["@metadata"];
    
    $statusCode = $metadata["statusCode"];
    $effectiveUri = $metadata["effectiveUri"];
    if ($statusCode == 200)
    { 
        echo $file_loc."<br>";
      
        unlink($file_loc);
    }
   
  }
  
  
  
  
}




?>