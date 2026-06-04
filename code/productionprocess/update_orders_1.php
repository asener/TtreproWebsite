<?php
include("connection.php");
include("fetch.php");


$increment_ids_srg = "select increment_id from sales_order where revised = 0";
//$increment_ids_srg = "select increment_id from sales_order where increment_id >= '2021005015'";
$increment_ids = fetchCol($mysqli,$increment_ids_srg,"increment_id");

foreach ($increment_ids as $increment_id)
{
    
       
            echo $increment_id.PHP_EOL;
      
            //$base_url = $_SERVER["SERVER_NAME"];
            $link = "https://ttrepro.nl/code/productionprocess/update_order_1.php";
            $data = "inc=".$increment_id;
            $snc = post_data($link,$data);
            echo $snc.PHP_EOL;
            
   
        
        
  
    
    //usleep(100);
}


?>