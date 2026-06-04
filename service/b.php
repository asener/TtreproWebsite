<?php
    
    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();
    
    
    $resource = Mage::getSingleton('core/resource');
    $readConnection = $resource->getConnection('core_read');
    
    //$srg = "select * from customer_entity  where entity_id not in (select entity_id from customer_entity_varchar where attribute_id = 15)";
    
    $srg = "select t1.entity_id, (select email from customer_entity where entity_id = t1.entity_id) as email  from `customer_entity_varchar` as  t1 where attribute_id = 15 and value in (select vat from bulunamayan_vat)";
    
    
    $results = $readConnection->fetchAll($srg);
    
    foreach ($results as $res){
        $entity_id  = $res["entity_id"];
        $email      = $res["email"];
        

        
        $customer = Mage::getModel('customer/customer')->load($entity_id);
        $billingAddress = $customer->getPrimaryBillingAddress();
        $company = $billingAddress->getCompany();
        $street = $billingAddress->getStreet()[0];
        $city   = $billingAddress->getCity();
        $postcode = $billingAddress->getPostcode();
        $telephone = $billingAddress->getTelephone();
        $country_id = $billingAddress->getCountryId();
        
        $client_id =  $customer->getClientId();
        
        echo $client_id."|".$email."|".$company."|".$street."|".$city."|".$postcode."|".$country_id."|".$telephone."<br>";
        
        
        
        
    }
    
    
    
    ?>
