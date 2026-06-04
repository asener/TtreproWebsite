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
  
  $srg = "select * from infogratic_accounts where Email2 <> ''";
  $result = $readConnection->fetchAll($srg);

$i = 0;
  foreach ($result as $res){
    $email = $res["Email2"];
    $code  = $res["Code"];
    echo $code."<br>";
    $customer_id = (int)$readConnection->fetchOne("SELECT entity_id from customer_entity_varchar WHERE attribute_id = 246 AND VALUE = '".$code."'");
    echo $customer_id."<br>";
    
    
    if ($customer_id > 0)
    {
      echo $i."<br>";
        $customer_count_srg = "SELECT count(entity_id) from customer_entity where email = '".$email."' and entity_id <> ".$customer_id;
        $customer_count = $readConnection->fetchOne($customer_count_srg);
        if ($customer_count == 0){
                      $update_srg = "update customer_entity set email = '".$email."' where entity_id = ".$customer_id;
                      echo $update_srg."<br>";

                      $writeConnection->query($update_srg);
        }

      
      
      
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

