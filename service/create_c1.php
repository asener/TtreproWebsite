<?php

    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();

    $resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');
    
$xml = simplexml_load_file("Accounts.xml");


$Accounts = $xml->Accounts->Account;


//var_dump($xml->Accounts);
 echo   count($xml->Accounts->Account);
    
    $account_count = count($xml->Accounts->Account);
    
for ($i = 0;$i < $account_count;$i++){

    $Account = $Accounts[$i];
   

    $account_guid  = $Account['ID'];
    
    $Email      = trim($Account->Email);
    if (strlen($Email) > 0){
        $Email = trim(explode(",",$Email)[0]);

        $customer_entity_srg = "SELECT entity_id FROM customer_entity WHERE email = '".$Email."'";
        $customer_entity = (int)$readConnection->fetchOne($customer_entity_srg);
        
        if ($customer_entity > 0){
            $customer = Mage::getModel('customer/customer')->load($customer_entity);
            $customer->setCustomerExactId($account_guid);
            $customer->save();
            echo $Email."-----".$account_guid."<br>";
       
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
