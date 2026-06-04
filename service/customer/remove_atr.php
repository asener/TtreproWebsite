<?php

    require_once('../../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();




    $setup = Mage::getResourceModel('customer','customer');
    $setup->removeAttribute('customer','country_type');


?>