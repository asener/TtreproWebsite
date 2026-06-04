<?php
    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();

    $adress_id = 40;
    $address_exact_id = "566566612315316584653125156561511";
    set_addres_exact_id($adress_id,$address_exact_id);

    function set_addres_exact_id($address_id,$address_exact_id)
    {
        $address = Mage::getModel('customer/address')->load($address_id);
        $address->setAddressExactId($address_exact_id);
        $address->save();
        var_dump($address);
    }



 

    
    


?>