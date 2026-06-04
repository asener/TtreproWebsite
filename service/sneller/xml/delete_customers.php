<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

Mage::register('isSecureArea', true);

for ($i = 2003;$i < 3639;$i++)
{
    $customer = Mage::getModel('customer/customer')->load($i);
    $customer->delete();
} 



?>