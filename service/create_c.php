<?php

    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();
    
$xml = simplexml_load_file("Accounts.xml");


$Accounts = $xml->Accounts->Account;


//var_dump($xml->Accounts);
 echo   count($xml->Accounts->Account);
    
    $account_count = count($xml->Accounts->Account);
    
for ($i = 0;$i < $account_count;$i++){
    echo $i."<br>";
    $Account = $Accounts[$i];

    $accout_guid  = $Account['ID'];
    $account_code = $Account['code'];
    $Name       = $Account->Name;
    $Phone      = $Account->Phone;
    $Email      = $Account->Email;

    if (strpos($Email,",")){
        $Email = explode(",",$Email)[0];
        $Email = trim($Email);
    }

    $IsPurchase = $Account->IsPurchase;
    
    if (strlen($Email) == 0){
        $Email = $account_code."@nomail.com";
    }
    
    
    if ($IsPurchase == 1){
        $Contact    = $Account->Contact;
        $ContactID  = $Contact["ID"];
        $ContactLastName = $Contact->LastName;
        $ContactMiddleName = $Contact->MiddleName;
        $ContactFirstName = $Contact->FirstName;
        
        if (strlen($ContactFirstName) == 0){
            $ContactFirstName = $Name;
        }
        if (strlen($ContactLastName) == 0){
            $ContactLastName = ".";
        }
        
        $ContactPhone = $Contact->Phone;
        $ContactMobile = $Contact->Mobile;
        $ContactEmail = $Contact->Email;

        $Address = $Account->Address;
        $AddressID = $Address["ID"];
        $AddressLine1 = $Address->AddressLine1;
        $AddressLine2 = $Address->AddressLine2;
        $AddressLine3 = $Address->AddressLine3;
        
        $PostalCode     = $Address->PostalCode;
        $City           = $Address->City;
        $Country        = $Address->Country["code"];
        
        $VATNumber      = $Account->VATNumber;
        $PaymentDays    = $Account->SalesPaymentCondition->PaymentDays;
        $StartDate      = $Account->StartDate;
        $HomePage       = $Account->HomePage;
        $chamberofcommerce_no = $Account->ChamberOfCommerce;
        //exit;
        
        if (customer_exist($Email) == 0){
            
            $websiteId = Mage::app()->getWebsite()->getId();
            $store = Mage::app()->getStore();
            

            
            $customer = Mage::getModel("customer/customer");
            $customer   ->setWebsiteId($websiteId)
                    ->setStore($store)
                    ->setFirstname($ContactFirstName)
                    ->setLastname($ContactLastName)
                    ->setCompany($Name)
                    ->setCustomerCompany($Name)
                    ->setClientId($account_code)
                  //  ->setAttention($attention)
                  //  ->setCountryType($country_type)
                  //  ->setInvoiceToAddress($invoice_to_address)
                    ->setPhone($Phone)
                    ->setMobilePhone($ContactMobile)
                    //->setFax($fax)
                    ->setCreationDate($StartDate)
                    //->setUpdatedDate($updated_date)
                    //->setDiscountedDct($discounted_dct)
                    ->setDaysToInvoice($PaymentDays)
                    //->setCommentClients($comment_clients)
                    //->setOldId($old_id)
                    //->setKmToLocation($km_to_location)
                    ->setWebUrl($HomePage )
                    ->setCustomerExactId($accout_guid)
                    //->setActivitySector($activity_sector)
                    //->setHasMantel($has_mantel)
                    ///->setTypeOfMantel($type_of_mantel)
                    //->setVipCode($vip_code)
                    //->setUserId($user_id)
                    ->setChamberofcommerceNo($chamberofcommerce_no)
                    //->setChamberofcommerceDate($chamberofcommerce_date)
                    ->setTaxvat($VATNumber)
                    //->setLargeformatTarif($largeformat_tarif)
                    //->setCommercialManager($commercial_manager)
                    //->setNovatclient($novatclient)
                   // ->setClientStatus($client_status)
                   // ->setNclientColor($nclient_color)
                    ->setEmail($Email)
                    ->setPassword('123456x');
                    $customer->save();
           
                    $address = Mage::getModel("customer/address");
                    $address->setCustomerId($customer->getId())
                    ->setFirstname($customer->getFirstname())
                    ->setMiddleName($customer->getMiddlename())
                    ->setLastname($customer->getLastname())
                    ->setCountryId($Country)
                     ->setCountry($Country)
                    //->setRegionId('1') //state/province, only needed if the country is USA
                    ->setPostcode($PostalCode)
                    ->setCity($City)
                    ->setTelephone($Phone)
                    //->setFax($mobile_phone)
                    ->setCompany($Name)
                    ->setStreet(trim($AddressLine1." ".$AddressLine2." ".$AddressLine3))
                    ->setAddressExactId($AddressID)
                    ->setIsDefaultBilling('1')
                    ->setIsDefaultShipping('1')
                    ->setSaveInAddressBook('1');
                    $address->save();
           

        }
        
        
        
    }
}

    function customer_exist($email){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $srg = "select count(entity_id) from customer_entity where email = '".$email."'";
        $snc =  $readConnection->fetchOne($srg);
        return $snc;
    }


?>
