<?php
require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();
    
$xml = simplexml_load_file("ac_2.xml");

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');

$Accounts = $xml->Accounts->Account;


//var_dump($xml->Accounts);
 echo   count($xml->Accounts->Account);
    
    $account_count = count($xml->Accounts->Account);
    
for ($i = 0;$i < $account_count;$i++){
    $Account = $Accounts[$i];

    $account_code = $Account['code'];
    $Email      = $Account->Email;
    $Email = trim(explode(",",$Email)[0]);
if (strlen($Email) > 0){
    $musteri_id_srg = "select entity_id from customer_entity where email = '".$Email."'";
    $musteri_id= (int)$readConnection->fetchOne($musteri_id_srg);

    if ($musteri_id > 0){
        $customer = Mage::getModel('customer/customer')->load($musteri_id);
        $customer->setClientId($account_code);
        $customer->save();    

        echo  $account_code."-----------".$Email."<br>";    
    }
    
}


}
?>

