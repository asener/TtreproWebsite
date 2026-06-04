<?php

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');

$srg = "select distinct(entity_id) as mus_id from customer_entity_varchar  group by entity_id having count(attribute_id) < 8";

$results = $readConnection->fetchCol($srg);

foreach ($results  as $customer) {
	echo $customer;
exit;
 
	//$_customer = Mage::getModel("customer/customer")->load($customer);
	//$_customer->setData("blah_attribute","blah_value");
	//$_customer->save();

exit;
}



?>