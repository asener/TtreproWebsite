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

$srg = "SELECT local_link  FROM infogratic_uploadfilelist WHERE LENGTH(local_link) > 4 AND local_link NOT LIKE '%https%'";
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

            $update_srg = "update infogratic_uploadfilelist set local_link = '".$effectiveUri."' where local_link = '".$res."'";
            $writeConnection->query($update_srg);

            echo $update_srg;
    
        }
    
    
    
  }
  else
  {
          
     $file_link_srg = "select file_link from infogratic_uploadfilelist where local_link = '".$res."'";
     $file_link = $readConnection->fetchOne($file_link_srg);

     $downnload_loc = Mage::getBaseDir()."/media/pdfdownload/".$res;
     $kisa_file_link = explode("/",$file_link);
     $kisa_file_link = $kisa_file_link[count($kisa_file_link) - 1];
     echo $kisa_file_link; 
    
     exec("wget ".$file_link);
     exec("mv ".$kisa_file_link ." ".$downnload_loc);
      
echo $downnload_loc;
    
    $up = $space->UploadFile($downnload_loc, "public");


    
        $statusCode = $up["@metadata"]["statusCode"];
        $effectiveUri = $up["@metadata"]["effectiveUri"];


    
    
    var_dump($up);

        if ($statusCode == 200){

            $update_srg = "update infogratic_uploadfilelist set local_link = '".$effectiveUri."' where local_link = '".$res."'";
            $writeConnection->query($update_srg);

            echo $update_srg;
    
        }
     
     echo  $file_link_srg;
    
    exit;
    
    
    
    
  }


  
  
  
  
  
}






?>