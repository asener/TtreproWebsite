<?php


require_once '../../app/Mage.php';
umask(0);
Mage::app('');


$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');



$srg = "SELECT distinct(inc2),inc1 FROM `sneller_orders`";
$result = $readConnection->fetchAll($srg);

foreach ($result as $res)
{
    $inc2 = $res["inc2"];
    $inc1 = $res["inc1"];
  
  
    $update_1 = "update sales_flat_order set increment_id = '".$inc1."' where increment_id = '".$inc2."';";
  
    $update_2 = "update sales_flat_order_grid set increment_id = '".$inc1."' where increment_id = '".$inc2."';";
  
    $writeConnection->query($update_1);
    $writeConnection->query($update_2);
    echo $update_1."<br>";
    echo $update_2."<br>";
}


?>