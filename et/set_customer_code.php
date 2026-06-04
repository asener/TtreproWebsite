<?php

      require_once('../app/Mage.php'); //Path to Magento
      umask(0);
      Mage::app();

      $resource = Mage::getSingleton('core/resource');
	    $readConnection = $resource->getConnection('core_read');
	    $writeConnection = $resource->getConnection('core_write');

      $srg = "SELECT Email,Code FROM infogratic_accounts WHERE Email <> ''";
      $result = $readConnection->fetchAll($srg);
        
      foreach ($result as $res){
        
            $Email = $res["Email"];
            $Email = explode(",",$Email)[0];
        
        
            $Code = $res["Code"]; 
           $customer_entity_srg = "SELECT entity_id FROM customer_entity WHERE email = '".$Email."'";
          $customer_entity = (int)$readConnection->fetchOne($customer_entity_srg);
        
        if ($customer_entity > 0){
            $customer = Mage::getModel('customer/customer')->load($customer_entity);
            $customer->setCustomerExactId($account_guid);
            $customer->save();
            echo $Email."-----".$account_guid."<br>";
       
        }
      }
    


?>