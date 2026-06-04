<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');


$srg = "SELECT email,ID FROM infogratic_accounts WHERE STATUS = 'c'  AND email <> ''";
$result = $readConnection->fetchAll($srg);

foreach ($result as $res)
{
    $ID     = $res["ID"];
    $email  = $res["email"];
    $email  = trim(explode(",",$email)[0]);
      
    $customer_entity = $readConnection->fetchOne("SELECT entity_id FROM customer_entity WHERE email = '".$email."'");
    if ($customer_entity > 0)
    {
          $customer = Mage::getModel('customer/customer')->load($customer_entity);
          $customer->setCustomerExactId($ID);
          $customer->save();
    }
  
}



?>