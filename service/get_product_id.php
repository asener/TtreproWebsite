<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

echo get_product_exact_id('spandoek');

function get_product_exact_id($sku){
    $resource = Mage::getSingleton('core/resource');
    $readConnection = $resource->getConnection('core_read');
    $srg = "select entity_id from catalog_product_entity where sku = '".$sku."'";
    $id = $readConnection->fetchOne($srg );

    $_product = Mage::getModel('catalog/product')->load($id);
    return $_product->getExactProductId();
}




?>