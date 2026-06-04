<?php
    
    require_once('../../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();


    $resource = Mage::getSingleton('core/resource');
	  $readConnection = $resource->getConnection('core_read');
	  $writeConnection = $resource->getConnection('core_write');

    $price = $_POST["pr"];
    $id    = $_POST["id"];

    $saveData = array('m2price' => $price);
    $where = $writeConnection->quoteInto('id = ?', $id);
              
    $writeConnection->update('ttrepro_pricecalculation', $saveData, $where);
    
?>