<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$session = Mage::getSingleton('customer/session');
$session->loginById(1508);

?>