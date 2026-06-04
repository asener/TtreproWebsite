<?php

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

Mage::register('isSecureArea', true);

$cm = Mage::getModel('sales/order_creditmemo')->load(248);
$cm->delete();

echo "deleted";

Mage::unregister('isSecureArea');

?>
