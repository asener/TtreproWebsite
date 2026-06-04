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
  
  $srg = "select * from infogratic_accounts";
  $result = $readConnection->fetchAll($srg);

$i = 0;
  foreach ($result as $res){
    $email = $res["Email"];
    $email = trim(explode(",",$email)[0]);
    
    $code  = $res["Code"];
    
    $update_srg = "update infogratic_accounts set Email2 = '".$email."' where Code = '".$code."'";
    $writeConnection->query($update_srg);
    
    $i++;
  }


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

