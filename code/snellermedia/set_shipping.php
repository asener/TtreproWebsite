<?php
include("../productionprocess/connection.php");
include("../productionprocess/fetch.php");
$sn_mysqli = new mysqli("87.76.17.86","snellerm_sneller","SaladsTenetsBesotsSkip46","snellerm_sneller");


$srg = "select order_increment_id,created_at from sales_flat_shipment_grid";
$result = fetchAll($sn_mysqli,$srg);

if (count($result) > 0)
{
  foreach ($result as $res)
  {
    $order_increment_id = $res["order_increment_id"];
    $created_at         = $res["created_at"];
    
    $update_srg = "update sales_order_grid set delivery_time = '".$created_at."' where increment_id = '".$order_increment_id."'";
    echo $update_srg.PHP_EOL;
    
    $mysqli->query($update_srg);
  }
}




?>