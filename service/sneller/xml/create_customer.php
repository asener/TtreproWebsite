<?php

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();



$xml = simplexml_load_file("sneller_customer.xml");

//var_dump($xml->Worksheet->Table->Row[1]);

$a = 0;
foreach ($xml->Worksheet->Table->Row as $row)
{
   echo $a;
    if ($a > 3)
    {
        //var_dump($row);
 
      
        $_row             = $row->Cell;
      

      
        $ID               = $_row[0]->Data;
        $Name             = $_row[1]->Data;
        $Email            = $_row[2]->Data;
        $Group            = $_row[3]->Data;
        $Telephone        = $_row[4]->Data;
        $ZIP              = $_row[5]->Data;
        $Country          = $_row[6]->Data;
        $State_Province   = $_row[7]->Data;
        $Customer_Since   = $_row[8]->Data;
        echo $ID."<br>";
        echo $Name."<br>";
        echo $Email."<br>";
        echo $Group."<br>";
        echo $Telephone."<br>";
        echo $ZIP."<br>";
        echo $Country."<br>";
        echo $State_Province."<br>";
      
     
        $websiteId  = 2;
      
        $firstname = explode(" ",$Name)[0];
        $bol = explode(" ",$Name);
        
        $lastname = ""; 
        for ($i = 1;$i < count($bol);$i++)
        {
            $lastname = $lastname." ".$bol[$i];
        }
      
        $lastname = trim($lastname);
      
        echo $firstname."<br>";
        echo $lastname."<br>";
      
   
      
      
        $country_code = "";
        if ($Country == 'United Kingdom')
        {
            $country_code = "GB";
        }
        if ($Country == 'Netherlands')
        {
            $country_code = "NL";
        }
          if ($Country == 'Denmark')
        {
            $country_code = "DK";
        }
      $store = Mage::app()->getStore();
      
         $customer = Mage::getModel("customer/customer");
          $customer->setWebsiteId($websiteId)
                   ->setStoreId(16)
                   ->setFirstname($firstname)
                   ->setLastname($lastname)
                   ->setEmail($Email)
                   ->setOrderEmail($Email)
                   ->setInvoiceEmail($Email)
                   ->setCustomerCompany($Name) 
                   ->setCreationDate($Customer_Since
                                    ) 
            
                   ->setPassword("test123x");
          $customer->save();
      
      echo "a";
          if (strlen($State_Province) == 0)
          {
            $State_Province = ".";
          }
      
      
          $address = Mage::getModel("customer/address");
          $address->setCustomerId($customer->getId());
          $address->setFirstname($customer->getFirstname());
          $address->setLastname($customer->getLastname());
          $address->setCountryId($country_code);
          $address->setPostcode($ZIP);
          $address->setCity($State_Province);
          $address->setTelephone($Telephone);
         // $address->setFax('0038511223355');
          $address->setCompany($Name);
          $address->setStreet('.');
          $address->setIsDefaultBilling('1');
          $address->setIsDefaultShipping('1');
          $address->setSaveInAddressBook('1');

          $address->save();
      

      
      
    }
  
  
  $a = $a + 1;
}





?>