<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();
Mage::register('isSecureArea', true);

/*for ($i = 664;i < 696;$i++){*/
    //$invoice_id = 702;
    //$invoice = Mage::getModel('sales/order_invoice')->load($invoice_id);
    //$invoice->delete();
/*}*/

//$customer = Mage::getModel('customer/customer')->load(5353);
//$customer->delete();

$order2 = Mage::getModel('sales/order')->load("11981");
$order2->delete();

//$customer = Mage::getModel('sales/order_creditmemo')->load(134);
//$customer->delete();

Mage::unregister('isSecureArea');
echo "silindi";
?>