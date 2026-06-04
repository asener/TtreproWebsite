<?php
include ("../productionprocess/connection.php");
include ("../productionprocess/fetch.php");

$sn_mysqli = new mysqli("87.76.17.86","snellerm_sneller","SaladsTenetsBesotsSkip46","snellerm_sneller");


  $srg = "select order_increment_id,increment_id,created_at from sales_flat_invoice_grid   order by entity_id asc";

  $result = fetchAll($sn_mysqli,$srg);
  
  foreach ($result as $res)
  {
     $order_increment_id = $res["order_increment_id"];
     $increment_id       = $res["increment_id"];
     $created_at         = $res["created_at"];
     
     $update_srg = "update sales_invoice_grid set increment_id = '".$increment_id."',created_at = '".$created_at."' where order_increment_id = '".$order_increment_id."'";
     
     $invoice_id_srg = "select entity_id from sales_invoice_grid where order_increment_id = '".$order_increment_id."'";
     $invoice_id = fetchOne($mysqli,$invoice_id_srg);
     
     $update_srg2 = "update sales_invoice set increment_id = '".$increment_id."' where entity_id = ".$invoice_id;
     
     echo $update_srg.PHP_EOL;
     
     echo $update_srg2.PHP_EOL;
     
     $mysqli->query($update_srg);
     $mysqli->query($update_srg2);
     
     
  }
  
?>