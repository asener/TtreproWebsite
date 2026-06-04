<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');

$pdfdownload_yolu =  Mage::getBaseDir()."/media/pdfdownload/";
$files = scandir($pdfdownload_yolu);

foreach ($files as $file){

  
    if (strlen($file) == 5){
        $srg = "SELECT local_link FROM infogratic_uploadfilelist WHERE file_link like '%".$file."' AND  LENGTH(local_link) > 4
UNION
SELECT download_local_link FROM infogratic_uploadfilelist WHERE download_file_link like '%".$file."' AND LENGTH(download_local_link) > 4";
      
      
        $dosya_adi = $readConnection->fetchOne($srg);
        if (strlen($dosya_adi) > 4){
          rename($pdfdownload_yolu.$file,$pdfdownload_yolu.$dosya_adi);
          echo $dosya_adi;
     
        }

    }
}



?>