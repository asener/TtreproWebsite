<?php

require_once '../../app/Mage.php';
umask(0);
Mage::app('');


 $resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');

  $srg = "select distinct(inc1) from sneller_orders"; 
  $snc = $readConnection->fetchCol($srg);

  $result = implode(",",$snc);

  echo $result;

?>