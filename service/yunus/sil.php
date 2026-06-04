<?php
    try{  

    require_once('../../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();

    $resource = Mage::getSingleton('core/resource');
	  $readConnection = $resource->getConnection('core_read');
	  $writeConnection = $resource->getConnection('core_write');

    $id = $_POST["id"];

  
          $srg = "update yunus_kategori set active = 0 where cat_id  = ".$id;
          $writeConnection->query($srg);
      
          $output = [];
          $output["stat"] = "ok";
          $output["msg"] = "Update edildi";
          
          $jsonData = json_encode($output);
      
      
          echo $jsonData;
       
  
    }
    catch(Exception $e){
	      $output = [];
          $output["stat"] = "fail";
          $output["msg"] = $e->getMessage();
           $jsonData = json_encode($output);
      
      
          echo $jsonData;
      
}



?>