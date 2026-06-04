<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
  $writeConnection = $resource->getConnection('core_write');

  $srg = "SELECT *  FROM infogratic_uploadfilelist WHERE length(download_local_link) <  20 AND length(download_file_link) > 0"; 
  
  $result = $readConnection->fetchAll($srg); 




  foreach ($result as $res){
    //var_dump($res);

    
    
    
    $id = $res["id"];
    $file_link = $res["download_file_link"];
    $kisa_file_link = explode("/",$file_link)[count(explode("/",$file_link)) - 1];
    $file_name = $res["file_name"];
    $uzanti2   = "pdf";

    
    $file_name = str_replace(".jpg",".".$uzanti2,$file_name);
    $file_name = "x_".$file_name;    

   
    
    if (strlen($file_name) > 10){
        $file_location  = Mage::getBaseDir()."/media/pdfdownload/".$kisa_file_link;   
        $file_location2 = Mage::getBaseDir()."/media/pdfdownload/".$file_name;  
      
   
       exec('mv '.$file_location. ' '.$file_location2);
       
       $lnk = "https://ttreprospaces.fra1.digitaloceanspaces.com/media/pdfdownload/".$file_name; 
      
       $update_srg = "update infogratic_uploadfilelist set download_local_link = '".$lnk."' where id = ".$id;
      
     $writeConnection->query($update_srg);
    

        
      
    }
  }  












?>