<?php
    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();

    $email = 'asener1980@gmail.com';

    $websiteId = Mage::app()->getWebsite()->getId();

    $customer = Mage::getModel('customer/customer')->setWebsiteId($websiteId)->loadByEmail($email);
    echo $customer->getClientId();

?>