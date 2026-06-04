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
  
  $srg = "select * from infogratic_accounts where Email <> ''";
  $result = $readConnection->fetchAll($srg);

$i = 0;
  foreach ($result as $res){
    $code  = $res["Code"];
    $ID  = $res["ID"];
    
    
    echo $code."<br>";
    $customer_id = (int)$readConnection->fetchOne("SELECT entity_id from customer_entity_varchar WHERE attribute_id = 246 AND VALUE = '".$code."'");
    echo $customer_id."<br>";
    
    
    if ($customer_id > 0)
    {
      echo $code."<br>";
      
                      $customer = Mage::getModel('customer/customer')->load($customer_id);
                      $customer->setCustomerExactId($ID);
                      $customer->save();
        echo $ID."<br>"; 

        

      //exit;
      
      
       $i++;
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

