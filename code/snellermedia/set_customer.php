<?php
include ("../productionprocess/connection.php");
include ("../productionprocess/fetch.php");

$sn_mysqli = new mysqli("87.76.17.86","snellerm_sneller","SaladsTenetsBesotsSkip46","snellerm_sneller");


$srg = "select increment_id,customer_email,customer_id,(select value from customer_entity_varchar where entity_id = t1.customer_id and attribute_id = 4) as prefix,  
(select value from customer_entity_varchar where entity_id = t1.customer_id and attribute_id = 5) as firstname,
(select value from customer_entity_varchar where entity_id = t1.customer_id and attribute_id = 7) as lastname
from sales_flat_order 

as t1";
$result = fetchAll($sn_mysqli,$srg);

foreach ($result as $res)
{
  $increment_id   = $res["increment_id"];
  $customer_email = $res["customer_email"];
  $customer_prefix = $res["prefix"];
  $customer_firstname = $res["firstname"];
  $customer_lastname = $res["lastname"];
  $customer_id_srg = "select entity_id from customer_entity where email = '".$customer_email."'"; 
  
  $customer_id = fetchOne($mysqli,$customer_id_srg);
  
  $update_srg = "update sales_order set customer_firstname = '".$customer_firstname."',customer_lastname = '".$customer_lastname."', customer_email = '".$customer_email."',customer_id = '".$customer_id."' where increment_id = '".$increment_id."'"; 
  echo $update_srg.PHP_EOL;
  
  $mysqli->query($update_srg);
  
  
  $customer_name = trim($customer_prefix." ".$customer_firstname." ".$customer_lastname);
  
  $update_srg = "update sales_order_grid set customer_name = '".$customer_name."', customer_email = '".$customer_email."',customer_id = '".$customer_id."' where increment_id = '".$increment_id."'"; 
  echo $update_srg.PHP_EOL;
  
  $mysqli->query($update_srg);
  
}



?>