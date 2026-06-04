<?php
	require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


	$order_id = 374;
	
	$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');

	$aktif_state_srg = "select state from sales_flat_order where entity_id = ".$order_id;
	$aktif_state = $readConnection->fetchOne($aktif_state_srg);


	$srg = "update sales_flat_order set status = '".$aktif_state."_fileprinted' where entity_id = ".$order_id.";
			update sales_flat_order_grid set status = '".$aktif_state."_fileprinted'  where entity_id = ".$order_id.";";
	$writeConnection->query($srg );




?>