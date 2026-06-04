<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();



$xml = simplexml_load_file("snellermedia_customers.xml");

//var_dump($xml->Worksheet->Table->Row[1]);
$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');


$a = 0;
foreach ($xml->customer as $row)
{
  
      $email = $row->email;
  
      $snc = (int)$readConnection->fetchOne("select count(email) from customer_entity where email = '".$email."'");
   echo $a."<br>";
  
     if ($snc == 0){

       
       
       
        $firstname = $row->firstname;
        $lastname = $row->lastname;
        $name = $row->name;
        
  
        $billing_address    = $row->billing_address;
        $billing_firstname  = $billing_address->firstname;  
        $billing_lastname   = $billing_address->lastname;
        $billing_company    = $billing_address->company;
        $billing_city       = $billing_address->city;
        $billing_postcode   = $billing_address->postcode;
        $billing_country    = $billing_address->country_id;
        $billing_telephone  = $billing_address->telephone;
        $billing_fax        = $billing_address->fax;
        $billing_region     = $billing_address->region_id;
        $billing_street1    = $billing_address->street1;
        $billing_street2    = $billing_address->street2;
        $billing_vat_id     = $billing_address->vat_id;
        $billing_entity_id  = $billing_address->entity_id;
        
        $shipping_address    = $row->shipping_address;
        $shipping_firstname  = $shipping_address->firstname;  
        $shipping_lastname   = $shipping_address->lastname;
        $shipping_company    = $shipping_address->company;
        $shipping_city       = $shipping_address->city;
        $shipping_postcode   = $shipping_address->postcode;
        $shipping_country    = $shipping_address->country_id;
        $shipping_telephone  = $shipping_address->telephone;
        $shipping_fax        = $shipping_address->fax;
        $shipping_region     = $shipping_address->region_id;
        $shipping_street1    = $shipping_address->street1;
        $shipping_street2    = $shipping_address->street2;
        $shipping_vat_id     = $shipping_address->vat_id;
        $shipping_entity_id  = $shipping_address->entity_id;  
       
      
     
        $websiteId  = 2;
      
       
      
   
      
      
        
          $customer = Mage::getModel("customer/customer");
          $customer->setWebsiteId($websiteId)
                   ->setStoreId(16)
                   ->setFirstname($firstname)
                   ->setLastname($lastname)
                   ->setEmail($email)
                   ->setOrderEmail($email)
                   ->setInvoiceEmail($email)
                   ->setCustomerCompany($name) 
                   //->setCreationDate($Customer_Since) 
                   ->setPassword("test123x");
          $customer->save();
      
        
          if ($billing_entity_id == $shipping_entity_id)
          {
                $address = Mage::getModel("customer/address");
                $address->setCustomerId($customer->getId());
                $address->setFirstname($billing_firstname);
                $address->setLastname($billing_lastname);
                $address->setCountryId($billing_country);
                $address->setPostcode($billing_postcode);
                $address->setCity($billing_city);
                $address->setTelephone($billing_telephone);
                $address->setFax($billing_fax);
                $address->setCompany($billing_company);
                $address->setStreet(trim($billing_street1." ".$billing_street2));
                $address->setIsDefaultBilling('1');
                $address->setIsDefaultShipping('1');
                $address->setSaveInAddressBook('1');

                $address->save();
          } 
          else
          {
                
            
   
            
            $address = Mage::getModel("customer/address");
                $address->setCustomerId($customer->getId());
                $address->setFirstname($billing_firstname);
                $address->setLastname($billing_lastname);
                $address->setCountryId($billing_country);
                $address->setPostcode($billing_postcode);
                $address->setCity($billing_city);
                $address->setTelephone($billing_telephone);
                $address->setFax($billing_fax);
                $address->setCompany($billing_company);
                $address->setStreet(trim($billing_street1." ".$billing_street2));
                $address->setIsDefaultBilling('1');
                $address->setIsDefaultShipping(false);
                $address->setSaveInAddressBook('1');

                $address->save();
            
            
            
                $address2 = Mage::getModel("customer/address");
                $address2->setCustomerId($customer->getId());
                $address2->setFirstname($shipping_firstname);
                $address2->setLastname($shipping_lastname);
                $address2->setCountryId($shipping_country);
                $address2->setPostcode($shipping_postcode);
                $address2->setCity($shipping_city);
                $address2->setTelephone($shipping_telephone);
                $address2->setFax($shipping_fax);
                $address2->setCompany($shipping_company);
                $address2->setStreet(trim($shipping_street1." ".$shipping_street2));
                $address2->setIsDefaultBilling(false);
                $address2->setIsDefaultShipping('1');
                $address2->setSaveInAddressBook('1');

                $address2->save();
          }
      
     }
  else
  {
      echo $email."<br>";
      
  }
      
$a++;
      
      

}





?>