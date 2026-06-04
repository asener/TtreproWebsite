<?php
    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();

    $email = 'asener1980@gmail.com';
    $street = "Gageldijk 9";
    $city   = "Maarssen";
    $postcode = "3602 AN";



    echo get_address_id($email,$street,$city,$postcode);

    function get_address_id($email,$street,$city,$postcode){
            $result = "";
            $websiteId = Mage::app()->getWebsite()->getId();

            $customer = Mage::getModel('customer/customer')
                    ->setWebsiteId($websiteId)
                    ->loadByEmail($email);

            $addressId = $customer->getDefaultShipping();
            if ($addressId){
                $address = Mage::getModel('customer/address')->load($addressId);
                $addres_data = $address->getData();

                $address_street = $addres_data["street"];
                $address_city = $addres_data["city"];
                $address_postcode = $addres_data["postcode"];
                $address_exact_id = $addres_data["address_exact_id"];

                if (($street ==  $address_street) && ($city == $address_city) && ($postcode == $address_postcode))
                {
                    $result =  $address_exact_id;
                }
            }
            return $result;
    }



?>