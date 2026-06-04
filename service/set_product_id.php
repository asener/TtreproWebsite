<?php
    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();

    $sku = "spandoek";
    $guid = "6522662663332223222222222222";

    set_product_exact_id($sku,$guid);
    function set_product_exact_id($sku,$guid){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $srg = "select entity_id from catalog_product_entity where sku = '".$sku."'";
        $id = $readConnection->fetchOne($srg );
    
        $_product = Mage::getModel('catalog/product')->load($id);
        $_product->setExactProductId($guid);
        $_product->save();
    }


    


?>