<?php
include("connection.php");
include("fetch.php");


$mysqlitt = new mysqli("localhost","ttrepro12","xhj6F5C4kNipsNem","ttrepro12");

$increment_ids_srg = "select increment_id from sales_flat_order where store_id in (0,15) and increment_id = '2022008308' order by entity_id desc";
$increment_ids = fetchCol($mysqlitt,$increment_ids_srg,"increment_id");

foreach ($increment_ids as $increment_id)
{
    $cnt = (int)fetchOne($mysqlitt,"select count(entity_id) from sales_flat_order where increment_id = '".$increment_id."'");
    if ($cnt > 0)
    {
        $mag_count = (int)fetchOne($mysqli,"select count(entity_id) from sales_order where increment_id = '".$increment_id."'");
        
        if ($mag_count == 0)
        {
            echo $increment_id.PHP_EOL;
      
           // $base_url = $_SERVER["SERVER_NAME"];
            $link = "https://ttrepro.nl/create_order.php";
            $data = "inc=".$increment_id;
            $snc = post_data($link,$data);
            echo $snc;
            
            //exit;
        }
        else
        {
            echo $increment_id." daha once aktarilmis".PHP_EOL;
        }
        
        
        
    }
    
    usleep(100);
}


?>