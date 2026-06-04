<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

$gerekli_files = $readConnection->fetchCol("SELECT local_link  FROM infogratic_uploadfilelist 
                                                WHERE (waitingforfile = 1 OR nocreditlimit = 1 OR fileisnotgood =1 OR checkforfile = 1 OR printed = 1) AND LENGTH(local_link) > 4
                                            UNION
                                            SELECT download_local_link  FROM infogratic_uploadfilelist 
                                            WHERE (waitingforfile = 1 OR nocreditlimit = 1 OR fileisnotgood =1 OR checkforfile = 1 OR printed = 1) AND LENGTH(download_local_link) > 4");


$pdfdownload_yolu = Mage::getBaseDir()."/media/pdfdownload/";
$files = scandir($pdfdownload_yolu);

$arr = array_diff($files,$gerekli_files);

foreach ($arr as $ar){
   if (strlen($ar) > 2){
     $silinecek_dosya = $pdfdownload_yolu.$ar;
     unlink($silinecek_dosya);
   } 
  
  

}





?>