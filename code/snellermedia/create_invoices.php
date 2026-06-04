<?php
include("../productionprocess/fetch.php");
$sn_mysqli = new mysqli("87.76.17.86","snellerm_sneller","SaladsTenetsBesotsSkip46","snellerm_sneller");

$srg = "select order_increment_id from sales_flat_invoice_grid where order_increment_id >= 100000129 order by entity_id asc";
$result = fetchAll($sn_mysqli,$srg);

foreach ($result as $res)
{
  $order_increment_id = $res["order_increment_id"];
  echo $order_increment_id.PHP_EOL;
  
        $base_url = $_SERVER["SERVER_NAME"];
        
      $link = "https://".$base_url."/createinvoice.php";
      $data = "inc=".$order_increment_id;
      $snc = post_data($link,$data);
      echo $snc;

}



      




?>