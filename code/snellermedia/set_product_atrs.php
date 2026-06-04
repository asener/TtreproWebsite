<?php
include("../productionprocess/fetch.php");
$mysqli = new mysqli("87.76.17.86","snellerm_sneller","SaladsTenetsBesotsSkip46","snellerm_sneller");

for ($i = 100004924;$i <= 100004930;$i++)
{
  
  $cnt = (int)fetchOne($mysqli,"select count(entity_id) from sales_flat_order where increment_id = '".$i."'");
  if ($cnt > 0)
  {
      echo $i.PHP_EOL;
      $base_url = $_SERVER["SERVER_NAME"];
      $link = "https://".$base_url."/code/snellermedia/set_product_atr.php";
      $data = "inc=".$i;
      $snc = post_data($link,$data);
      echo $snc.PHP_EOL;
  
  }
}



?>