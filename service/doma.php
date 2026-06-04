<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

  $resource = Mage::getSingleton('core/resource');
  $readConnection = $resource->getConnection('core_read');
  $writeConnection = $resource->getConnection('core_write');

$srg = "select * from infogratic_uploadfilelist WHERE (local_link IS NULL OR local_link = '') AND (file_link is not NULL and file_link <> '')";
$result = $readConnection->fetchAll($srg);

if (count($result) > 0){
  foreach ($result as $res){
    $file_link = $res["file_link"];
  
    $file_name = $res["file_name"];
    $uzanti    = $res["uzanti1"]; 
    
      $file_name2 = explode(".",$file_name);
      $file_name2  =  $file_name2[0];
      $file_name2 = $file_name2.".".$uzanti;
      

    
    $media_path = $base_path = Mage::getBaseDir('media')."/pdfdownload/".$file_name2;
  
    exec('wget '.$file_link.'   -O '.$media_path);
   // rename($file_link2, $file_name2);
      
    $update_srg = "update infogratic_uploadfilelist set local_link = '".$file_name2."' where file_link = '".$file_link."'";
    $writeConnection->query($update_srg);
  }
}


?>
