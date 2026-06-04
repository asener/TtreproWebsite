<?php
    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();

    $resource = Mage::getSingleton('core/resource');
	  $readConnection = $resource->getConnection('core_read');
	  $customers = $readConnection->fetchCol("select entity_id from customer_entity");
    var_dump($customers);




    foreach ($customers as $cust){
        $customer = Mage::getModel('customer/customer')->load($cust);
        $customer->setCustomerStatus(1);
        $customer->save();

    }  


?>