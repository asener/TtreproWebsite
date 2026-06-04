<?php

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

$cart_id = 19009;
$cart = $readConnection->fetchAll("SELECT * FROM sales_flat_quote WHERE entity_id = ".$cart_id);
$cart_items = $readConnection->fetchAll("SELECT * FROM sales_flat_quote_item WHERE quote_id = ".$cart_id);


$arr = [];
$arr["cart_id"] = $cart_id;
$arr["cart"] = $cart;
$arr["items"] = $cart_items;

$json = json_encode($arr);
echo $json;


?>