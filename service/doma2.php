<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

  $resource = Mage::getSingleton('core/resource');
  $readConnection = $resource->getConnection('core_read');
  $writeConnection = $resource->getConnection('core_write');

$srg = "SELECT file_link,file_name FROM infogratic_uploadfilelist WHERE (file_link is not NULL and file_link <> '')  and (local_link = '.pdf') AND order_id2 > 0";
$result = $readConnection->fetchAll($srg);

$result["file_link"] = "https://uploadfiles.io/ymide";


if (count($result) > 0){
  foreach ($result as $res){
    $file_link = $res["file_link"];
  
    $file_name = $res["file_name"];
    $file_name2 = explode(".",$file_name)[0].".pdf";
    
    $media_path =  Mage::getBaseDir('media')."/pdfdownload/".$file_name2;

    echo  $media_path;


    exec('wget '.$file_link.'   -O '.$media_path);
   // rename($file_link2, $file_name2);
      
     
   echo mime_content_type($file_link);




    $update_srg = "update infogratic_uploadfilelist set local_link = '".$file_name2."' where file_link = '".$file_link."'";
    $writeConnection->query($update_srg);
  }
}


?>