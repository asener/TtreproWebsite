<?php
include("connection.php");
include("fetch.php");
  
$srg = "select * from shipping_records where inc not in (select order_increment_id from sales_shipment_grid) and tar + INTERVAL 5 MINUTE  >  NOW()";
$result = fetchAll($mysqli,$srg);

foreach ($result as $res)
{
  $inc       = $res["inc"];
  $tracking  = $res["tracking"];
  $method    = $res["method"];
  $postcode  = $res["postcode"];
  
  if (strlen($tracking) == 0)
  {
    $tracking = "tracking";
  }
  $base_url = $_SERVER["SERVER_NAME"];
  $link = "https://".$base_url."/createshipment2.php";
  $post_data = "inc=".$inc."&tracking=".$tracking."&method=".$method."&postcode=".$postcode;
  
  echo $inc;
  
  post_data($link,$post_data);
 // exit;
}



?>