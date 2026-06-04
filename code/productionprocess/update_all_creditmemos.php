<?php
include("connection.php");
include("fetch.php");


$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");

$increment_ids_srg = "select order_increment_id from sales_flat_creditmemo_grid where store_id in (0,15) order by entity_id asc";
$increment_ids = fetchCol($mysqlitt,$increment_ids_srg,"order_increment_id");



foreach ($increment_ids as $increment_id)
{
   
            echo $increment_id.PHP_EOL;
      
            $base_url = $_SERVER["SERVER_NAME"];
            $link = "https://ttrepro.nl/code/productionprocess/update_creditmemo.php";
            $data = "inc=".$increment_id;
            $snc = post_data($link,$data);
            echo $snc;
        //exit;    
     
    
    sleep(1);
}


?>