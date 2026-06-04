<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
  $writeConnection = $resource->getConnection('core_write');

  $srg = "SELECT * FROM infogratic_uploadfilelist WHERE length(local_link) < 20 AND LENGTH(file_link) > 0 AND file_link LIKE '%uploadfiles.io%' AND LENGTH(file_name) > 0"; 
  
  $result = $readConnection->fetchAll($srg); 




  foreach ($result as $res){
    var_dump($res);

    
    
    
    $id = $res["id"];
    $file_link = $res["file_link"];
    $kisa_file_link = explode("/",$file_link)[count(explode("/",$file_link)) - 1];
    $file_name = $res["file_name"];
    $uzanti1   = $res["uzanti1"];
   
    if (strlen($uzanti1) == 0){
      $uzanti1 = "pdf";
    }
    
    $file_name = str_replace(".jpg",".".$uzanti1,$file_name);
    
   
    
    if (strlen($file_name) > 10){
        $file_location  = Mage::getBaseDir()."/media/pdfdownload/".$kisa_file_link;   
        $file_location2 = Mage::getBaseDir()."/media/pdfdownload/".$file_name;  
      
   
        exec('mv '.$file_location. ' '.$file_location2);
       
       $lnk = "https://ttreprospaces.fra1.digitaloceanspaces.com/media/pdfdownload/".$file_name; 
       echo $lnk ;
       $update_srg = "update infogratic_uploadfilelist set local_link = '".$lnk."' where id = ".$id;
       $writeConnection->query($update_srg);

      
        
      
    }
  }  












?>