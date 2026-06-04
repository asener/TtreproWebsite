<?php
  require_once('../../app/Mage.php'); //Path to Magento
  umask(0);
  Mage::app();

  $resource = Mage::getSingleton('core/resource');
  $readConnection = $resource->getConnection('core_read');
  $writeConnection = $resource->getConnection('core_write');
      
  $srg = "SELECT entity_id   FROM sales_flat_order_grid WHERE company IS NULL";
  $result = $readConnection->fetchCol($srg);
        
  if (count($result) > 0){
          foreach ($result as $res)
          {
              $order = Mage::getModel('sales/order')->load($res);
              $billingAddress = $order->getBillingAddress();
              $company = $billingAddress->getCompany();
              $company = str_replace("'","''",$company);
            
              $update_srg = "update sales_flat_order_grid set company = '".$company."' where entity_id = ".$res;
              $writeConnection->query($update_srg);
   
          }
       }
?>