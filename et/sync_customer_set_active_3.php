<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Title of the document</title>
  
</head>

<body>
<?php
  require_once('../app/Mage.php'); //Path to Magento
  umask(0);
  Mage::app();

  $resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');
  
// aktif yapılacak
  $srg = "select Code from infogratic_accounts where Email2 <> ''";
  $result = $readConnection->fetchCol($srg);

  $i = 0;
  foreach ($result as $res){
    echo "res----".$res;
    echo "<br>";
     echo "srg----"."SELECT entity_id from customer_entity_varchar WHERE attribute_id = 246 AND VALUE = '".$res."'";
    $customer_id = (int)$readConnection->fetchOne("SELECT entity_id from customer_entity_varchar WHERE attribute_id = 246 AND VALUE = '".$res."'");
    
    echo $customer_id."<br>";
    
    
    if ($customer_id > 0)
    {
        $customer_status_srg = "SELECT value from customer_entity_int where attribute_id = 310  and  entity_id = ".$customer_id;
        echo "customer_status_srg----".$customer_status_srg;
      
      
        $customer_status = $readConnection->fetchOne($customer_status_srg);
        echo "customer status----".$customer_status;
      
        if ($customer_status !== 1){
            $customer = Mage::getModel('customer/customer')->load($customer_id);
            $customer->setCustomerStatus(1);
            $customer->save();
        }

      
      
      
       $i++;
    }
   
  }
  
  //exit;
  // pasif yapılacak
  $srg1 = "SELECT entity_id FROM customer_entity_varchar WHERE attribute_id = 246 
          AND entity_id NOT IN (SELECT entity_id FROM customer_entity WHERE group_id = 9)
          AND  VALUE NOT IN (SELECT CODE FROM infogratic_accounts)";
  $result1 = $readConnection->fetchCol($srg1);
  foreach ($result1 as $res1){
        $customer_status_srg = "SELECT value from customer_entity_int where attribute_id = 310  and  entity_id = ".$res1;
        echo $customer_status_srg;
  
    
        $customer_status = $readConnection->fetchOne($customer_status_srg);
      
      
        if ($customer_status !== 0){
            $customer = Mage::getModel('customer/customer')->load($res1);
            $customer->setCustomerStatus(0);
            $customer->save();
        }
  }
  

echo "bitti";
?>
  
  
  
  <style>
    .outter{
      height:25px;
      width:500px;
      border:solid 1px #000;
    }
    .inner{
      height:25px;
      width:<?php echo $i ?>;
      border-right:solid 1px #000;
    } 
  
  </style>
  
  <div class="outter">
    <div class="inner">
      
    </div>
  </div>
</body>

</html>

